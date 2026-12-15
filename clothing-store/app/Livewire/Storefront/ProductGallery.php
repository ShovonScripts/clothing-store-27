<?php

declare(strict_types=1);

namespace App\Livewire\Storefront;

use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class ProductGallery extends Component
{
    #[Url(history: true)]
    public int $currentImageIndex = 0;

    public Product $product;

    public array $images = [];

    public function mount(Product $product): void
    {
        $this->product = $product->loadMissing('media');
        $this->loadImages();
    }

    public function loadImages(): void
    {
        $media = $this->product->getMedia('gallery');
        $this->images = $media->map(function ($media) {
            $normalize = function (?string $url): ?string {
                if (! $url) {
                    return null;
                }
                $path = parse_url($url, PHP_URL_PATH);
                $host = parse_url($url, PHP_URL_HOST);
                if ($path && $host && in_array($host, ['localhost', '127.0.0.1'], true) && str_starts_with($path, '/storage/')) {
                    return $path;
                }

                return $url;
            };

            return [
                'id' => $media->id,
                'url' => $normalize($media->getUrl('large')),
                'thumb' => $normalize($media->getUrl('thumb')),
                'alt' => $media->getCustomProperty('alt') ?? $this->product->getDisplayNameAttribute(),
                'color_id' => $media->getCustomProperty('color_id'),
                'size' => $media->getCustomProperty('size'),
            ];
        })->toArray();
    }

    #[On('variant-selected')]
    public function selectImageForVariant(?int $colorId = null, ?string $size = null): void
    {
        $matchIndex = null;

        if ($colorId && filled($size)) {
            $matchIndex = collect($this->images)->search(
                fn (array $img): bool => (int) ($img['color_id'] ?? 0) === $colorId
                    && (string) ($img['size'] ?? '') === $size
            );
        }

        if (($matchIndex === false || $matchIndex === null) && $colorId) {
            $matchIndex = collect($this->images)->search(
                fn (array $img): bool => (int) ($img['color_id'] ?? 0) === $colorId
            );
        }

        if (($matchIndex === false || $matchIndex === null) && filled($size)) {
            $matchIndex = collect($this->images)->search(
                fn (array $img): bool => (string) ($img['size'] ?? '') === $size
            );
        }

        if (is_int($matchIndex)) {
            $this->currentImageIndex = $matchIndex;
        }
    }

    public function setCurrentImage(int $index): void
    {
        if ($index >= 0 && $index < count($this->images)) {
            $this->currentImageIndex = $index;
        }
    }

    public function nextImage(): void
    {
        $this->currentImageIndex = ($this->currentImageIndex + 1) % count($this->images);
    }

    public function previousImage(): void
    {
        $this->currentImageIndex = ($this->currentImageIndex - 1 + count($this->images)) % count($this->images);
    }

    public function getCurrentImage(): ?array
    {
        return $this->images[$this->currentImageIndex] ?? null;
    }

    public function getImageCount(): int
    {
        return count($this->images);
    }

    public function hasMultipleImages(): bool
    {
        return count($this->images) > 1;
    }

    public function render()
    {
        return view('livewire.storefront.product-gallery', [
            'product' => $this->product,
            'currentImage' => $this->getCurrentImage(),
            'hasMultipleImages' => $this->hasMultipleImages(),
            'currentImageIndex' => $this->currentImageIndex,
            'images' => $this->images,
        ]);
    }
}
