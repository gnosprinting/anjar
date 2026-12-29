<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizer
{
    public static function storeOptimized(UploadedFile $file, string $directory, int $maxWidth, int $maxHeight, int $quality = 84): string
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            return $file->store($directory, 'public');
        }

        $sourcePath = $file->getRealPath();
        if (! $sourcePath || ! is_file($sourcePath)) {
            return $file->store($directory, 'public');
        }

        $imageInfo = @getimagesize($sourcePath);
        if (! is_array($imageInfo) || empty($imageInfo[0]) || empty($imageInfo[1])) {
            return $file->store($directory, 'public');
        }

        [$origW, $origH, $type] = $imageInfo;
        $src = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            default => false,
        };

        if (! $src) {
            return $file->store($directory, 'public');
        }

        // Preserve EXIF orientation for JPEG uploads
        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($sourcePath);
            $orientation = (int) ($exif['Orientation'] ?? 1);
            $rotated = match ($orientation) {
                3 => imagerotate($src, 180, 0),
                6 => imagerotate($src, -90, 0),
                8 => imagerotate($src, 90, 0),
                default => null,
            };
            if ($rotated) {
                $src = $rotated;
                $origW = imagesx($src);
                $origH = imagesy($src);
            }
        }

        $scale = min(1.0, $maxWidth / $origW, $maxHeight / $origH);
        $targetW = max(1, (int) round($origW * $scale));
        $targetH = max(1, (int) round($origH * $scale));

        $canvas = imagecreatetruecolor($targetW, $targetH);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $src, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);

        ob_start();
        $encoded = imagewebp($canvas, null, $quality);
        $binary = ob_get_clean();

        if (! $encoded || $binary === false || $binary === '') {
            return $file->store($directory, 'public');
        }

        $relativePath = trim($directory, '/').'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($relativePath, $binary);

        return $relativePath;
    }
}
