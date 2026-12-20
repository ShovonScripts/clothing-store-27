<?php

declare(strict_types=1);

namespace App\Livewire\Storefront;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Shop extends Component
{
    use WithPagination;

    #[Url(as: 'category', history: true)]
    public string $categorySlug = '';

    #[Url(history: true)]
    public array $sizes = [];

    #[Url(history: true)]
    public array $colors = [];

    #[Url(history: true)]
    public int $priceMin = 0;

    #[Url(history: true)]
    public int $priceMax = 0;

    #[Url(history: true)]
    public string $sort = 'newest';

    #[Url(history: true)]
    public string $viewMode = 'color';

    public int $perPage = 12;

    protected static ?Collection $filterCategoriesStaticCache = null;

    protected static ?Collection $filterColorsStaticCache = null;

    public static function clearFilterCaches(): void
    {
        self::$filterCategoriesStaticCache = null;
        self::$filterColorsStaticCache = null;
    }

    public function mount(string $categorySlug = ''): void
    {
        $this->categorySlug = $categorySlug;
    }

    public function updatingSizes(): void
    {
        $this->resetPage();
    }

    public function updatingColors(): void
    {
        $this->resetPage();
    }

    public function updatingPriceMin(): void
    {
        $this->resetPage();
    }

    public function updatingPriceMax(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        if (! in_array($this->perPage, [12, 24, 48], true)) {
            $this->perPage = 12;
        }
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        if (! in_array($this->sort, ['newest', 'oldest', 'price_asc', 'price_desc', 'popular'], true)) {
            $this->sort = 'newest';
        }
    }

    public function setViewMode(string $mode): void
    {
        $this->viewMode = in_array($mode, ['color', 'grouped'], true) ? $mode : 'color';
    }

    public function removeColor(int $colorId): void
    {
        $this->colors = array_values(array_filter(
            $this->colors,
            fn ($id): bool => (int) $id !== $colorId,
        ));
        $this->resetPage();
    }

    public function removeSize(string $size): void
    {
        $this->sizes = array_values(array_filter(
            $this->sizes,
            fn ($s): bool => (string) $s !== $size,
        ));
        $this->resetPage();
    }

    public function clearPriceFilter(): void
    {
        $this->priceMin = 0;
        $this->priceMax = 0;
        $this->resetPage();
    }

    public function updatedCategorySlug(string $value): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->categorySlug = '';
        $this->sizes = [];
        $this->colors = [];
        $this->priceMin = 0;
        $this->priceMax = 0;
        $this->sort = 'newest';
        $this->resetPage();
    }

    public function hasActiveFilters(): bool
    {
        return $this->categorySlug !== '' || ! empty($this->sizes) || ! empty($this->colors) || $this->priceMin > 0 || $this->priceMax > 0;
    }

    public function getFilterCategoriesProperty(): Collection
    {
        if (self::$filterCategoriesStaticCache !== null) {
            return self::$filterCategoriesStaticCache;
        }

        return self::$filterCategoriesStaticCache = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with('activeChildren')
            ->orderBy('sort_order')
            ->get();
    }

    public function getFilterColorsProperty(): Collection
    {
        if (self::$filterColorsStaticCache !== null) {
            return self::$filterColorsStaticCache;
        }

        return self::$filterColorsStaticCache = Color::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function getActiveCategoryProperty(): ?Category
    {
        return $this->categorySlug === ''
            ? null
            : Category::where('is_active', true)->where('slug', $this->categorySlug)->first();
    }

    public function getProductsProperty(): LengthAwarePaginator
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with(['category', 'variants.color', 'media'])
            ->when($this->activeCategory, function (Builder $query, $activeCategory) {
                $descendantIds = $activeCategory->descendants()->pluck('id')->toArray();
                $descendantIds[] = $activeCategory->id;
                $query->whereIn('category_id', $descendantIds);
            })
            ->when($this->sizes, function (Builder $query) {
                $query->whereHas('variants', function (Builder $q) {
                    $q->whereIn('size', $this->sizes)->where('is_active', true);
                });
            })
            ->when($this->colors, function (Builder $query) {
                $query->whereHas('variants', function (Builder $q) {
                    $q->whereIn('color_id', $this->colors)->where('is_active', true);
                });
            })
            ->when($this->priceMin > 0, function (Builder $query) {
                $minimumPrice = max(0, $this->priceMin) * 100;

                $query->where(function (Builder $q) use ($minimumPrice) {
                    $q->where('price', '>=', $minimumPrice)
                        ->orWhereHas('variants', function (Builder $vq) use ($minimumPrice) {
                            $vq->where('is_active', true)->where('price', '>=', $minimumPrice);
                        });
                });
            })
            ->when($this->priceMax > 0, function (Builder $query) {
                $maximumPrice = max(0, $this->priceMax) * 100;

                $query->where(function (Builder $q) use ($maximumPrice) {
                    $q->where('price', '<=', $maximumPrice)
                        ->orWhereHas('variants', function (Builder $vq) use ($maximumPrice) {
                            $vq->where('is_active', true)->where('price', '<=', $maximumPrice);
                        });
                });
            })
            ->when($this->sort === 'newest', function (Builder $query) {
                $query->latest('published_at');
            })
            ->when($this->sort === 'oldest', function (Builder $query) {
                $query->oldest('published_at');
            })
            ->when($this->sort === 'price_asc', function (Builder $query) {
                $query->orderBy('price', 'asc');
            })
            ->when($this->sort === 'price_desc', function (Builder $query) {
                $query->orderBy('price', 'desc');
            })
            ->when($this->sort === 'popular', function (Builder $query) {
                $query->orderBy('sold_count', 'desc');
            });

        return $query->paginate($this->perPage)->withQueryString();
    }

    public function render()
    {
        return view('livewire.storefront.shop', [
            'products' => $this->products,
        ]);
    }
}
