<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ImageOptimizer
{
    /**
     * Optimize an image on a filesystem disk: resize within $maxDimension,
     * flatten transparency to white, convert to JPEG, and compress iteratively
     * until it fits within $targetMaxBytes (default: 350 KB).
     *
     * Returns the relative path to the optimized JPEG on the same disk.
     */
    public function optimizeToJpeg(
        string $relativePath,
        string $disk = 'public',
        int $maxDimension = 1600,
        int $targetMaxBytes = 358400, // 350 KB
    ): string {
        $storage = Storage::disk($disk);

        if (! extension_loaded('gd') || ! $storage->exists($relativePath)) {
            return $relativePath;
        }

        $absolutePath = $storage->path($relativePath);
        $raw = @file_get_contents($absolutePath);

        if ($raw === false || $raw === '') {
            return $relativePath;
        }

        $imageInfo = @getimagesizefromstring($raw);
        if ($imageInfo === false) {
            return $relativePath;
        }

        [$origWidth, $origHeight] = $imageInfo;
        $mime = $imageInfo['mime'] ?? '';

        // Skip already small JPEGs that don't need resizing
        if (
            $mime === 'image/jpeg'
            && strlen($raw) <= $targetMaxBytes
            && $origWidth <= $maxDimension
            && $origHeight <= $maxDimension
        ) {
            return $relativePath;
        }

        $source = @imagecreatefromstring($raw);
        if ($source === false) {
            return $relativePath;
        }

        // Fix mobile camera EXIF orientation for JPEGs
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            try {
                $exif = @exif_read_data($absolutePath);
                $orientation = (int) ($exif['Orientation'] ?? 1);
                $source = match ($orientation) {
                    3 => imagerotate($source, 180, 0) ?: $source,
                    6 => imagerotate($source, -90, 0) ?: $source,
                    8 => imagerotate($source, 90, 0) ?: $source,
                    default => $source,
                };
                $origWidth = imagesx($source);
                $origHeight = imagesy($source);
            } catch (Throwable) {
                // Ignore malformed EXIF metadata
            }
        }

        // Calculate proportional target dimensions (never upscale)
        $scale = min(1.0, $maxDimension / max(1, $origWidth), $maxDimension / max(1, $origHeight));
        $targetWidth = max(1, (int) round($origWidth * $scale));
        $targetHeight = max(1, (int) round($origHeight * $scale));

        $canvas = $this->renderOnWhiteCanvas($source, $origWidth, $origHeight, $targetWidth, $targetHeight);
        imagedestroy($source);

        if ($canvas === null) {
            return $relativePath;
        }

        // Iteratively compress JPEG until it is <= $targetMaxBytes
        $qualities = [82, 76, 70, 64, 58, 52, 46, 40];
        $encoded = $this->encodeWithQualitySteps($canvas, $qualities, $targetMaxBytes);

        // If still larger than target, downscale once more to 1000px and retry
        if ($encoded === null || strlen($encoded) > $targetMaxBytes) {
            if (max($targetWidth, $targetHeight) > 1000) {
                $scale2 = min(1.0, 1000 / max(1, $targetWidth), 1000 / max(1, $targetHeight));
                $w2 = max(1, (int) round($targetWidth * $scale2));
                $h2 = max(1, (int) round($targetHeight * $scale2));
                $smallerCanvas = $this->renderOnWhiteCanvas($canvas, $targetWidth, $targetHeight, $w2, $h2);
                if ($smallerCanvas !== null) {
                    imagedestroy($canvas);
                    $canvas = $smallerCanvas;
                    $encoded = $this->encodeWithQualitySteps($canvas, [72, 64, 56, 48, 40], $targetMaxBytes) ?? $encoded;
                }
            }
        }

        imagedestroy($canvas);

        if ($encoded === null || $encoded === '') {
            return $relativePath;
        }

        $directory = pathinfo($relativePath, PATHINFO_DIRNAME);
        $filename = pathinfo($relativePath, PATHINFO_FILENAME);
        $newPath = ($directory !== '.' && $directory !== '' ? $directory.'/' : '').$filename.'.jpg';

        // Avoid collision if a different non-jpg file shares the same basename
        if ($newPath !== $relativePath && $storage->exists($newPath)) {
            $newPath = ($directory !== '.' && $directory !== '' ? $directory.'/' : '')
                .$filename.'-'.Str::lower(Str::random(6)).'.jpg';
        }

        $storage->put($newPath, $encoded);

        if ($newPath !== $relativePath && $storage->exists($relativePath)) {
            $storage->delete($relativePath);
        }

        return $newPath;
    }

    private function renderOnWhiteCanvas(\GdImage $source, int $srcW, int $srcH, int $dstW, int $dstH): ?\GdImage
    {
        $canvas = imagecreatetruecolor($dstW, $dstH);
        if ($canvas === false) {
            return null;
        }

        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        return $canvas;
    }

    /**
     * @param  list<int>  $qualities
     */
    private function encodeWithQualitySteps(\GdImage $canvas, array $qualities, int $targetMaxBytes): ?string
    {
        $last = null;

        foreach ($qualities as $quality) {
            ob_start();
            $ok = imagejpeg($canvas, null, $quality);
            $data = (string) ob_get_clean();

            if (! $ok || $data === '') {
                continue;
            }

            $last = $data;

            if (strlen($data) <= $targetMaxBytes) {
                return $data;
            }
        }

        return $last;
    }
}
