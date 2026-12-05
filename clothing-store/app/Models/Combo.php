<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Combo extends Model implements HasMedia
{
    use HasFactory, HasSlug, InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'offer_id',
        'name',
        'name_bn',
        'slug',
        'short_description',
        'description',
        'specifications',
        'combo_price',
        'individual_total_price',
        'savings_amount',
        'is_active',
        'is_featured',
        'published_at',
        'promo_starts_at',
        'promo_ends_at',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image_path',
    ];

    protected $casts = [
        'combo_price' => 'integer',
        'individual_total_price' => 'integer',
        'savings_amount' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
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

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ComboItem::class)->orderBy('sort_order');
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

    public function scopePublished($query)
    {
        return $query->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getEffectivePrice(): int
    {
        return $this->combo_price;
    }

    public function getSavingsPercentage(): int
    {
        if ($this->individual_total_price <= 0 || $this->combo_price >= $this->individual_total_price) {
            return 0;
        }

        return (int) round((($this->individual_total_price - $this->combo_price) / $this->individual_total_price) * 100);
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

    public function getTotalIndividualPrice(): int
    {
        return $this->items->sum(function (ComboItem $item) {
            $price = $item->product_variant_id
                ? $item->variant?->getEffectivePrice()
                : $item->product?->price;

            return ($price ?? 0) * $item->quantity;
        });
    }

    public function recalculatePricing(): void
    {
        $total = 0;
        foreach ($this->items as $item) {
            $price = $item->product_variant_id
                ? $item->variant?->getEffectivePrice()
                : $item->product?->price;
            $total += ($price ?? 0) * $item->quantity;
        }
        $this->individual_total_price = $total;
        $this->savings_amount = max(0, $total - $this->combo_price);
        $this->save();
    }
}
