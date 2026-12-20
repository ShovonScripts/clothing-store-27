<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Services\ImageOptimizer;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ImageOptimizerTest extends TestCase
{
    #[Test]
    public function large_png_is_resized_converted_to_jpeg_and_compressed_under_350kb(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('GD extension not available.');
        }

        Storage::fake('public');

        // Build a large 2400x1800 PNG with gradients/noise so it starts well over 350 KB.
        $img = imagecreatetruecolor(2400, 1800);
        for ($y = 0; $y < 1800; $y += 6) {
            for ($x = 0; $x < 2400; $x += 6) {
                $color = imagecolorallocate($img, ($x * 7 + $y) % 256, ($y * 5) % 256, ($x + $y * 3) % 256);
                imagefilledrectangle($img, $x, $y, $x + 5, $y + 5, $color);
            }
        }

        ob_start();
        imagepng($img, null, 0);
        $pngData = (string) ob_get_clean();
        imagedestroy($img);

        Storage::disk('public')->put('products/huge-photo.png', $pngData);
        $originalSize = strlen($pngData);
        $this->assertGreaterThan(358400, $originalSize, 'Seed PNG should exceed 350 KB.');

        $optimizedPath = app(ImageOptimizer::class)->optimizeToJpeg('products/huge-photo.png', 'public', 1600, 358400);

        $this->assertSame('products/huge-photo.jpg', $optimizedPath);
        Storage::disk('public')->assertMissing('products/huge-photo.png');
        Storage::disk('public')->assertExists($optimizedPath);

        $resultBytes = Storage::disk('public')->get($optimizedPath);
        $this->assertLessThanOrEqual(358400, strlen($resultBytes));

        $info = getimagesizefromstring($resultBytes);
        $this->assertNotFalse($info);
        $this->assertSame('image/jpeg', $info['mime']);
        $this->assertLessThanOrEqual(1600, $info[0]);
        $this->assertLessThanOrEqual(1600, $info[1]);
    }
}
