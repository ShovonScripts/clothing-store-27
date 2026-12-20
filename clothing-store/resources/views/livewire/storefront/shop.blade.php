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
                @php
                    $shopTopBanner = \App\Models\Banner::activeForPlacement('shop_top');
                    $shopTopImg = $shopTopBanner?->getImageUrl();
                @endphp
                @if ($shopTopBanner)
                    <div class="mb-5 relative overflow-hidden rounded-2xl bg-[#1a1a2e] text-white">
                        @if ($shopTopImg)
                            <img src="{{ $shopTopImg }}" alt="{{ $shopTopBanner->title }}" class="h-36 sm:h-44 w-full object-cover opacity-80" loading="lazy">
                        @endif
                        <div class="{{ $shopTopImg ? 'absolute inset-0 bg-black/45 flex items-center justify-between gap-4 px-5 sm:px-8' : 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-5 sm:p-6' }}">
                            <div>
                                <h2 class="text-lg sm:text-xl font-bold">{{ $shopTopBanner->title }}</h2>
                                @if ($shopTopBanner->subtitle)
                                    <p class="mt-0.5 text-xs sm:text-sm text-gray-100">{{ $shopTopBanner->subtitle }}</p>
                                @endif
                            </div>
                            @if ($shopTopBanner->button_link)
                                <a href="{{ $shopTopBanner->button_link }}" class="shrink-0 inline-flex min-h-[40px] items-center rounded-lg bg-[#e8a838] px-4 text-xs sm:text-sm font-bold text-[#1a1a2e] hover:bg-[#d4952e] transition">
                                    {{ $shopTopBanner->button_text ?: __('Explore') }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
                @php
                    $selectedColorIds = array_map('intval', $colors);
                    $cardsToRender = [];
                    foreach ($products as $product) {
                        if ($viewMode === 'color') {
                            $productColorIds = $product->getActiveVariantsWithStock()
                                ->when(! empty($selectedColorIds), fn ($c) => $c->whereIn('color_id', $selectedColorIds))
                                ->when(! empty($sizes), fn ($c) => $c->whereIn('size', $sizes))
                                ->pluck('color_id')
                                ->filter()
                                ->unique()
                                ->values();

                            if ($productColorIds->isNotEmpty()) {
                                foreach ($productColorIds as $colorId) {
                                    $cardsToRender[] = [
                                        'product' => $product,
                                        'cardColorId' => (int) $colorId,
                                        'cardKey' => 'shop-product-'.$product->id.'-c-'.$colorId,
                                    ];
                                }
                                continue;
                            }
                        }

                        $cardsToRender[] = [
                            'product' => $product,
                            'cardColorId' => null,
                            'cardKey' => 'shop-product-'.$product->id,
                        ];
                    }

                    $featuredQuickCategories = $this->filterCategories
                        ->flatMap(fn ($cat) => $cat->activeChildren)
                        ->take(8);
                @endphp

                <header class="shop-results__header">
                    <div class="shop-results__title">
                        <p class="shop-results__eyebrow">{{ settings('store_name', config('store.name')) }} {{ __('Collection') }}</p>
                        <h1>{{ $this->activeCategory?->displayName() ?? __('Shop all products') }}</h1>
                        <p class="shop-results__count">
                            {{ number_format($products->total()) }} {{ $products->total() === 1 ? 'product' : __('products') }}
                            @if($viewMode === 'color' && count($cardsToRender) > $products->count())
                                <span class="text-gray-400 mx-1">·</span>
                                {{ number_format(count($cardsToRender)) }} {{ __('color styles shown') }}
                            @endif
                        </p>
                    </div>

                    <div class="shop-toolbar">
                        <button type="button" class="shop-toolbar__filter" aria-controls="shop-mobile-filters" :aria-expanded="filtersOpen" @click="filtersOpen = true">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M7 12h10m-7 5h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            {{ __('Filters') }}
                            @if($this->hasActiveFilters())<span class="shop-toolbar__filter-count">{{ count($sizes) + count($colors) + (int) ($priceMin > 0) + (int) ($priceMax > 0) + (int) ($categorySlug !== '') }}</span>@endif
                        </button>

                        <div class="hidden sm:inline-flex items-center rounded-lg border border-gray-200 bg-white p-0.5" role="group" aria-label="{{ __('Display mode') }}">
                            <button
                                type="button"
                                wire:click="setViewMode('color')"
                                class="px-2.5 py-1.5 rounded-md text-xs font-semibold transition {{ $viewMode === 'color' ? 'bg-primary text-white' : 'text-gray-600 hover:text-gray-900' }}"
                                aria-pressed="{{ $viewMode === 'color' ? 'true' : 'false' }}"
                            >
                                {{ __('By Color') }}
                            </button>
                            <button
                                type="button"
                                wire:click="setViewMode('grouped')"
                                class="px-2.5 py-1.5 rounded-md text-xs font-semibold transition {{ $viewMode === 'grouped' ? 'bg-primary text-white' : 'text-gray-600 hover:text-gray-900' }}"
                                aria-pressed="{{ $viewMode === 'grouped' ? 'true' : 'false' }}"
                            >
                                {{ __('Grouped') }}
                            </button>
                        </div>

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

                @if($featuredQuickCategories->isNotEmpty())
                    <div class="mb-4 flex items-center gap-2 overflow-x-auto pb-1" aria-label="{{ __('Quick categories') }}">
                        <button
                            type="button"
                            wire:click="$set('categorySlug', '')"
                            class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold border transition cursor-pointer {{ $categorySlug === '' ? 'bg-primary text-white border-primary' : 'bg-white text-gray-700 border-gray-200 hover:border-gray-400' }}"
                        >
                            {{ __('All') }}
                        </button>
                        @foreach($featuredQuickCategories as $quickCat)
                            <button
                                type="button"
                                wire:click="$set('categorySlug', '{{ $quickCat->slug }}')"
                                class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold border transition cursor-pointer {{ $categorySlug === $quickCat->slug ? 'bg-primary text-white border-primary' : 'bg-white text-gray-700 border-gray-200 hover:border-gray-400' }}"
                            >
                                {{ $quickCat->displayName() }}
                            </button>
                        @endforeach
                    </div>
                @endif

                @if($this->hasActiveFilters())
                    <div class="mb-4 flex flex-wrap items-center gap-2">
                        @if($this->activeCategory)
                            <button type="button" wire:click="$set('categorySlug', '')" class="inline-flex items-center gap-1.5 rounded-full border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-800 hover:border-gray-900">
                                <span>{{ $this->activeCategory->displayName() }}</span>
                                <span aria-hidden="true">×</span>
                            </button>
                        @endif
                        @foreach($selectedColorIds as $cId)
                            @php($chipColor = $this->filterColors->firstWhere('id', $cId))
                            @if($chipColor)
                                <button type="button" wire:click="removeColor({{ $cId }})" class="inline-flex items-center gap-1.5 rounded-full border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-800 hover:border-gray-900">
                                    <span class="h-2.5 w-2.5 rounded-full border border-black/15" style="background-color: {{ $chipColor->hex }}"></span>
                                    <span>{{ $chipColor->display_name }}</span>
                                    <span aria-hidden="true">×</span>
                                </button>
                            @endif
                        @endforeach
                        @foreach($sizes as $sizeChip)
                            <button type="button" wire:click="removeSize('{{ $sizeChip }}')" class="inline-flex items-center gap-1.5 rounded-full border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-800 hover:border-gray-900">
                                <span>{{ __('Size') }}: {{ $sizeChip }}</span>
                                <span aria-hidden="true">×</span>
                            </button>
                        @endforeach
                        @if($priceMin > 0 || $priceMax > 0)
                            <button type="button" wire:click="clearPriceFilter" class="inline-flex items-center gap-1.5 rounded-full border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-800 hover:border-gray-900">
                                <span>৳{{ number_format($priceMin) }} – {{ $priceMax > 0 ? '৳'.number_format($priceMax) : __('Any') }}</span>
                                <span aria-hidden="true">×</span>
                            </button>
                        @endif
                        <button type="button" wire:click="clearFilters" class="text-xs font-semibold text-amber-700 underline underline-offset-2 hover:text-amber-900 ml-1">
                            {{ __('Clear all') }}
                        </button>
                    </div>
                @endif

                <div class="shop-loading" wire:loading role="status" aria-live="polite">{{ __('Updating products...') }}</div>

                @if(count($cardsToRender) > 0)
                    <div class="shop-product-grid" id="product-grid" wire:loading.class="is-updating">
                        @foreach($cardsToRender as $entry)
                            @include('storefront.partials.product-card', [
                                'product' => $entry['product'],
                                'cardColorId' => $entry['cardColorId'],
                                'cardKey' => $entry['cardKey'],
                            ])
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
