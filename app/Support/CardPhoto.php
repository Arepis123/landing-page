<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * The business card headshot. An uploaded photo is kept in storage/app/private/card
 * and served by the card.photo route; until one is uploaded, the photos that ship
 * with the site in public/images/card are used.
 */
class CardPhoto
{
    /** name => [width, height]. "photo" is the round headshot, "photo-hero" the phone page banner. */
    public const VARIANTS = ['photo' => [400, 400], 'photo-hero' => [900, 945]];

    public static function path(string $variant = 'photo'): string
    {
        $uploaded = Storage::disk('local')->path("card/{$variant}.jpg");

        return is_file($uploaded) ? $uploaded : public_path("images/card/{$variant}.jpg");
    }

    public static function url(string $variant = 'photo'): string
    {
        return route('card.photo', $variant, false).'?v='.(@filemtime(self::path($variant)) ?: 0);
    }

    public static function isCustom(): bool
    {
        return Storage::disk('local')->exists('card/photo.jpg');
    }

    /** Crops the upload to each size (keeping the top, where the face usually is) and saves it as JPEG. */
    public static function store(UploadedFile $file): void
    {
        $image = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));

        if (! $image) {
            throw new RuntimeException('The photo could not be read.');
        }

        $image = self::orient($image, $file);
        [$srcW, $srcH] = [imagesx($image), imagesy($image)];

        foreach (self::VARIANTS as $variant => [$w, $h]) {
            $ratio = $w / $h;

            if ($srcW / $srcH > $ratio) {
                [$cropW, $cropH] = [(int) round($srcH * $ratio), $srcH];
                [$x, $y] = [(int) (($srcW - $cropW) / 2), 0];
            } else {
                [$cropW, $cropH] = [$srcW, (int) round($srcW / $ratio)];
                [$x, $y] = [0, (int) (($srcH - $cropH) * 0.15)];
            }

            $out = imagecreatetruecolor($w, $h);
            imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255)); // PNG transparency becomes white
            imagecopyresampled($out, $image, 0, 0, $x, $y, $w, $h, $cropW, $cropH);

            ob_start();
            imagejpeg($out, null, 86); // re-encoding also drops the camera metadata
            Storage::disk('local')->put("card/{$variant}.jpg", ob_get_clean());
            imagedestroy($out);
        }

        imagedestroy($image);
    }

    /** Goes back to the photos that ship with the site. */
    public static function reset(): void
    {
        foreach (array_keys(self::VARIANTS) as $variant) {
            Storage::disk('local')->delete("card/{$variant}.jpg");
        }
    }

    /** Phone photos are often stored sideways with an EXIF flag saying how to turn them. */
    private static function orient(\GdImage $image, UploadedFile $file): \GdImage
    {
        if (! function_exists('exif_read_data') || $file->getMimeType() !== 'image/jpeg') {
            return $image;
        }

        $angle = match (@exif_read_data($file->getRealPath())['Orientation'] ?? 1) {
            3 => 180, 6 => -90, 8 => 90, default => 0,
        };

        return $angle ? imagerotate($image, $angle, 0) : $image;
    }
}
