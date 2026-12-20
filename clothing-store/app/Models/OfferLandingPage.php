<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class OfferLandingPage extends Model
{
    use HasFactory;

    public const TARGET_PRODUCT = 'product';

    public const TARGET_COMBO = 'combo';

    protected $fillable = [
        'target_type',
        'product_id',
        'combo_id',
        'headline',
        'description',
        'promo_content',
        'hero_image',
        'youtube_url',
        'regular_price',
        'offer_price',
        'cta_label',
        'is_published',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
    ];

    protected $casts = [
        'product_id' => 'integer',
        'combo_id' => 'integer',
        'regular_price' => 'integer',
        'offer_price' => 'integer',
        'is_published' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (OfferLandingPage $landing): void {
            if (! in_array($landing->target_type, [self::TARGET_PRODUCT, self::TARGET_COMBO], true)) {
                throw new InvalidArgumentException('Invalid offer landing target_type.');
            }

            if ($landing->target_type === self::TARGET_PRODUCT) {
                if (! $landing->product_id) {
                    throw new InvalidArgumentException('A product must be selected when target_type is product.');
                }
                $landing->combo_id = null;
            } else {
                if (! $landing->combo_id) {
                    throw new InvalidArgumentException('A combo must be selected when target_type is combo.');
                }
                $landing->product_id = null;
            }
        });

        $syncVisibility = static function (): void {
            $current = self::query()->with(['product', 'combo'])->latest('id')->first();
            $enabled = $current?->isPublishedAndReady() ?? false;
            $settings = app(\App\Services\SettingsService::class);
            $settings->set('offers_landing_enabled', $enabled ? '1' : '0', 'bool', 'marketing');
            $settings->clearCache();
        };

        static::saved($syncVisibility);
        static::deleted($syncVisibility);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function combo(): BelongsTo
    {
        return $this->belongsTo(Combo::class);
    }

    public static function current(): ?self
    {
        return self::query()->latest('id')->first();
    }

    public function isProductTarget(): bool
    {
        return $this->target_type === self::TARGET_PRODUCT;
    }

    public function isComboTarget(): bool
    {
        return $this->target_type === self::TARGET_COMBO;
    }

    public function isPublishedAndReady(): bool
    {
        if (! $this->is_published) {
            return false;
        }

        if ($this->isProductTarget()) {
            return (bool) ($this->product && $this->product->is_active);
        }

        if ($this->isComboTarget()) {
            return (bool) ($this->combo && $this->combo->is_active);
        }

        return false;
    }

    public function getTargetDisplayName(): string
    {
        if ($this->isProductTarget() && $this->product) {
            return $this->product->getDisplayNameAttribute();
        }

        if ($this->isComboTarget() && $this->combo) {
            return $this->combo->getDisplayNameAttribute();
        }

        return $this->headline;
    }

    public function getEffectiveOfferPrice(?ProductVariant $variant = null): int
    {
        if ($this->offer_price !== null && $this->offer_price > 0) {
            return $this->offer_price;
        }

        if ($this->isProductTarget() && $this->product) {
            return $variant?->price ?? $this->product->price;
        }

        if ($this->isComboTarget() && $this->combo) {
            return $this->combo->combo_price;
        }

        return 0;
    }

    public function getEffectiveRegularPrice(?ProductVariant $variant = null): ?int
    {
        if ($this->regular_price !== null && $this->regular_price > 0) {
            return $this->regular_price;
        }

        if ($this->isProductTarget() && $this->product) {
            return $this->product->compare_at_price ?? ($variant?->price ?? $this->product->price);
        }

        if ($this->isComboTarget() && $this->combo) {
            $individual = $this->combo->individual_total_price > 0
                ? $this->combo->individual_total_price
                : $this->combo->getTotalIndividualPrice();

            return $individual > 0 ? $individual : null;
        }

        return null;
    }

    public function getDiscountPercentage(?ProductVariant $variant = null): int
    {
        $regular = $this->getEffectiveRegularPrice($variant);
        $offer = $this->getEffectiveOfferPrice($variant);

        if (! $regular || $offer <= 0 || $regular <= $offer) {
            return 0;
        }

        return (int) round((($regular - $offer) / $regular) * 100);
    }

    public function getSavingsAmount(?ProductVariant $variant = null): int
    {
        $regular = $this->getEffectiveRegularPrice($variant);
        $offer = $this->getEffectiveOfferPrice($variant);

        if (! $regular || $offer <= 0 || $regular <= $offer) {
            return 0;
        }

        return $regular - $offer;
    }

    public function getHeroImageUrl(): ?string
    {
        if (filled($this->hero_image)) {
            if (Str::startsWith($this->hero_image, ['http://', 'https://', '/'])) {
                return $this->normalizeLocalUrl($this->hero_image);
            }

            return $this->normalizeLocalUrl(Storage::disk('public')->url($this->hero_image));
        }

        if ($this->isProductTarget() && $this->product) {
            return $this->normalizeLocalUrl($this->product->getFirstImageUrl('large'));
        }

        if ($this->isComboTarget() && $this->combo) {
            return $this->normalizeLocalUrl(
                $this->combo->getFirstImageUrl('large')
                    ?? $this->combo->items->first()?->product?->getFirstImageUrl('large')
            );
        }

        return null;
    }

    public function getGalleryImages(): array
    {
        if (filled($this->hero_image)) {
            $hero = $this->getHeroImageUrl();

            if (! $hero) {
                return [];
            }

            return [[
                'thumb' => $hero,
                'large' => $hero,
                'alt' => $this->headline ?: $this->getTargetDisplayName(),
            ]];
        }

        $images = [];
        $target = $this->isProductTarget() ? $this->product : $this->combo;
        if ($target) {
            foreach ($target->getMedia('gallery') as $media) {
                $large = $this->normalizeLocalUrl($media->getUrl('large'));
                if (! $large || collect($images)->contains('large', $large)) {
                    continue;
                }
                $images[] = [
                    'thumb' => $this->normalizeLocalUrl($media->getUrl('thumb')) ?? $large,
                    'large' => $large,
                    'alt' => $media->getCustomProperty('alt') ?? $this->getTargetDisplayName(),
                ];
            }
        }

        if ($this->isComboTarget() && $this->combo) {
            foreach ($this->combo->items as $item) {
                if (! $item->product) {
                    continue;
                }
                foreach ($item->product->getMedia('gallery') as $media) {
                    $large = $this->normalizeLocalUrl($media->getUrl('large'));
                    if (! $large || collect($images)->contains('large', $large)) {
                        continue;
                    }
                    $images[] = [
                        'thumb' => $this->normalizeLocalUrl($media->getUrl('thumb')) ?? $large,
                        'large' => $large,
                        'alt' => $item->product->getDisplayNameAttribute(),
                    ];
                }
            }
        }

        return $images;
    }

    protected function normalizeLocalUrl(?string $url): ?string
    {
        if (! filled($url)) {
            return null;
        }

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $urlHost = parse_url($url, PHP_URL_HOST);
        $path = parse_url($url, PHP_URL_PATH);

        if ($path && $urlHost && ($urlHost === $appHost || in_array($urlHost, ['localhost', '127.0.0.1'], true)) && Str::startsWith($path, '/storage/')) {
            return $path;
        }

        return $url;
    }

    public function getOgImageUrl(): ?string
    {
        if (filled($this->og_image)) {
            if (Str::startsWith($this->og_image, ['http://', 'https://', '/'])) {
                return $this->og_image;
            }

            return Storage::disk('public')->url($this->og_image);
        }

        return $this->getHeroImageUrl();
    }

    public function getYoutubeEmbedUrl(): ?string
    {
        if (empty($this->youtube_url)) {
            return null;
        }

        $patterns = [
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/v\/)([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $this->youtube_url, $matches)) {
                return 'https://www.youtube.com/embed/'.$matches[1].'?rel=0&modestbranding=1';
            }
        }

        return null;
    }
}
