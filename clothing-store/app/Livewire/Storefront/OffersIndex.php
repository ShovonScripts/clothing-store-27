<?php

declare(strict_types=1);

namespace App\Livewire\Storefront;

use App\Models\Category;
use App\Models\Offer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class OffersIndex extends Component
{
    use WithPagination;

    #[Url(as: 'category', history: true)]
    public string $categorySlug = '';

    #[Url(history: true)]
    public string $type = '';

    #[Url(history: true)]
    public bool $featured = false;

    #[Url(history: true)]
    public string $sort = 'newest';

    #[Url(history: true)]
    public string $q = '';

    public int $perPage = 12;

    public bool $mobileMenuOpen = false;

    protected static ?Collection $filterCategoriesStaticCache = null;

    public function mount(string $categorySlug = ''): void
    {
        $this->categorySlug = $categorySlug;
    }

    public function updatingCategorySlug(): void
    {
        $this->resetPage();
    }

    public function updatingType(): void
    {
        $this->resetPage();
    }

    public function updatingFeatured(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function updatingQ(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        if (! in_array($this->perPage, [12, 24, 48], true)) {
            $this->perPage = 12;
        }
    }

    public function clearFilters(): void
    {
        $this->categorySlug = '';
        $this->type = '';
        $this->featured = false;
        $this->sort = 'newest';
        $this->q = '';
        $this->resetPage();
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

    public function getActiveCategoryProperty(): ?Category
    {
        return $this->categorySlug === ''
            ? null
            : Category::where('is_active', true)->where('slug', $this->categorySlug)->first();
    }

    public function getOffersProperty(): LengthAwarePaginator
    {
        $query = Offer::query()
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function (Builder $q) {
                $q->whereNull('promo_starts_at')
                    ->orWhere('promo_starts_at', '<=', now());
            })
            ->where(function (Builder $q) {
                $q->whereNull('promo_ends_at')
                    ->orWhere('promo_ends_at', '>=', now());
            })
            ->with(['category', 'media', 'combo'])
            ->when($this->activeCategory, function (Builder $query, $activeCategory) {
                $descendantIds = $activeCategory->descendants()->pluck('id')->toArray();
                $descendantIds[] = $activeCategory->id;
                $query->whereIn('category_id', $descendantIds);
            })
            ->when($this->type === 'combo', function (Builder $query) {
                $query->where('is_combo', true);
            })
            ->when($this->type === 'product', function (Builder $query) {
                $query->where('is_combo', false);
            })
            ->when($this->featured, function (Builder $query) {
                $query->where('is_featured', true);
            })
            ->when($this->q, function (Builder $query) {
                $query->where(function (Builder $subQuery) {
                    $subQuery->where('name', 'like', "%{$this->q}%")
                        ->orWhere('name_bn', 'like', "%{$this->q}%")
                        ->orWhere('short_description', 'like', "%{$this->q}%")
                        ->orWhere('description', 'like', "%{$this->q}%");
                });
            })
            ->when($this->sort === 'newest', function (Builder $query) {
                $query->latest('published_at');
            })
            ->when($this->sort === 'oldest', function (Builder $query) {
                $query->oldest('published_at');
            })
            ->when($this->sort === 'price_asc', function (Builder $query) {
                $query->orderBy('offer_price', 'asc');
            })
            ->when($this->sort === 'price_desc', function (Builder $query) {
                $query->orderBy('offer_price', 'desc');
            })
            ->when($this->sort === 'popular', function (Builder $query) {
                $query->orderBy('views', 'desc');
            });

        return $query->paginate($this->perPage)->withQueryString();
    }

    public function render()
    {
        return view('livewire.storefront.offers-index', [
            'offers' => $this->offers,
        ]);
    }
}
