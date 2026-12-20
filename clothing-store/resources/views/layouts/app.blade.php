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
        } elseif ($routeName === 'offers.index') {
            $landing = $landing ?? \App\Models\OfferLandingPage::current();
            $seo = ($landing && $landing->isPublishedAndReady())
                ? $seoService->getOfferLandingMetadata($landing)
                : $seoService->getMetadata('general');
        } else {
            $seo = $seoService->getMetadata('general');
        }

        $title = $title ?? $seo['title'];
        $description = $description ?? $seo['description'];
        $canonicalUrl = $seo['canonical_url'];
        $robots = $seo['robots'];

        $livewireRoutes = ['shop', 'product.show', 'cart.page', 'checkout', 'order.success', 'track.order', 'categories', 'search', 'pages.show', 'offers.index'];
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
        @php
            $faviconHref = $seo['favicon_url'];
            $faviconPath = parse_url($faviconHref, PHP_URL_PATH);
            $faviconHost = parse_url($faviconHref, PHP_URL_HOST);
            if ($faviconPath && $faviconHost && in_array($faviconHost, ['localhost', '127.0.0.1'], true) && str_starts_with($faviconPath, '/storage/')) {
                $faviconHref = $faviconPath;
            }
        @endphp
        <link rel="icon" type="image/png" href="{{ $faviconHref }}">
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

    @if(!in_array($routeName, ['cart.page', 'checkout', 'order.success', 'track.order'], true))
        @php
            $schemaStoreName = settings('store_name', config('store.name', 'R M Fashion House'));
            $schemaBaseUrl = rtrim((string) (settings('store_website') ?: settings('canonical_base_url') ?: config('app.url')), '/');
            $schemaSameAs = array_values(array_filter([
                settings('facebook_url'),
                settings('instagram_url'),
                settings('youtube_url'),
                settings('tiktok_url'),
                settings('twitter_url'),
            ]));
            $storeSchema = array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'ClothingStore',
                'name' => $schemaStoreName,
                'url' => $schemaBaseUrl,
                'description' => settings('seo_description') ?: settings('store_description'),
                'telephone' => settings('store_phone'),
                'email' => settings('store_email'),
                'priceRange' => '৳550 - ৳3690',
                'currenciesAccepted' => 'BDT',
                'paymentAccepted' => 'Cash on Delivery, bKash',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Opposite Pother Bazar Clinic, Dighalia Road, Pother Bazar',
                    'addressLocality' => 'Dighalia',
                    'addressRegion' => 'Khulna',
                    'postalCode' => '9220',
                    'addressCountry' => 'BD',
                ],
                'sameAs' => $schemaSameAs ?: null,
            ]);
            $websiteSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => $schemaStoreName,
                'url' => $schemaBaseUrl,
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => $schemaBaseUrl.'/search?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($storeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @if($routeName === 'home')
            <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif
    @endif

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

    @if(!in_array($routeName, ['cart.page', 'checkout', 'order.success', 'track.order'], true))
        @include('components.storefront.facebook-banner')
    @endif
    @include('components.storefront.footer')
    @include('components.storefront.whatsapp-float')
    @if(!in_array($routeName, ['cart.page', 'checkout', 'order.success', 'track.order'], true))
        @include('components.storefront.popup-banner')
    @endif

    @stack('scripts')

    <div id="store-toast" role="status" aria-live="polite" class="store-toast hidden">
        <div class="store-toast__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
        </div>
        <div class="store-toast__body">
            <p id="store-toast-message" class="store-toast__message"></p>
        </div>
        <a id="store-toast-action" href="{{ route('cart.page') }}" class="store-toast__action">{{ __('View Cart') }}</a>
    </div>

    <script>
        (function () {
            var toastTimer = null;
            function triggerCartPop() {
                document.querySelectorAll('.store-header__cart, #cart-count, .store-header__mobile-cart-count').forEach(function (el) {
                    el.classList.remove('is-cart-popping');
                    void el.offsetWidth;
                    el.classList.add('is-cart-popping');
                });
            }

            function showStoreToast(message, type) {
                var toast = document.getElementById('store-toast');
                var msgEl = document.getElementById('store-toast-message');
                var actionEl = document.getElementById('store-toast-action');
                if (!toast || !msgEl) return;

                msgEl.textContent = message || '{{ __('messages.added_to_cart') }}';
                toast.classList.toggle('store-toast--error', type === 'error');
                if (actionEl) {
                    actionEl.classList.toggle('hidden', type === 'error');
                }
                toast.classList.remove('hidden', 'is-visible');
                void toast.offsetWidth;
                toast.classList.add('is-visible');

                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () {
                    toast.classList.remove('is-visible');
                    setTimeout(function () { toast.classList.add('hidden'); }, 220);
                }, 2600);
            }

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
                    triggerCartPop();
                }
            });

            document.addEventListener('notify', function (event) {
                if (event.detail && event.detail.message) {
                    showStoreToast(event.detail.message, event.detail.type || 'success');
                }
            });
        })();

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
