@extends('layouts.app')

@section('title', settings('store_name', config('store.name')))

@section('content')
<div class="min-h-screen bg-[#f8f8f7]">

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

    @php
        $paymentMethods = collect([
            settings('cod_enabled', true) ? __('Cash on delivery') : null,
            settings('bkash_enabled', true) ? 'bKash' : null,
        ])->filter()->implode(' / ');
        $trustEnabled = (bool) settings('home_trust_enabled', true);
        $trust1Title = settings('home_trust_1_title') ?: __('100% Colour Guarantee');
        $trust1Subtitle = settings('home_trust_1_subtitle') ?: __('Core denim collection');
        $trust2Title = settings('home_trust_2_title') ?: __('6-Month Guarantee');
        $trust2Subtitle = settings('home_trust_2_subtitle') ?: __('Subject to warranty terms');
        $spotlightEnabled = (bool) settings('home_spotlight_enabled', true);
        $spotlightEyebrow = settings('home_spotlight_eyebrow') ?: __('Limited-time offers');
        $spotlightTitle = settings('home_spotlight_title') ?: __('Multi-brand denim from ৳990 · Winter hoodies up to 52% off');
        $spotlightSubtitle = settings('home_spotlight_subtitle') ?: __('Browse American Eagle, Woodland, Nostrum, Kingfisher & Tommy Jeans in waist sizes 30–40, plus warm fleece tees, hoodies, and windbreakers.');
        $spotlightCtaLabel = settings('home_spotlight_cta_label') ?: __('Shop Denim');
        $spotlightCtaUrl = settings('home_spotlight_cta_url') ?: route('shop', ['category' => 'jeans']);
        $spotlightSecLabel = settings('home_spotlight_secondary_label') ?: __('Shop Hoodies');
        $spotlightSecUrl = settings('home_spotlight_secondary_url') ?: route('shop', ['category' => 'hoodies-sweatshirts']);
    @endphp

    @if($trustEnabled)
        <section class="border-y border-gray-200 bg-white" aria-label="{{ __('Store guarantees') }}">
            <div class="home-content container mx-auto px-4 py-4">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-xs sm:text-sm">
                    <div class="flex items-center gap-2.5 text-gray-800">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold leading-tight">{{ $trust1Title }}</p>
                            <p class="text-[11px] text-gray-500">{{ $trust1Subtitle }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 text-gray-800">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l7 4v6c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-4z"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold leading-tight">{{ $trust2Title }}</p>
                            <p class="text-[11px] text-gray-500">{{ $trust2Subtitle }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 text-gray-800">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold leading-tight">{{ $paymentMethods ? $paymentMethods.' '.__('Accepted') : __('Safe Checkout') }}</p>
                            <p class="text-[11px] text-gray-500">{{ __('Safe & easy checkout') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 text-gray-800">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-800" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linejoin="round" d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="1.5"/><circle cx="17" cy="18" r="1.5"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold leading-tight">{{ __('Nationwide Delivery') }}</p>
                            <p class="text-[11px] text-gray-500">{{ $freeDeliveryOver > 0 ? __('Free over :amount', ['amount' => moneyShort((int) ceil($freeDeliveryOver / 100))]) : __('Fast delivery across Bangladesh') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <div class="home-content container mx-auto px-4 py-10 md:py-14">
        @if($categories->isNotEmpty())
            <section class="home-section home-category-section !mt-0" aria-label="{{ __('Shop by Category') }}">
                <div class="home-section__heading">
                    <div>
                        <p class="home-section__eyebrow">{{ __('Find your fit') }}</p>
                        <h2>{{ __('Shop by category') }}</h2>
                    </div>
                    <a href="{{ route('categories') }}" class="home-section__link">{{ __('Explore all') }}<svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div>
                <div class="home-category-grid">
                    @php
                        $categoryTones = ['#1a1a2e', '#1f3a5f', '#2f4538', '#4a3b32', '#334155', '#3b2f4a'];
                    @endphp
                    @foreach($categories as $category)
                        @php
                            $catName = $category->getDisplayNameAttribute();
                            $catInitials = collect(explode(' ', trim($catName)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                ->implode('');
                            $tone = $categoryTones[$loop->index % count($categoryTones)];
                        @endphp
                        <a href="{{ route('shop', ['category' => $category->slug]) }}" class="home-category-card group">
                            <div class="home-category-card__media">
                                @if($category->image_path)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($category->image_path, ['http://', 'https://', '/']) ? $category->image_path : '/storage/' . ltrim($category->image_path, '/') }}"
                                         alt=""
                                         class="home-category-card__image"
                                         loading="lazy">
                                @else
                                    <div class="absolute inset-0 flex flex-col items-center justify-center p-4 text-center select-none" style="background-color: {{ $tone }};">
                                        <span class="text-2xl sm:text-3xl font-bold tracking-[0.14em] text-white/95">{{ $catInitials }}</span>
                                        <span class="mt-2 h-0.5 w-8 rounded-full bg-[#e8a838]"></span>
                                        @if($category->activeChildren->isNotEmpty())
                                            <span class="mt-2.5 text-[10px] font-medium uppercase tracking-[0.16em] text-white/70">
                                                {{ $category->activeChildren->count() }} {{ __('styles') }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="home-category-card__details">
                                <h3>{{ $catName }}</h3>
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

        @if($spotlightEnabled)
            <section class="home-section mt-16 md:mt-20" aria-label="{{ __('Promotional spotlight') }}">
                <div class="rounded-2xl bg-[#1a1a2e] text-white p-6 sm:p-10 md:p-12 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div class="max-w-2xl">
                        @if($spotlightEyebrow)
                            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#e8a838]">{{ $spotlightEyebrow }}</p>
                        @endif
                        <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight leading-tight">
                            {{ $spotlightTitle }}
                        </h2>
                        @if($spotlightSubtitle)
                            <p class="mt-3 text-sm sm:text-base text-gray-300 leading-relaxed">
                                {{ $spotlightSubtitle }}
                            </p>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-3 shrink-0">
                        @if($spotlightCtaLabel && $spotlightCtaUrl)
                            <a href="{{ $spotlightCtaUrl }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#e8a838] px-5 text-sm font-bold text-[#1a1a2e] hover:bg-[#d4952e] transition">
                                {{ $spotlightCtaLabel }}
                            </a>
                        @endif
                        @if($spotlightSecLabel && $spotlightSecUrl)
                            <a href="{{ $spotlightSecUrl }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-white/25 bg-white/5 px-5 text-sm font-semibold text-white hover:bg-white/10 transition">
                                {{ $spotlightSecLabel }}
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        @if (!empty($midBanner))
            @php($midImg = $midBanner->getImageUrl())
            <section class="home-section mt-16 md:mt-20" aria-label="{{ $midBanner->title }}">
                <div class="relative overflow-hidden rounded-2xl bg-[#1a1a2e] text-white">
                    @if ($midImg)
                        <img src="{{ $midImg }}" alt="{{ $midBanner->title }}" class="h-56 sm:h-72 w-full object-cover opacity-80" loading="lazy">
                    @endif
                    <div class="{{ $midImg ? 'absolute inset-0 bg-black/45 flex items-center' : 'p-8 sm:p-12' }}">
                        <div class="{{ $midImg ? 'px-6 sm:px-12' : '' }} max-w-2xl">
                            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $midBanner->title }}</h2>
                            @if ($midBanner->subtitle)
                                <p class="mt-2 text-sm sm:text-base text-gray-100">{{ $midBanner->subtitle }}</p>
                            @endif
                            @if ($midBanner->button_link)
                                <a href="{{ $midBanner->button_link }}" class="mt-4 inline-flex min-h-[44px] items-center rounded-lg bg-[#e8a838] px-5 text-sm font-bold text-[#1a1a2e] hover:bg-[#d4952e] transition">
                                    {{ $midBanner->button_text ?: __('Shop Now') }}
                                </a>
                            @endif
                        </div>
                    </div>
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

        @if (!empty($bottomBanner))
            @php($bottomImg = $bottomBanner->getImageUrl())
            <section class="home-section mt-16 md:mt-20" aria-label="{{ $bottomBanner->title }}">
                <div class="relative overflow-hidden rounded-2xl bg-[#1a1a2e] text-white">
                    @if ($bottomImg)
                        <img src="{{ $bottomImg }}" alt="{{ $bottomBanner->title }}" class="h-52 sm:h-64 w-full object-cover opacity-80" loading="lazy">
                    @endif
                    <div class="{{ $bottomImg ? 'absolute inset-0 bg-black/45 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-6 sm:px-12' : 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 p-8 sm:p-12' }}">
                        <div class="max-w-2xl">
                            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $bottomBanner->title }}</h2>
                            @if ($bottomBanner->subtitle)
                                <p class="mt-2 text-sm sm:text-base text-gray-200">{{ $bottomBanner->subtitle }}</p>
                            @endif
                        </div>
                        @if ($bottomBanner->button_link)
                            <a href="{{ $bottomBanner->button_link }}" class="shrink-0 inline-flex min-h-[46px] items-center justify-center rounded-xl bg-[#e8a838] px-6 text-sm font-bold text-[#1a1a2e] hover:bg-[#d4952e] transition">
                                {{ $bottomBanner->button_text ?: __('Shop Now') }}
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        @endif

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
                    <div><h3>{{ __('Know where your order is') }}</h3><p><a href="{{ route('track.order') }}">{{ __('Track your order') }}</a> {{ __('with your phone number and order number.') }}@if(settings('whatsapp_api_number')) · <a href="https://wa.me/{{ settings('whatsapp_api_number') }}" target="_blank" rel="noopener noreferrer">{{ __('WhatsApp Support') }}</a>@endif</p></div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
