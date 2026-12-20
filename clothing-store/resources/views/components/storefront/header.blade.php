<header class="store-header sticky top-0 z-40 bg-white" x-data="{ mobileMenuOpen: false, openDropdown: null, openMobileCategory: null }" @keydown.escape.window="mobileMenuOpen = false; openDropdown = null; openMobileCategory = null">
    @php
        $cartCount = (int) app(\App\Services\CartService::class)->count();
        $storeName = settings('store_name', config('store.name'));
        $storeLogo = settings('store_logo');
        $customHeaderMenu = app(\App\Services\SettingsService::class)->headerMenu();
        $rootCategories = collect();
        try {
            $rootCategories = \App\Models\Category::active()->root()->with('activeChildren')->orderBy('sort_order')->get();
        } catch (\Exception $e) {
            $rootCategories = collect();
        }
    @endphp

    <div class="store-header__top">
        <div class="store-header__inner">
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="store-header__menu-toggle lg:hidden" aria-controls="mobile-navigation" :aria-expanded="mobileMenuOpen" :aria-label="mobileMenuOpen ? '{{ __('Close menu') }}' : '{{ __('Open menu') }}'">
                <svg x-show="!mobileMenuOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>

            <a href="{{ route('home') }}" class="store-header__brand" aria-label="{{ $storeName }} - {{ __('Home') }}">
                @if($storeLogo)
                    <img src="{{ \Illuminate\Support\Str::startsWith($storeLogo, ['http://', 'https://', '/']) ? $storeLogo : '/storage/'.ltrim($storeLogo, '/') }}" alt="{{ $storeName }}" class="store-header__logo">
                @else
                    <span class="store-header__mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 2 7l10 5 10-5-10-5ZM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></span>
                @endif
                <span class="store-header__name">{{ $storeName }}</span>
            </a>

            @php($offersEnabled = (bool) settings('offers_landing_enabled', false))
            <nav class="store-header__primary hidden lg:flex" aria-label="{{ __('Main navigation') }}">
                @if(!empty($customHeaderMenu))
                    @foreach($customHeaderMenu as $menuItem)
                        @php($isOffersLink = str_contains(parse_url($menuItem['url'], PHP_URL_PATH) ?? '', '/offers'))
                        @continue($isOffersLink && ! $offersEnabled)
                        @php($isActiveLink = request()->fullUrlIs($menuItem['url']) || request()->is(ltrim($menuItem['url'], '/')))
                        <a href="{{ $menuItem['url'] }}" @if($menuItem['open_in_new_tab']) target="_blank" rel="noopener noreferrer" @endif @if($isActiveLink) aria-current="page" @endif>{{ $menuItem['label'] }}</a>
                    @endforeach
                @else
                    <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>{{ __('Home') }}</a>
                    @if($offersEnabled)
                        <a href="{{ route('offers.index') }}" @if(request()->routeIs('offers.*')) aria-current="page" @endif class="store-header__offers-link">
                            <span>{{ __('Products & Combos') }}</span>
                            <span class="store-header__offers-badge">{{ __('HOT') }}</span>
                        </a>
                    @endif
                    <a href="{{ route('shop') }}" @if(request()->routeIs('shop')) aria-current="page" @endif>{{ __('Shop') }}</a>
                    <a href="{{ route('categories') }}" @if(request()->routeIs('categories')) aria-current="page" @endif>{{ __('Categories') }}</a>
                    <a href="{{ route('pages.show', 'size-guide') }}" @if(request()->is('page/size-guide')) aria-current="page" @endif>{{ __('Size Guide') }}</a>
                    <a href="{{ route('pages.show', 'delivery-info') }}" @if(request()->is('page/delivery-info')) aria-current="page" @endif>{{ __('Delivery') }}</a>
                @endif
            </nav>

            <div class="store-header__actions">
                <a href="{{ route('search') }}" class="store-header__search" aria-label="{{ __('Search products') }}" @if(request()->routeIs('search')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </a>
                <a href="{{ route('cart.page') }}" class="store-header__cart" aria-label="{{ __('global.cart') }}@if($cartCount) ({{ $cartCount }})@endif">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 4h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L21 8H6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="20" r="1" fill="currentColor"/><circle cx="18" cy="20" r="1" fill="currentColor"/></svg>
                    <span class="hidden xl:inline">{{ __('global.cart') }}</span>
                    <span id="cart-count" aria-live="polite" aria-atomic="true" class="store-header__cart-count {{ $cartCount > 0 ? '' : 'hidden' }}">{{ $cartCount }}</span>
                </a>
            </div>
        </div>
    </div>

    @if($rootCategories->isNotEmpty())
        <div class="store-header__categories hidden lg:block">
            <nav class="store-header__category-inner" aria-label="{{ __('Shop by category') }}">
                @foreach($rootCategories as $category)
                    @php($catName = $category->displayName())
                    @php($catName = is_string($catName) ? $catName : '')
                    @if($category->activeChildren->isNotEmpty())
                        <div class="store-header__category-item" @click.outside="openDropdown = openDropdown === '{{ $category->id }}' ? null : openDropdown" @keydown.escape.stop="openDropdown = null">
                            <button type="button" class="store-header__category-trigger" @click="openDropdown = openDropdown === '{{ $category->id }}' ? null : '{{ $category->id }}'" :aria-expanded="openDropdown === '{{ $category->id }}'" aria-haspopup="true" aria-controls="category-menu-{{ $category->id }}">
                                {{ $catName }}
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true" :class="openDropdown === '{{ $category->id }}' ? 'rotate-180' : ''"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <div id="category-menu-{{ $category->id }}" x-cloak x-show="openDropdown === '{{ $category->id }}'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1" class="store-header__dropdown" role="group" aria-label="{{ $catName }} {{ __('subcategories') }}" @click="if ($event.target.closest('a')) openDropdown = null">
                                <a class="store-header__dropdown-parent" href="{{ route('shop', ['category' => $category->slug]) }}">{{ __('Shop all') }} {{ $catName }} <svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                                @foreach($category->activeChildren as $child)
                                    @php($childName = $child->displayName())
                                    @php($childName = is_string($childName) ? $childName : '')
                                    <a href="{{ route('shop', ['category' => $child->slug]) }}">{{ $childName }}<svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a class="store-header__category-link" href="{{ route('shop', ['category' => $category->slug]) }}">{{ $catName }}</a>
                    @endif
                @endforeach
                <a href="{{ route('shop') }}" class="store-header__all-categories">{{ __('View all') }} <svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
            </nav>
        </div>
    @endif

    <div id="mobile-navigation" x-cloak x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="store-header__mobile lg:hidden">
        <nav aria-label="{{ __('Mobile navigation') }}">
            <form action="{{ route('search') }}" method="GET" class="mb-3 flex items-center gap-2">
                <input type="search" name="q" value="{{ request('q', '') }}" placeholder="{{ __('Search products...') }}" aria-label="{{ __('Search products') }}" class="flex-1 min-w-0 px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                <button type="submit" class="px-3.5 py-2 text-sm font-medium bg-primary text-white rounded-lg">{{ __('Search') }}</button>
            </form>
            <div class="store-header__mobile-main">
                @if(!empty($customHeaderMenu))
                    @foreach($customHeaderMenu as $menuItem)
                        @php($isOffersLink = str_contains(parse_url($menuItem['url'], PHP_URL_PATH) ?? '', '/offers'))
                        @continue($isOffersLink && ! $offersEnabled)
                        @php($isActiveLink = request()->fullUrlIs($menuItem['url']) || request()->is(ltrim($menuItem['url'], '/')))
                        <a href="{{ $menuItem['url'] }}" @if($menuItem['open_in_new_tab']) target="_blank" rel="noopener noreferrer" @endif @if($isActiveLink) aria-current="page" @endif>{{ $menuItem['label'] }}<svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    @endforeach
                @else
                    <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>{{ __('Home') }}<svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    @if($offersEnabled)
                        <a href="{{ route('offers.index') }}" @if(request()->routeIs('offers.*')) aria-current="page" @endif>{{ __('Products & Combos') }}<span class="store-header__offers-badge">{{ __('HOT') }}</span></a>
                    @endif
                    <a href="{{ route('shop') }}" @if(request()->routeIs('shop')) aria-current="page" @endif>{{ __('Shop') }}<svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <a href="{{ route('categories') }}" @if(request()->routeIs('categories')) aria-current="page" @endif>{{ __('Categories') }}<svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <a href="{{ route('pages.show', 'size-guide') }}" @if(request()->is('page/size-guide')) aria-current="page" @endif>{{ __('Size Guide') }}<svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <a href="{{ route('pages.show', 'delivery-info') }}" @if(request()->is('page/delivery-info')) aria-current="page" @endif>{{ __('Delivery') }}<svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                @endif
            </div>
            @if($rootCategories->isNotEmpty())
                <div class="store-header__mobile-categories">
                    <p>{{ __('Browse categories') }}</p>
                    @foreach($rootCategories as $category)
                        @php($catName = $category->displayName())
                        @php($catName = is_string($catName) ? $catName : '')
                        <div class="store-header__mobile-category">
                            @if($category->activeChildren->isNotEmpty())
                                <button type="button" @click="openMobileCategory = openMobileCategory === '{{ $category->id }}' ? null : '{{ $category->id }}'" :aria-expanded="openMobileCategory === '{{ $category->id }}'" aria-controls="mobile-category-{{ $category->id }}">
                                    {{ $catName }}<svg viewBox="0 0 20 20" fill="none" aria-hidden="true" class="transition-transform duration-200" :class="openMobileCategory === '{{ $category->id }}' ? 'rotate-180' : ''"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <div id="mobile-category-{{ $category->id }}" x-cloak x-show="openMobileCategory === '{{ $category->id }}'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="store-header__mobile-children">
                                    <a href="{{ route('shop', ['category' => $category->slug]) }}">{{ __('Shop all') }} {{ $catName }}</a>
                                    @foreach($category->activeChildren as $child)
                                        @php($childName = $child->displayName())
                                        @php($childName = is_string($childName) ? $childName : '')
                                        <a href="{{ route('shop', ['category' => $child->slug]) }}">{{ $childName }}</a>
                                    @endforeach
                                </div>
                            @else
                                <a href="{{ route('shop', ['category' => $category->slug]) }}">{{ $catName }}<svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
            <a href="{{ route('cart.page') }}" class="store-header__mobile-cart">{{ __('global.cart') }} <span class="store-header__mobile-cart-count {{ $cartCount > 0 ? '' : 'hidden' }}">{{ $cartCount }}</span></a>
        </nav>
    </div>
</header>
