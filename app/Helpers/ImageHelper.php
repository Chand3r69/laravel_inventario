<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageHelper
{
    const MAIN_SIZE = 300;
    const THUMB_SIZE = 150;
    const QUALITY = 80;
    const THUMB_QUALITY = 60;
    const PATH = 'products';

    public static function upload(UploadedFile $file, ?string $oldImage = null): string
    {
        if ($oldImage) {
            self::delete($oldImage);
        }

        $filename = uniqid() . '.webp';
        $source = self::createFromFile($file);
        $destPath = storage_path('app/public/' . self::PATH);

        if (!is_dir($destPath)) {
            mkdir($destPath, 0755, true);
        }

        $main = self::cropAndResize($source, self::MAIN_SIZE);
        imagewebp($main, $destPath . "/{$filename}", self::QUALITY);
        imagedestroy($main);

        $thumb = self::cropAndResize($source, self::THUMB_SIZE);
        imagewebp($thumb, $destPath . "/thumb_{$filename}", self::THUMB_QUALITY);
        imagedestroy($thumb);

        imagedestroy($source);

        return self::PATH . "/{$filename}";
    }

    public static function delete(?string $imagePath): void
    {
        if (!$imagePath) {
            return;
        }

        $filename = pathinfo($imagePath, PATHINFO_BASENAME);
        Storage::disk('public')->delete(self::PATH . "/{$filename}");
        Storage::disk('public')->delete(self::PATH . "/thumb_{$filename}");
    }

    private static function createFromFile(UploadedFile $file): \GdImage
    {
        return match ($file->getClientOriginalExtension()) {
            'png' => @imagecreatefrompng($file->getPathname()),
            'webp' => @imagecreatefromwebp($file->getPathname()),
            default => @imagecreatefromjpeg($file->getPathname()),
        };
    }

    private static function cropAndResize(\GdImage $source, int $size): \GdImage
    {
        $w = imagesx($source);
        $h = imagesy($source);

        $min = min($w, $h);
        $srcX = (int)(($w - $min) / 2);
        $srcY = (int)(($h - $min) / 2);

        $canvas = imagecreatetruecolor($size, $size);
        imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, $size, $size, $min, $min);

        return $canvas;
    }
}
