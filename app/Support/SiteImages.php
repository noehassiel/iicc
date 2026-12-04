<?php

namespace App\Support;

use App\Models\SiteImage;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Resolves the photos of the editable sections declared in config/site-images.php: what the admin saved in
 * `site_images`, or the photos that ship with the site until a section is edited for the first time.
 *
 * @phpstan-type Section array{page: string, title: string, where: string, mode: string, min?: int, max?: int, recommended?: int, ratio: string, captions: bool, online?: bool, alt?: string, slots?: array<string, string>, defaults: array<int|string, array<int, mixed>>}
 * @phpstan-type Photo array{src: string, alt: string, caption: string, online: bool}
 */
class SiteImages
{
    /**
     * @return Section
     */
    public static function section(string $key): array
    {
        return (config('site-images.sections')[$key] ?? null) ?? throw new InvalidArgumentException("Unknown photo section [{$key}].");
    }

    /**
     * Section keys grouped by page, in display order.
     *
     * @return array<string, list<string>>
     */
    public static function keysByPage(): array
    {
        $grouped = array_fill_keys(array_keys(config('site-images.pages')), []);

        foreach (config('site-images.sections') as $key => $section) {
            $grouped[$section['page']][] = $key;
        }

        return $grouped;
    }

    public static function isGallery(string $key): bool
    {
        return self::section($key)['mode'] === 'gallery';
    }

    /**
     * Photos of a gallery section in display order.
     *
     * @return list<Photo>
     */
    public static function gallery(string $key): array
    {
        $section = self::section($key);
        $rows = SiteImage::query()->where('section', $key)->orderBy('position')->orderBy('id')->get();

        if ($rows->isEmpty()) {
            return array_values(array_map(fn (array $default): array => self::present($section, $default[0], $default[1] ?? null, null, (bool) ($default[2] ?? false)), $section['defaults']));
        }

        return array_values(array_map(fn (SiteImage $row): array => self::present($section, $row->url(), $row->localized('caption'), $row->slot, $row->is_online, true), $rows->all()));
    }

    /**
     * The photo of one place of a slots section.
     *
     * @return Photo
     */
    public static function slot(string $key, string $slot): array
    {
        $section = self::section($key);
        $row = SiteImage::query()->where('section', $key)->where('slot', $slot)->first();

        if ($row) {
            return self::present($section, $row->url(), $row->localized('caption'), $slot, false, true);
        }

        $default = $section['defaults'][$slot] ?? throw new InvalidArgumentException("Unknown slot [{$slot}] in [{$key}].");

        return self::present($section, $default[0], $default[1] ?? null, $slot, false);
    }

    /**
     * Every place of a slots section, keyed by slot.
     *
     * @return array<string, Photo>
     */
    public static function slots(string $key): array
    {
        $photos = [];

        foreach (array_keys(self::section($key)['slots'] ?? []) as $slot) {
            $photos[$slot] = self::slot($key, $slot);
        }

        return $photos;
    }

    /**
     * Copy the shipped photos of a section into the database so the admin can edit them. Does nothing for slots
     * and galleries that already have rows.
     *
     * @return Collection<int, SiteImage>
     */
    public static function materialize(string $key): Collection
    {
        $section = self::section($key);
        $existing = SiteImage::query()->where('section', $key)->orderBy('position')->orderBy('id')->get();

        if ($section['mode'] === 'gallery') {
            if ($existing->isNotEmpty()) {
                return $existing;
            }

            foreach (array_values($section['defaults']) as $position => $default) {
                SiteImage::create([
                    'section' => $key,
                    'path' => $default[0],
                    'original_path' => $default[0],
                    'caption_es' => $default[1] ?? null,
                    'caption_zh' => self::chinese($default[1] ?? null),
                    'is_online' => (bool) ($default[2] ?? false),
                    'position' => $position,
                ]);
            }
        } else {
            foreach (array_keys($section['slots'] ?? []) as $position => $slot) {
                if ($existing->contains('slot', (string) $slot)) {
                    continue;
                }

                $default = $section['defaults'][$slot];

                SiteImage::create([
                    'section' => $key,
                    'slot' => (string) $slot,
                    'path' => $default[0],
                    'original_path' => $default[0],
                    'caption_es' => $default[1] ?? null,
                    'caption_zh' => self::chinese($default[1] ?? null),
                    'position' => $position,
                ]);
            }
        }

        return SiteImage::query()->where('section', $key)->orderBy('position')->orderBy('id')->get();
    }

    private static function translate(string $spanish): string
    {
        $translated = __($spanish);

        return is_string($translated) ? $translated : $spanish;
    }

    private static function chinese(?string $spanish): ?string
    {
        if ($spanish === null) {
            return null;
        }

        $chinese = trans($spanish, [], 'zh_TW');

        return is_string($chinese) && $chinese !== $spanish ? $chinese : null;
    }

    /**
     * @param  Section  $section
     * @return Photo
     */
    private static function present(array $section, string $path, ?string $caption, ?string $slot, bool $online, bool $resolved = false): array
    {
        $caption = $resolved || $caption === null ? ($caption ?? '') : self::translate($caption);

        $alt = $caption !== '' ? $caption : (isset($section['alt']) ? self::translate($section['alt']) : ($slot !== null ? ($section['slots'][$slot] ?? '') : ''));

        return [
            'src' => $resolved ? $path : SiteImage::urlFor($path),
            'alt' => $alt,
            'caption' => $caption,
            'online' => $online,
        ];
    }
}
