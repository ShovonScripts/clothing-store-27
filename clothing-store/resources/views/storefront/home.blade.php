@extends('layouts.app')

@section('title', settings('store_name', config('store.name')))

@section('content')
<div class="min-h-screen bg-gray-50">

    @if($primaryBanner || $supportBanners->isNotEmpty())
        <section class="home-banners {{ $supportBanners->isNotEmpty() ? 'home-banners--with-support' : '' }}" aria-label="{{ __('Featured collections') }}">
            @if($primaryBanner)
                @include('storefront.partials.home-banner-card', ['banner' => $primaryBanner, 'variant' => 'primary'])
            @endif
            @if($supportBanners->isNotEmpty())
                <div class="home-banners__support {{ $supportBanners->count() === 1 ? 'home-banners__support--single' : '' }}">
                    @foreach($supportBanners as $banner)
                        @include('storefront.partials.home-banner-card', ['banner' => $banner, 'variant' => 'support'])
                    @endforeach
                </div>
            @endif
        </section>
    @endif
    <div class="home-content container mx-auto px-4 py-10 md:py-14">
        @if($categories->isNotEmpty())
            <section class="home-section home-category-section" aria-label="{{ __('Shop by Category') }}">
                <div class="home-section__heading">
                    <div>
                        <p class="home-section__eyebrow">{{ __('Find your fit') }}</p>
                        <h2>{{ __('Shop by category') }}</h2>
                    </div>
                    <a href="{{ route('categories') }}" class="home-section__link">{{ __('Explore all') }}<svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div>
                <div class="home-category-grid">
                    @foreach($categories as $category)
                        <a href="{{ route('shop', ['category' => $category->slug]) }}" class="home-category-card group">
                            <div class="home-category-card__media">
                                @if($category->image_path)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($category->image_path, ['http://', 'https://', '/']) ? $category->image_path : '/storage/' . ltrim($category->image_path, '/') }}"
                                         alt=""
                                         class="home-category-card__image"
                                         loading="lazy">
                                @else
                                    <div class="home-category-card__placeholder" aria-hidden="true"></div>
                                @endif
                            </div>
                            <div class="home-category-card__details">
                                <h3>{{ $category->getDisplayNameAttribute() }}</h3>
                                <span>{{ $category->activeChildren->isNotEmpty() ? $category->activeChildren->count() . ' ' . ($category->activeChildren->count() === 1 ? __('subcategory') : __('subcategories')) : __('Explore the collection') }}</span>
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if($featuredProducts->isNotEmpty())
            <section aria-label="{{ __('Featured Products') }}" class="home-section mt-16 md:mt-20">
                <div class="home-section__heading">
                    <div><p class="home-section__eyebrow">{{ __('Chosen for you') }}</p><h2>{{ __('Featured favourites') }}</h2></div>
                    <a href="{{ route('shop') }}" class="home-section__link">{{ __('Shop all') }}<svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                    @foreach($featuredProducts as $product)
                        @include('storefront.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </section>
        @endif

        @if($newProducts->isNotEmpty())
            <section aria-label="{{ __('New Arrivals') }}" class="home-section mt-16 md:mt-20">
                <div class="home-section__heading">
                    <div><p class="home-section__eyebrow">{{ __('Just landed') }}</p><h2>{{ __('New arrivals') }}</h2></div>
                    <a href="{{ route('shop') }}?sort=newest" class="home-section__link">{{ __('Explore new in') }}<svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                    @foreach($newProducts as $product)
                        @include('storefront.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </section>
        @endif

        @php
            $paymentMethods = collect([
                settings('cod_enabled', true) ? __('Cash on delivery') : null,
                settings('bkash_enabled', true) ? 'bKash' : null,
            ])->filter()->implode(' / ');
        @endphp
        <section class="home-benefits mt-16 md:mt-20" aria-label="{{ __('Shopping with confidence') }}">
            <div class="home-benefits__grid">
                <div class="home-benefits__item">
                    <span class="home-benefits__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M3 7h11v11H3zM14 11h4l3 3v4h-7z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="7.5" cy="18.5" r="1.5" fill="currentColor"/><circle cx="17.5" cy="18.5" r="1.5" fill="currentColor"/></svg></span>
                    <div><h3>{{ $freeDeliveryOver > 0 ? __('Free delivery over :amount', ['amount' => moneyShort((int) ceil($freeDeliveryOver / 100))]) : __('Delivery across Bangladesh') }}</h3><p>{{ $freeDeliveryOver > 0 ? __('Delivery charges are shown before you place your order.') : __('Delivery charges are calculated at checkout.') }}</p></div>
                </div>
                <div class="home-benefits__item">
                    <span class="home-benefits__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M3 10h18M7 15h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                    <div><h3>{{ __('Flexible ways to pay') }}</h3><p>{{ $paymentMethods ?: __('Available payment methods are shown at checkout.') }}</p></div>
                </div>
                <div class="home-benefits__item">
                    <span class="home-benefits__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M3 12a9 9 0 1 0 2.64-6.36L3 8m0-5v5h5m4-1v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <div><h3>{{ __('Know where your order is') }}</h3><p><a href="{{ route('track.order') }}">{{ __('Track your order') }}</a> {{ __('with your phone number and order number.') }}</p></div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
