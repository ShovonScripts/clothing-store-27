<div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ __('Products & Combos') }}</h1>
                    <p class="text-gray-600 mt-1">{{ __('Discover our exclusive offers and combo deals') }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('shop') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">
                        {{ __('Browse All Products') }}
                    </a>
                </div>
            </div>

            <!-- Mobile Filter Toggle -->
            <button wire:click="mobileMenuOpen = true" class="mobile-filter-toggle lg:hidden" aria-label="{{ __('Filters') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <span>{{ __('Filters') }}</span>
                <span class="px-2 py-0.5 text-xs font-medium bg-white/20 rounded-full">
                    {{ $filtersCount = ($categorySlug ? 1 : 0) + ($type ? 1 : 0) + ($featured ? 1 : 0) }}
                </span>
            </button>
        </div>

        <div class="flex gap-8">
            <!-- Filters Sidebar -->
            <aside x-data="{ open: @entangle($wire.mobileMenuOpen) }" class="filters-sidebar lg:w-64 flex-shrink-0" :class="{ 'open': open }" x-cloak>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-semibold text-gray-900">{{ __('Filters') }}</h2>
                    <button @click="open = false" class="lg:hidden p-1 text-gray-400 hover:text-gray-600" aria-label="{{ __('Close filters') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-6">
                    <!-- Search -->
                    <div class="filter-section">
                        <label class="filter-title">{{ __('Search') }}</label>
                        <input type="text" wire:model.live.debounce.500ms="q" placeholder="{{ __('Search products...') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>

                    <!-- Category Filter -->
                    <div class="filter-section">
                        <label class="filter-title">{{ __('Category') }}</label>
                        <select wire:model="categorySlug" class="sort-select">
                            <option value="">{{ __('All Categories') }}</option>
                            @foreach($filterCategories as $category)
                                <optgroup label="{{ $category->displayName() }}">
                                    @foreach($category->activeChildren as $child)
                                        <option value="{{ $child->slug }}">{{ $child->displayName() }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <!-- Type Filter -->
                    <div class="filter-section">
                        <label class="filter-title">{{ __('Type') }}</label>
                        <div class="space-y-2">
                            <label class="filter-option">
                                <input type="radio" wire:model="type" value="" class="sr-only">
                                <input type="radio" wire:model="type" value="" class="h-4 w-4 text-primary">
                                <label>{{ __('All') }}</label>
                            </label>
                            <label class="filter-option">
                                <input type="radio" wire:model="type" value="product" class="sr-only">
                                <input type="radio" wire:model="type" value="product" class="h-4 w-4 text-primary">
                                <label>{{ __('Products') }}</label>
                            </label>
                            <label class="filter-option">
                                <input type="radio" wire:model="type" value="combo" class="sr-only">
                                <input type="radio" wire:model="type" value="combo" class="h-4 w-4 text-primary">
                                <label>{{ __('Combos') }}</label>
                            </label>
                        </div>
                    </div>

                    <!-- Featured Filter -->
                    <div class="filter-section">
                        <label class="filter-option">
                            <input type="checkbox" wire:model="featured" class="h-4 w-4 text-primary rounded">
                            <label class="ml-2">{{ __('Featured Only') }}</label>
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="filter-section">
                        <label class="filter-title">{{ __('Sort By') }}</label>
                        <select wire:model="sort" class="sort-select">
                            <option value="newest">{{ __('Newest') }}</option>
                            <option value="oldest">{{ __('Oldest') }}</option>
                            <option value="price_asc">{{ __('Price: Low to High') }}</option>
                            <option value="price_desc">{{ __('Price: High to Low') }}</option>
                            <option value="popular">{{ __('Most Popular') }}</option>
                        </select>
                    </div>

                    <!-- Clear Filters -->
                    <button wire:click="clearFilters" class="clear-filters">
                        {{ __('Clear All Filters') }}
                    </button>
                </div>
            </div>

            <!-- Mobile Filters Overlay -->
            <div x-show="open" x-transition:enter="transition ease-in-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in-out duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="filters-overlay lg:hidden" x-cloak @click="open = false"></div>

        </aside>

        <!-- Main Content -->
        <div class="flex-1 min-w-0">
            <!-- Sort & View Options (Mobile) -->
            <div class="lg:hidden mb-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <label for="mobile-sort" class="sr-only">{{ __('Sort') }}</label>
                    <select wire:model="sort" class="sort-select w-auto">
                        <option value="newest">{{ __('Newest') }}</option>
                        <option value="oldest">{{ __('Oldest') }}</option>
                        <option value="price_asc">{{ __('Price: Low to High') }}</option>
                        <option value="price_desc">{{ __('Price: High to Low') }}</option>
                        <option value="popular">{{ __('Most Popular') }}</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <select wire:model="perPage" class="sort-select w-auto">
                        <option value="12">{{ __('12 per page') }}</option>
                        <option value="24">{{ __('24 per page') }}</option>
                        <option value="48">{{ __('48 per page') }}</option>
                    </select>
                </div>
            </div>

            <!-- Results Info -->
            <div class="mb-4 flex items-center justify-between">
                <p class="text-sm text-gray-600">
                    {{ $offers->count() }} {{ $offers->count() == 1 ? __('result') : __('results') }}
                    {{ $offers->total() > $offers->perPage() ? '(' . __('Showing :first to :last of :total', ['first' => $offers->firstItem(), 'last' => $offers->lastItem(), 'total' => $offers->total()]) : '' }}
                </p>
            </div>

            <!-- Offers Grid -->
            @if($offers->isNotEmpty())
                <div class="offers-grid" wire:init="mobileMenuOpen = false">
                    @foreach($offers as $offer)
                        <article class="offer-card group">
                            <div class="relative aspect-[4/5] overflow-hidden bg-gray-100">
                                @if($offer->getFirstImageUrl('card'))
                                    <img src="{{ $offer->getFirstImageUrl('card') }}" alt="{{ $offer->getDisplayNameAttribute() }}" class="offer-image transition-transform duration-500 group-hover:scale-105" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                        <svg class="w-16 h-16 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                        </svg>
                                    </div>
                                @endif

                                @if($offer->is_combo)
                                    <span class="offer-badge combo-badge">{{ __('Combo') }}</span>
                                @else
                                    <span class="offer-badge product-badge">{{ __('Product') }}</span>
                                @endif

                                @if($offer->is_featured)
                                    <span class="offer-badge featured-badge" style="top: auto; bottom: 0.75rem;">{{ __('Featured') }}</span>
                                @endif

                                @if($offer->promo_ends_at && $offer->promo_ends_at > now())
                                    <span class="offer-badge promo-badge" style="top: auto; bottom: 0.75rem; left: auto; right: 0.75rem;">
                                        {{ __('Promo') }}
                                    </span>
                                @endif
                            </div>

                            <div class="offer-content">
                                <a href="{{ $offer->is_combo ? route('offers.combo', $offer->combo->slug) : route('offers.show', $offer->slug) }}" class="block">
                                    <h3 class="offer-name">{{ $offer->getDisplayNameAttribute() }}</h3>
                                </a>

                                <div class="offer-price">
                                    <span class="offer-price-value">
                                        {{ number_format($offer->getEffectivePrice() / 100, 2) }} {{ config('store.currency', 'BDT') }}
                                    </span>
                                    @if($offer->regular_price && $offer->offer_price && $offer->regular_price > $offer->offer_price)
                                        <span class="regular-price">{{ number_format($offer->regular_price / 100, 2) }} {{ config('store.currency', 'BDT') }}</span>
                                        <span class="discount-badge">{{ $offer->getDiscountPercentage() }}% {{ __('OFF') }}</span>
                                    @endif
                                </div>

                                <div class="offer-actions">
                                    @if($offer->is_combo && $offer->combo)
                                        <a href="{{ route('offers.combo', $offer->combo->slug) }}" class="btn btn-primary w-full text-center">
                                            {{ __('View Combo') }}
                                        </a>
                                    @else
                                        <livewire:storefront.variant-picker :product="$offer" :key="'offer-variant-picker-' . $offer->id" />
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $offers->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.707l-3 3a1 1 0 01-.707.707L6 21"></path>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">{{ __('No offers found') }}</h3>
                    <p class="mt-2 text-gray-500">{{ __('Try adjusting your filters or search terms') }}</p>
                    <button wire:click="clearFilters" class="mt-6 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                        {{ __('Clear Filters') }}
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>