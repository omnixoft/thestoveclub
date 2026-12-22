<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ImageUpload
{
    private const MAX_SIDE = 1200;

    /** Saves a validated image into public/$dir, shrunk to a web-sized WebP. Returns the filename. */
    public static function save(UploadedFile $file, string $dir): string
    {
        $path = public_path($dir);
        if (! is_dir($path)) {
            mkdir($path, 0755, true);
        }
        $name = time().'_'.uniqid();

        // shortcut: GIFs are kept as-is (re-encoding would drop the animation).
        $image = function_exists('imagewebp') && $file->extension() !== 'gif'
            ? @imagecreatefromstring($file->getContent())
            : false;

        if (! $image) {
            $name .= '.'.$file->extension();
            $file->move($path, $name);

            return $name;
        }

        // Phone photos store their rotation in EXIF, which re-encoding throws away.
        $orientation = function_exists('exif_read_data') && $file->extension() === 'jpg'
            ? (@exif_read_data($file->getPathname())['Orientation'] ?? 1)
            : 1;
        $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
        if ($angle) {
            $image = imagerotate($image, $angle, 0);
        }

        if (max(imagesx($image), imagesy($image)) > self::MAX_SIDE) {
            $width = imagesx($image) >= imagesy($image)
                ? self::MAX_SIDE
                : (int) round(imagesx($image) * self::MAX_SIDE / imagesy($image));
            $image = imagescale($image, $width);
        }

        imagepalettetotruecolor($image);
        imagesavealpha($image, true);
        imagewebp($image, $path.'/'.$name.'.webp', 82);

        return $name.'.webp';
    }
}
