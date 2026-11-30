<div class="shop-page" x-data="{ filtersOpen: false }" @keydown.escape.window="filtersOpen = false">
    <div class="shop-container">
        <nav class="shop-breadcrumbs" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('home') }}">{{ __('Home') }}</a>
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m7.5 4 6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            @if($this->activeCategory)
                <a href="{{ route('shop') }}">{{ __('Shop') }}</a>
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m7.5 4 6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span aria-current="page">{{ $this->activeCategory->displayName() }}</span>
            @else
                <span aria-current="page">{{ __('Shop') }}</span>
            @endif
        </nav>

        <div class="shop-layout">
            <aside class="shop-sidebar" aria-label="{{ __('Product filters') }}">
                @include('storefront.partials.shop-filters', ['filterPrefix' => 'shop-desktop'])
            </aside>

            <div class="shop-results">
                <header class="shop-results__header">
                    <div class="shop-results__title">
                        <p class="shop-results__eyebrow">{{ __('Find your next favourite') }}</p>
                        <h1>{{ $this->activeCategory?->displayName() ?? __('Shop all products') }}</h1>
                        <p class="shop-results__count">{{ number_format($products->total()) }} {{ $products->total() === 1 ? __('product') : __('products') }}</p>
                    </div>

                    <div class="shop-toolbar">
                        <button type="button" class="shop-toolbar__filter" aria-controls="shop-mobile-filters" :aria-expanded="filtersOpen" @click="filtersOpen = true">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M7 12h10m-7 5h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            {{ __('Filters') }}
                            @if($this->hasActiveFilters())<span class="shop-toolbar__filter-count">{{ count($sizes) + count($colors) + (int) ($priceMin > 0) + (int) ($priceMax > 0) + (int) ($categorySlug !== '') }}</span>@endif
                        </button>
                        <label class="shop-toolbar__control">
                            <span>{{ __('Sort') }}</span>
                            <select wire:model.live="sort" aria-label="{{ __('Sort products') }}">
                                <option value="newest">{{ __('Newest') }}</option>
                                <option value="oldest">{{ __('Oldest') }}</option>
                                <option value="price_asc">{{ __('Price: Low to High') }}</option>
                                <option value="price_desc">{{ __('Price: High to Low') }}</option>
                                <option value="popular">{{ __('Most Popular') }}</option>
                            </select>
                        </label>
                        <label class="shop-toolbar__control shop-toolbar__per-page">
                            <span>{{ __('Show') }}</span>
                            <select wire:model.live="perPage" aria-label="{{ __('Products per page') }}">
                                <option value="12">12</option>
                                <option value="24">24</option>
                                <option value="48">48</option>
                            </select>
                        </label>
                    </div>
                </header>

                @if($this->hasActiveFilters())
                    <div class="shop-active-filters">
                        <span>{{ __('Filters applied') }}</span>
                        <button type="button" wire:click="clearFilters">{{ __('Clear all') }}</button>
                    </div>
                @endif

                <div class="shop-loading" wire:loading role="status" aria-live="polite">{{ __('Updating products...') }}</div>

                @if($products->isNotEmpty())
                    <div class="shop-product-grid" id="product-grid" wire:loading.class="is-updating">
                        @foreach($products as $product)
                            @include('storefront.partials.product-card', ['product' => $product, 'cardKey' => 'shop-product-'.$product->id])
                        @endforeach
                    </div>
                    <div class="shop-pagination">
                        {{ $products->links('vendor.pagination.tailwind') }}
                    </div>
                @else
                    <section class="shop-empty-state" aria-labelledby="shop-empty-title">
                        <span class="shop-empty-state__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" stroke-width="1.6"/><path d="m15.5 15.5 5 5M8 10.5h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span>
                        <h2 id="shop-empty-title">{{ __('No products match these filters') }}</h2>
                        <p>{{ __('Try changing a filter or clear them to see the full collection.') }}</p>
                        @if($this->hasActiveFilters())
                            <button type="button" wire:click="clearFilters" class="shop-empty-state__button">{{ __('Clear filters') }}</button>
                        @else
                            <a href="{{ route('categories') }}" class="shop-empty-state__button">{{ __('Browse categories') }}</a>
                        @endif
                    </section>
                @endif
            </div>
        </div>
    </div>

    <div id="shop-mobile-filters" class="shop-mobile-filters" x-cloak x-show="filtersOpen" x-transition.opacity @click.self="filtersOpen = false">
        <section class="shop-mobile-filters__panel" x-trap.inert="filtersOpen" role="dialog" aria-modal="true" aria-labelledby="shop-mobile-filters-title">
            <header class="shop-mobile-filters__header">
                <h2 id="shop-mobile-filters-title">{{ __('Filter products') }}</h2>
                <button type="button" @click="filtersOpen = false" aria-label="{{ __('Close filters') }}"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
            </header>
            <div class="shop-mobile-filters__body">
                @include('storefront.partials.shop-filters', ['filterPrefix' => 'shop-mobile'])
            </div>
            <footer class="shop-mobile-filters__footer">
                <button type="button" @click="filtersOpen = false">{{ __('Show :count products', ['count' => $products->total()]) }}</button>
            </footer>
        </section>
    </div>
</div>
