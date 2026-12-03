<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Category extends Model
{
    use HasFactory, HasSlug;

    protected static function booted(): void
    {
        static::saving(function (Category $category): void {
            if (! $category->parent_id) {
                return;
            }

            if ((int) $category->parent_id === (int) $category->getKey()) {
                throw ValidationException::withMessages([
                    'parent_id' => __('A category cannot be its own parent.'),
                ]);
            }

            if ($category->exists && $category->descendants()->whereKey($category->parent_id)->exists()) {
                throw ValidationException::withMessages([
                    'parent_id' => __('A category cannot be moved under one of its own subcategories.'),
                ]);
            }
        });
    }

    protected $fillable = [
        'parent_id',
        'name',
        'name_bn',
        'slug',
        'description',
        'image_path',
        'sort_order',
        'is_active',
        'show_on_home',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'show_on_home' => 'boolean',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * Return a query for every nested child category, at any depth.
     */
    public function descendants(): Builder
    {
        $descendantIds = [];
        $parentIds = [$this->getKey()];

        while ($parentIds !== []) {
            $children = static::query()
                ->whereIn('parent_id', $parentIds)
                ->whereNotIn('id', array_merge($descendantIds, [$this->getKey()]))
                ->pluck('id');

            $parentIds = $children->all();
            $descendantIds = array_merge($descendantIds, $parentIds);
        }

        return static::query()->whereIn('id', $descendantIds);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function activeChildren(): HasMany
    {
        return $this->children()->where('is_active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function getDisplayNameAttribute(): string
    {
        return app()->getLocale() === 'bn' && $this->name_bn
            ? $this->name_bn
            : $this->name;
    }

    public function getSafeDisplayNameAttribute(): string
    {
        $name = $this->getDisplayNameAttribute();
        if (is_array($name)) {
            $name = $this->name ?? '';
        }
        if (! is_string($name)) {
            $name = '';
        }

        return (string) $name;
    }

    public function displayName(): string
    {
        return $this->getSafeDisplayNameAttribute();
    }

    public function getDisplayNameArrayAttribute(): array
    {
        return [
            'en' => $this->name ?? '',
            'bn' => $this->name_bn ?? '',
        ];
    }
}
