<?php

namespace App\Livewire\Admin\SiteImages;

use App\Models\SiteImage;
use App\Support\SiteImages;
use App\Support\SiteImageUploader;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Livewire\Component;
use Livewire\WithFileUploads;

class Section extends Component
{
    use WithFileUploads;

    /**
     * Largest upload accepted, in kilobytes.
     */
    public const MAX_UPLOAD_KB = 8192;

    public string $section = '';

    /**
     * @var array<int, array{id: int, slot: string|null, caption_es: string, caption_zh: string, is_online: bool}>
     */
    public array $items = [];

    /** @var array<int, UploadedFile> */
    public array $newPhotos = [];

    /** @var array<int, UploadedFile> */
    public array $replacements = [];

    /**
     * Open a section, copying the photos that ship with the site into the database the first time.
     */
    public function mount(string $section): void
    {
        try {
            SiteImages::section($section);
        } catch (InvalidArgumentException) {
            abort(404);
        }

        $this->section = $section;
        SiteImages::materialize($section);
        $this->loadItems();
    }

    /**
     * Add the chosen photos, as many as the section still has room for.
     */
    public function updatedNewPhotos(): void
    {
        abort_unless($this->isGallery(), 403);

        $this->validate(['newPhotos.*' => $this->imageRules()], [], ['newPhotos.*' => 'La foto']);
        $this->saveTexts(notify: false);

        $room = max(0, $this->max() - count($this->items));
        $position = (int) SiteImage::query()->where('section', $this->section)->max('position');

        foreach (array_slice($this->newPhotos, 0, $room) as $photo) {
            SiteImage::create(['section' => $this->section, 'path' => SiteImageUploader::store($photo), 'position' => ++$position]);
        }

        $added = min($room, count($this->newPhotos));
        $skipped = count($this->newPhotos) - $added;
        $this->newPhotos = [];
        $this->loadItems();

        if ($skipped > 0) {
            Flux::toast(variant: 'warning', heading: 'Se alcanzó el límite', text: "Se agregaron {$added} foto(s). {$skipped} no cupieron: esta sección admite máximo {$this->max()} para que el diseño no se rompa.");
        } else {
            Flux::toast(variant: 'success', text: $added === 1 ? 'Foto agregada. Escribe su texto y guarda.' : "{$added} fotos agregadas. Escribe sus textos y guarda.");
        }
    }

    /**
     * Swap a photo for a newly uploaded one, keeping its place and texts.
     */
    public function updatedReplacements(mixed $value, string $id): void
    {
        $image = $this->imageFor((int) $id);

        $this->validate(["replacements.{$id}" => $this->imageRules()], [], ["replacements.{$id}" => 'La foto']);
        $this->saveTexts(notify: false);

        $old = $image->isUpload() ? $image->path : null;
        $image->update(['path' => SiteImageUploader::store($this->replacements[(int) $id])]);

        if ($old) {
            Storage::disk('public')->delete($old);
        }

        unset($this->replacements[(int) $id]);
        $this->loadItems();

        Flux::toast(variant: 'success', text: 'Foto cambiada.');
    }

    /**
     * Save the captions and tags of every photo.
     */
    public function saveTexts(bool $notify = true): void
    {
        $this->validate([
            'items.*.caption_es' => ['nullable', 'string', 'max:255'],
            'items.*.caption_zh' => ['nullable', 'string', 'max:255'],
            'items.*.is_online' => ['boolean'],
        ]);

        foreach ($this->items as $item) {
            $this->imageFor($item['id'])->update([
                'caption_es' => $this->hasCaptions() ? (trim($item['caption_es']) ?: null) : null,
                'caption_zh' => $this->hasCaptions() ? (trim($item['caption_zh']) ?: null) : null,
                'is_online' => $this->hasOnlineTag() && $item['is_online'],
            ]);
        }

        if ($notify) {
            Flux::toast(variant: 'success', text: 'Cambios guardados.');
        }
    }

    /**
     * Move a photo one place earlier (-1) or later (1) in the gallery.
     */
    public function move(int $id, int $direction): void
    {
        abort_unless($this->isGallery(), 403);
        $this->saveTexts(notify: false);

        $ids = SiteImage::query()->where('section', $this->section)->orderBy('position')->orderBy('id')->pluck('id')->map(intval(...))->values()->all();
        $index = array_flip($ids)[$id] ?? null;

        if ($index === null || ! isset($ids[$index + $direction])) {
            return;
        }

        [$ids[$index], $ids[$index + $direction]] = [$ids[$index + $direction], $ids[$index]];

        foreach ($ids as $position => $imageId) {
            SiteImage::query()->whereKey($imageId)->update(['position' => $position]);
        }

        $this->loadItems();
    }

    /**
     * Remove a photo, unless the section would drop below its minimum.
     */
    public function delete(int $id): void
    {
        abort_unless($this->isGallery(), 403);
        $image = $this->imageFor($id);

        if (count($this->items) <= $this->min()) {
            Flux::toast(variant: 'danger', heading: 'No se puede quitar', text: "Esta sección necesita al menos {$this->min()} foto(s) para que el diseño no se rompa. Mejor cambia la foto por otra.");

            return;
        }

        $this->saveTexts(notify: false);

        if ($image->isUpload()) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();
        $this->loadItems();

        Flux::toast(variant: 'success', text: 'Foto quitada.');
    }

    /**
     * Put a photo back to the one that shipped with the site, keeping its texts.
     */
    public function restoreOriginal(int $id): void
    {
        $image = $this->imageFor($id);
        $original = $image->originalPath();

        if (! $image->canRestoreOriginal() || $original === null) {
            return;
        }

        $this->saveTexts(notify: false);

        if ($image->isUpload()) {
            Storage::disk('public')->delete($image->path);
        }

        $image->update(['path' => $original]);
        $this->loadItems();

        Flux::toast(variant: 'success', text: 'Se restauró la foto original.');
    }

    public function isGallery(): bool
    {
        return SiteImages::isGallery($this->section);
    }

    public function min(): int
    {
        return SiteImages::section($this->section)['min'] ?? count($this->items);
    }

    public function max(): int
    {
        return SiteImages::section($this->section)['max'] ?? count($this->items);
    }

    public function hasCaptions(): bool
    {
        return SiteImages::section($this->section)['captions'];
    }

    public function hasOnlineTag(): bool
    {
        return SiteImages::section($this->section)['online'] ?? false;
    }

    public function render(): View
    {
        $section = SiteImages::section($this->section);
        $images = SiteImage::query()->where('section', $this->section)->get()->keyBy('id');

        return view('livewire.admin.site-images.section', [
            'config' => $section,
            'images' => $images,
            'pageLabel' => config("site-images.pages.{$section['page']}"),
            'pageRoute' => $section['page'] === 'inicio' ? 'home' : $section['page'],
        ])->title($section['title']);
    }

    /**
     * @return list<string>
     */
    private function imageRules(): array
    {
        return ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_UPLOAD_KB];
    }

    private function imageFor(int $id): SiteImage
    {
        return SiteImage::query()->where('section', $this->section)->findOrFail($id);
    }

    private function loadItems(): void
    {
        $this->items = SiteImage::query()->where('section', $this->section)->orderBy('position')->orderBy('id')->get()
            ->map(fn (SiteImage $image): array => [
                'id' => $image->id,
                'slot' => $image->slot,
                'caption_es' => (string) $image->caption_es,
                'caption_zh' => (string) $image->caption_zh,
                'is_online' => $image->is_online,
            ])->all();
    }
}
