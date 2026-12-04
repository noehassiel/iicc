<?php

namespace App\Livewire\Admin\SiteImages;

use App\Models\SiteImage;
use App\Support\SiteImages;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Imágenes del sitio')]
class Index extends Component
{
    /**
     * Sections grouped by page, with how many photos each has and whether the admin has edited it yet.
     *
     * @return list<array{key: string, label: string, route: string, sections: list<array<string, mixed>>}>
     */
    #[Computed]
    public function pages(): array
    {
        $counts = SiteImage::query()->selectRaw('section, count(*) as total')->groupBy('section')->pluck('total', 'section');
        $pages = [];

        foreach (SiteImages::keysByPage() as $page => $keys) {
            $pages[] = [
                'key' => $page,
                'label' => config("site-images.pages.{$page}"),
                'route' => $page === 'inicio' ? 'home' : $page,
                'sections' => array_map(function (string $key) use ($counts): array {
                    $section = SiteImages::section($key);
                    $photos = SiteImages::isGallery($key) ? SiteImages::gallery($key) : array_values(SiteImages::slots($key));

                    return [
                        ...$section,
                        'key' => $key,
                        'total' => count($photos),
                        'cover' => $photos[0]['src'] ?? null,
                        'edited' => $counts->has($key),
                    ];
                }, $keys),
            ];
        }

        return $pages;
    }

    public function render(): View
    {
        return view('livewire.admin.site-images.index');
    }
}
