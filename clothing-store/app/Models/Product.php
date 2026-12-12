<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection as SupportCollection;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Product extends Model implements HasMedia
{
    use HasFactory, HasSlug, InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'name',
        'name_bn',
        'slug',
        'sku',
        'short_description',
        'description',
        'fabric',
        'fit',
        'care',
        'price',
        'compare_at_price',
        'cost_price',
        'is_active',
        'is_featured',
        'is_new',
        'size_chart_id',
        'meta_title',
        'meta_description',
        'sold_count',
        'views',
        'published_at',
    ];

    protected $casts = [
        'price' => 'integer',
        'compare_at_price' => 'integer',
        'cost_price' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'sold_count' => 'integer',
        'views' => 'integer',
        'published_at' => 'datetime',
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
                    ->quality(80)
                    ->nonQueued();
                $this->addMediaConversion('card')
                    ->width(600)
                    ->height(600)
                    ->fit(Fit::Crop)
                    ->format('webp')
                    ->quality(80)
                    ->nonQueued();
                $this->addMediaConversion('large')
                    ->width(1200)
                    ->height(1200)
                    ->fit(Fit::Crop)
                    ->format('webp')
                    ->quality(85)
                    ->nonQueued();
            });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sizeChart(): BelongsTo
    {
        return $this->belongsTo(SizeChart::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function activeVariants(): HasMany
    {
        return $this->variants()->where('is_active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeNew($query)
    {
        return $query->where('is_new', true);
    }

    public function getEffectivePrice(int $variantId = 0): int
    {
        if ($variantId) {
            $variant = $this->variants()->find($variantId);
            if ($variant && $variant->price !== null) {
                return $variant->price;
            }
        }

        return $this->price;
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

            return $this->normalizeStorageUrl($media?->getUrl($conversion));
        }

        $media = $this->getFirstMedia('gallery');

        return $this->normalizeStorageUrl($media?->getUrl($conversion));
    }

    protected function normalizeStorageUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $path = parse_url($url, PHP_URL_PATH);
        $host = parse_url($url, PHP_URL_HOST);

        if ($path && $host && ($host === $appHost || in_array($host, ['localhost', '127.0.0.1'], true)) && str_starts_with($path, '/storage/')) {
            return $path;
        }

        return $url;
    }

    public function getActiveVariantsWithStock(): SupportCollection
    {
        if ($this->relationLoaded('variants')) {
            return $this->variants->where('is_active', true)->where('stock', '>', 0);
        }

        return $this->activeVariants()->where('stock', '>', 0)->get();
    }
}
