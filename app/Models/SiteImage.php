<?php

namespace App\Models;

use App\Concerns\HasLocalizedAttributes;
use Database\Factories\SiteImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * One photo of an editable site section (see config/site-images.php). `path` is either a file that ships with the
 * site (under `img/`, served from public/) or an upload on the public disk.
 *
 * @property int $id
 * @property string $section
 * @property string|null $slot
 * @property string $path
 * @property string|null $original_path
 * @property string|null $caption_es
 * @property string|null $caption_zh
 * @property bool $is_online
 * @property int $position
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['section', 'slot', 'path', 'original_path', 'caption_es', 'caption_zh', 'is_online', 'position'])]
class SiteImage extends Model
{
    /** @use HasFactory<SiteImageFactory> */
    use HasFactory, HasLocalizedAttributes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_online' => 'boolean',
        ];
    }

    public static function urlFor(string $path): string
    {
        return str_starts_with($path, 'img/') ? asset($path) : Storage::disk('public')->url($path);
    }

    public function url(): string
    {
        return self::urlFor($this->path);
    }

    /**
     * Whether the file was uploaded from the admin (and so can be deleted) rather than shipped with the site.
     */
    /**
     * The shipped photo this one started as, if it has one (photos added from the admin do not).
     */
    public function originalPath(): ?string
    {
        if ($this->original_path) {
            return $this->original_path;
        }

        return $this->slot === null ? null : (config('site-images.sections')[$this->section]['defaults'][$this->slot][0] ?? null);
    }

    public function canRestoreOriginal(): bool
    {
        $original = $this->originalPath();

        return $original !== null && $original !== $this->path;
    }

    public function isUpload(): bool
    {
        return ! str_starts_with($this->path, 'img/');
    }
}
