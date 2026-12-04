<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Stores a photo uploaded from the admin on the public disk, shrunk to a web-friendly size so a phone photo
 * does not slow the site down.
 */
class SiteImageUploader
{
    public const MAX_WIDTH = 1920;

    public const DIRECTORY = 'site-images';

    public static function store(UploadedFile $file): string
    {
        $contents = (string) file_get_contents($file->getRealPath());
        $image = function_exists('imagewebp') ? @imagecreatefromstring($contents) : false;

        if ($image === false) {
            return $file->store(self::DIRECTORY, 'public') ?: throw new RuntimeException('Could not store the photo.');
        }

        if (imagesx($image) > self::MAX_WIDTH) {
            $image = imagescale($image, self::MAX_WIDTH) ?: $image;
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        imagewebp($image, null, 82);
        $webp = (string) ob_get_clean();

        $path = self::DIRECTORY.'/'.bin2hex(random_bytes(10)).'.webp';
        Storage::disk('public')->put($path, $webp);

        return $path;
    }
}
