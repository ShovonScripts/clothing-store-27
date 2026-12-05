<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Offer extends Model implements HasMedia
{
    use HasFactory, HasSlug, InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'name',
        'name_bn',
        'slug',
        'short_description',
        'description',
        'specifications',
        'delivery_info',
        'return_info',
        'youtube_url',
        'regular_price',
        'offer_price',
        'cost_price',
        'is_active',
        'is_featured',
        'is_combo',
        'published_at',
        'promo_starts_at',
        'promo_ends_at',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image_path',
        'category_id',
    ];

    protected $casts = [
        'regular_price' => 'integer',
        'offer_price' => 'integer',
        'cost_price' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_combo' => 'boolean',
        'published_at' => 'datetime',
        'promo_starts_at' => 'datetime',
        'promo_ends_at' => 'datetime',
        'sort_order' => 'integer',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->withResponsiveImages()
            ->registerMediaConversions(function () {
                $this->addMediaConversion('thumb')
                    ->width(400)
                    ->height(400)
                    ->fit(Fit::Crop)
                    ->format('webp')
                    ->quality(80);
                $this->addMediaConversion('card')
                    ->width(600)
                    ->height(600)
                    ->fit(Fit::Crop)
                    ->format('webp')
                    ->quality(80);
                $this->addMediaConversion('large')
                    ->width(1200)
                    ->height(1200)
                    ->fit(Fit::Crop)
                    ->format('webp')
                    ->quality(85);
            });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function combo(): HasOne
    {
        return $this->hasOne(Combo::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('promo_starts_at')
                    ->orWhere('promo_starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('promo_ends_at')
                    ->orWhere('promo_ends_at', '>=', now());
            });
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeCombo($query)
    {
        return $query->where('is_combo', true);
    }

    public function scopePublished($query)
    {
        return $query->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getEffectivePrice(): int
    {
        return $this->offer_price ?? $this->regular_price ?? 0;
    }

    public function getDiscountPercentage(): int
    {
        if (! $this->regular_price || ! $this->offer_price || $this->regular_price <= $this->offer_price) {
            return 0;
        }

        return (int) round((($this->regular_price - $this->offer_price) / $this->regular_price) * 100);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name;
    }

    public function getFirstImageUrl(string $conversion = 'card'): ?string
    {
        // Use eager loaded media if available to avoid N+1 queries
        if ($this->relationLoaded('media')) {
            $media = $this->getRelation('media')->first();

            return $media?->getUrl($conversion);
        }

        $media = $this->getFirstMedia('gallery');

        return $media?->getUrl($conversion);
    }

    public function getYoutubeEmbedUrl(): ?string
    {
        if (empty($this->youtube_url)) {
            return null;
        }

        $url = $this->youtube_url;

        // Handle various YouTube URL formats
        $patterns = [
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/v\/)([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return 'https://www.youtube.com/embed/'.$matches[1].'?rel=0&modestbranding=1';
            }
        }

        return null;
    }
}
