<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Banner extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    public const PLACEMENT_OPTIONS = [
        'home_primary' => 'Homepage — Main Hero Banner',
        'home_support_1' => 'Homepage — Supporting Banner 1',
        'home_support_2' => 'Homepage — Supporting Banner 2',
        'home_mid' => 'Homepage — Mid-Page Promo Banner',
        'home_bottom' => 'Homepage — Bottom Banner',
        'facebook_cta' => 'Visit Our Facebook Banner (Above Footer)',
        'popup' => 'Pop-up Banner (Sitewide Modal)',
        'shop_top' => 'Shop Page — Top Banner',
        'other' => 'Other / Custom Campaign Banner',
        'hero' => 'Legacy Hero (Main Fallback)',
    ];

    public const HOMEPAGE_PLACEMENTS = ['home_primary', 'home_support_1', 'home_support_2', 'hero'];

    public const PROMO_PLACEMENTS = ['shop_top', 'home_mid', 'home_bottom', 'facebook_cta'];

    protected $fillable = [
        'title',
        'subtitle',
        'button_text',
        'button_link',
        'image_path',
        'placement',
        'sort_order',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        $clear = static function (): void {
            Cache::forget('storefront.active_popup_banner');
            Cache::forget('storefront.active_shop_banner');
            Cache::forget('storefront.active_home_mid_banner');
            Cache::forget('storefront.active_home_bottom_banner');
            Cache::forget('storefront.active_facebook_banner');
        };

        static::saved($clear);
        static::deleted($clear);
    }

    public static function placementLabel(string $placement): string
    {
        return __(self::PLACEMENT_OPTIONS[$placement] ?? ucfirst(str_replace('_', ' ', $placement)));
    }

    public static function activeForPlacement(string $placement): ?self
    {
        $cacheKey = match ($placement) {
            'popup' => 'storefront.active_popup_banner',
            'shop_top' => 'storefront.active_shop_banner',
            'home_mid' => 'storefront.active_home_mid_banner',
            'home_bottom' => 'storefront.active_home_bottom_banner',
            'facebook_cta' => 'storefront.active_facebook_banner',
            default => "storefront.active_banner_{$placement}",
        };

        return Cache::remember($cacheKey, 60, function () use ($placement): ?self {
            return self::query()
                ->active()
                ->where('placement', $placement)
                ->orderBy('sort_order')
                ->latest('id')
                ->first();
        });
    }

    public function getImageUrl(): ?string
    {
        if (! filled($this->image_path)) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://', '/'])) {
            $path = parse_url($this->image_path, PHP_URL_PATH);
            $host = parse_url($this->image_path, PHP_URL_HOST);

            if ($path && $host && in_array($host, ['localhost', '127.0.0.1'], true) && str_starts_with($path, '/storage/')) {
                return $path;
            }

            return $this->image_path;
        }

        return '/storage/'.ltrim($this->image_path, '/');
    }

    public function getScheduleStatus(): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return 'scheduled';
        }

        if ($this->ends_at && $this->ends_at->isPast()) {
            return 'expired';
        }

        return 'live';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->withResponsiveImages()
            ->registerMediaConversions(function () {
                $this->addMediaConversion('thumb')
                    ->width(400)
                    ->height(300)
                    ->format('webp')
                    ->quality(80);
                $this->addMediaConversion('card')
                    ->width(800)
                    ->height(600)
                    ->format('webp')
                    ->quality(80);
                $this->addMediaConversion('large')
                    ->width(1920)
                    ->height(1080)
                    ->format('webp')
                    ->quality(85);
            });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function scopeByPlacement($query, string $placement)
    {
        return $query->where('placement', $placement);
    }
}
