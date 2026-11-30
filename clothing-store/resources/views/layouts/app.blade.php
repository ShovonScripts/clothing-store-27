<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // Centralised SEO metadata resolution for every public page.
        $seoService = app(\App\Services\SeoService::class);
        $routeName = request()->route()?->getName();

        if ($routeName === 'home') {
            $seo = $seoService->getMetadata('homepage');
        } elseif ($routeName === 'product.show') {
            $productSlug = request()->route('product');
            $product = $product ?? ($productSlug
                ? \App\Models\Product::query()->where('is_active', true)->where('slug', $productSlug)->with('media')->first()
                : null);
            $seo = $product ? $seoService->getProductMetadata($product) : $seoService->getMetadata('general');
        } elseif ($routeName === 'shop') {
            $categorySlug = request()->query('category');
            $category = $categorySlug
                ? \App\Models\Category::query()->where('is_active', true)->where('slug', $categorySlug)->first()
                : null;
            $seo = $category ? $seoService->getCategoryMetadata($category) : $seoService->getShopMetadata();
        } elseif ($routeName === 'categories') {
            $seo = $seoService->getCategoriesMetadata();
        } elseif ($routeName === 'pages.show') {
            $pageSlug = request()->route('page');
            $page = $page ?? ($pageSlug
                ? \App\Models\Page::query()->where('is_active', true)->where('slug', $pageSlug)->first()
                : null);
            $seo = $page ? $seoService->getPageMetadata($page) : $seoService->getMetadata('page');
        } elseif ($routeName === 'search') {
            $seo = $seoService->getSearchMetadata((string) request()->query('q', ''));
        } else {
            $seo = $seoService->getMetadata('general');
        }

        $title = $title ?? $seo['title'];
        $description = $description ?? $seo['description'];
        $canonicalUrl = $seo['canonical_url'];
        $robots = $seo['robots'];

        $livewireRoutes = ['shop', 'product.show', 'cart.page', 'checkout', 'order.success', 'track.order', 'categories', 'search', 'pages.show'];
        $needsLivewire = in_array($routeName, $livewireRoutes, true);
        $metaPixel = app(\App\Services\MetaPixelService::class);
    @endphp

    <title>{{ $title }}</title>
    @if($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @if(!empty($seo['keywords']))
        <meta name="keywords" content="{{ $seo['keywords'] }}">
    @endif
    @if(!empty($seo['author']))
        <meta name="author" content="{{ $seo['author'] }}">
    @endif

    <!-- Canonical URL -->
    @if($canonicalUrl)
        <link rel="canonical" href="{{ $canonicalUrl }}">
    @endif

    <!-- Robots Meta -->
    @if($robots)
        <meta name="robots" content="{{ $robots }}">
    @endif

    <!-- Favicon -->
    @if(!empty($seo['favicon_url']))
        <link rel="icon" type="image/png" href="{{ $seo['favicon_url'] }}">
    @endif

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $seo['og_title'] }}">
    @if(!empty($seo['og_description']))
        <meta property="og:description" content="{{ $seo['og_description'] }}">
    @endif
    @if(!empty($seo['og_image']))
        <meta property="og:image" content="{{ $seo['og_image'] }}">
    @endif
    <meta property="og:url" content="{{ $seo['og_url'] }}">
    <meta property="og:type" content="{{ $seo['og_type'] }}">
    <meta property="og:site_name" content="{{ $seo['og_site_name'] }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="{{ $seo['twitter_card'] }}">
    <meta name="twitter:title" content="{{ $seo['twitter_title'] }}">
    @if(!empty($seo['twitter_description']))
        <meta name="twitter:description" content="{{ $seo['twitter_description'] }}">
    @endif
    @if(!empty($seo['twitter_image']))
        <meta name="twitter:image" content="{{ $seo['twitter_image'] }}">
    @endif
    @if(!empty($seo['twitter_site']))
        <meta name="twitter:site" content="{{ $seo['twitter_site'] }}">
    @endif

    @vite('resources/css/app.css')

    @if($needsLivewire)
        @vite('resources/js/app.js')
        @livewireStyles
    @else
        @vite('resources/js/alpine.js')
    @endif

    @stack('styles')

    @stack('json_ld')

    @if($metaPixel->isEnabled())
        {!! $metaPixel->getBaseScript() !!}
    @endif
</head>
<body class="min-h-screen flex flex-col bg-white">
    <script>
        window.__alpineInitCount = 0;
        document.addEventListener('alpine:init', () => { window.__alpineInitCount++; });
    </script>
    @include('components.storefront.announcement-bar')
    @include('components.storefront.header')

    <main class="flex-grow">
        @yield('content')
        {!! $slot ?? '' !!}
    </main>

    @include('components.storefront.footer')
    @include('components.storefront.whatsapp-float')

    @stack('scripts')

    <script>
        document.addEventListener('cart-count-changed', function (event) {
            if (event.detail && typeof event.detail.count !== 'undefined') {
                var count = Number(event.detail.count);
                document.querySelectorAll('#cart-count, .store-header__mobile-cart-count').forEach(function (badge) {
                    badge.textContent = count;
                    badge.classList.toggle('hidden', count === 0);
                });
                var cartLink = document.querySelector('.store-header__cart');
                if (cartLink) {
                    cartLink.setAttribute('aria-label', count > 0 ? '{{ __('global.cart') }} (' + count + ')' : '{{ __('global.cart') }}');
                }
            }
        });

        // Meta Pixel event dispatcher
        window.MetaPixel = {
            fire: function(eventName, params, eventId) {
                if (typeof fbq !== 'undefined') {
                    fbq('track', eventName, params, {eventID: eventId});
                }
            }
        };

        // Listen for custom events from Livewire/Alpine
        document.addEventListener('meta-pixel:view-content', function(e) {
            window.MetaPixel.fire('ViewContent', e.detail.params, e.detail.eventId);
        });
        document.addEventListener('meta-pixel:add-to-cart', function(e) {
            window.MetaPixel.fire('AddToCart', e.detail.params, e.detail.eventId);
        });
        document.addEventListener('meta-pixel:initiate-checkout', function(e) {
            window.MetaPixel.fire('InitiateCheckout', e.detail.params, e.detail.eventId);
        });
        document.addEventListener('meta-pixel:add-payment-info', function(e) {
            window.MetaPixel.fire('AddPaymentInfo', e.detail.params, e.detail.eventId);
        });
        document.addEventListener('meta-pixel:lead', function(e) {
            window.MetaPixel.fire('Lead', e.detail.params, e.detail.eventId);
        });
    </script>

    @if($needsLivewire)
        @livewireScripts
    @endif
</body>
</html>
