@extends('layouts.app')

@section('title', ($query !== '' ? __('Search').': '.$query : __('Search')).' - '.settings('store_name', config('store.name')))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <div
            class="max-w-3xl mx-auto mb-8"
            x-data="{
                q: @js($query),
                suggestions: [],
                open: false,
                loading: false,
                timer: null,
                fetchSuggestions() {
                    clearTimeout(this.timer);
                    const term = this.q.trim();
                    if (term.length < 2) {
                        this.suggestions = [];
                        this.open = false;
                        return;
                    }
                    this.loading = true;
                    this.timer = setTimeout(async () => {
                        try {
                            const res = await fetch('{{ route('search.suggestions') }}?q=' + encodeURIComponent(term));
                            if (res.ok) {
                                this.suggestions = await res.json();
                                this.open = this.suggestions.length > 0;
                            }
                        } catch (e) {
                            this.suggestions = [];
                        } finally {
                            this.loading = false;
                        }
                    }, 200);
                }
            }"
            @click.outside="open = false"
            @keydown.escape.window="open = false"
        >
            <form action="{{ route('search') }}" method="GET" class="relative">
                @if($categorySlug !== '')
                    <input type="hidden" name="category" value="{{ $categorySlug }}">
                @endif
                @if($sort !== 'newest')
                    <input type="hidden" name="sort" value="{{ $sort }}">
                @endif

                <input
                    type="search"
                    name="q"
                    x-model="q"
                    @input="fetchSuggestions()"
                    @focus="if (suggestions.length) open = true"
                    placeholder="{{ __('Search by product name, category, or SKU...') }}"
                    class="w-full bg-white border border-gray-300 rounded-xl px-5 py-3.5 text-base sm:text-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent pr-14 shadow-sm"
                    aria-label="{{ __('Search products') }}"
                    autocomplete="off"
                    autofocus
                >
                <button type="submit" aria-label="{{ __('Search') }}" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 text-gray-500 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>

                <!-- Live Autocomplete Suggestions -->
                <div
                    x-cloak
                    x-show="open"
                    class="absolute z-30 left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl overflow-hidden divide-y divide-gray-100"
                >
                    <template x-for="item in suggestions" :key="item.id">
                        <a :href="item.url" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
                            <img :src="item.image || '{{ asset('images/placeholder.svg') }}'" :alt="item.name" class="w-11 h-11 rounded-lg object-cover bg-gray-100 flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate" x-text="item.name"></p>
                                <p class="text-xs text-gray-500" x-show="item.sku" x-text="'SKU: ' + item.sku"></p>
                            </div>
                            <span class="text-sm font-semibold text-gray-900 flex-shrink-0" x-text="item.price_formatted"></span>
                        </a>
                    </template>
                </div>
            </form>
        </div>

        <!-- Filter & Sort Bar -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="text-sm text-gray-600">
                @if($query !== '')
                    <span>{{ $products->total() }} {{ __('results for') }} "<span class="font-semibold text-gray-900">{{ $query }}</span>"</span>
                @else
                    <span>{{ __('Showing :count products', ['count' => $products->total()]) }}</span>
                @endif

                @if($query !== '' || $categorySlug !== '' || $sort !== 'newest')
                    <a href="{{ route('search') }}" class="ml-3 text-primary hover:underline font-medium">{{ __('Reset') }}</a>
                @endif
            </div>

            <form action="{{ route('search') }}" method="GET" class="flex flex-wrap items-center gap-3">
                @if($query !== '')
                    <input type="hidden" name="q" value="{{ $query }}">
                @endif

                <select name="category" onchange="this.form.submit()" aria-label="{{ __('Category') }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                            {{ $category->getDisplayNameAttribute() }}
                        </option>
                    @endforeach
                </select>

                <select name="sort" onchange="this.form.submit()" aria-label="{{ __('Sort by') }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="newest" @selected($sort === 'newest')>{{ __('Newest') }}</option>
                    <option value="popular" @selected($sort === 'popular')>{{ __('Most Popular') }}</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>{{ __('Price: Low to High') }}</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>{{ __('Price: High to Low') }}</option>
                </select>
            </form>
        </div>

        <main>
            @if($products->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="product-grid">
                    @foreach($products as $product)
                        @include('storefront.partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <div class="mt-8 flex justify-center">
                    {{ $products->links('vendor.pagination.tailwind') }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-xl border border-gray-100">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h2 class="text-xl font-medium text-gray-900 mb-2">{{ __('No products found') }}</h2>
                    <p class="text-gray-600 mb-6">{{ __('Try different keywords or browse our categories.') }}</p>
                    <a href="{{ route('shop') }}" class="inline-flex items-center px-5 py-2.5 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-colors">{{ __('Browse all products') }}</a>
                </div>
            @endif
        </main>
    </div>

    @livewire('storefront.cart-drawer')
</div>
@endsection
