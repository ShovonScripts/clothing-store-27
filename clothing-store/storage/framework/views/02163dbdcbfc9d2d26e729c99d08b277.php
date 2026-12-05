<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <?php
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
    ?>

    <title><?php echo e($title); ?></title>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($description): ?>
        <meta name="description" content="<?php echo e($description); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['keywords'])): ?>
        <meta name="keywords" content="<?php echo e($seo['keywords']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['author'])): ?>
        <meta name="author" content="<?php echo e($seo['author']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Canonical URL -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canonicalUrl): ?>
        <link rel="canonical" href="<?php echo e($canonicalUrl); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Robots Meta -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($robots): ?>
        <meta name="robots" content="<?php echo e($robots); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Favicon -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['favicon_url'])): ?>
        <link rel="icon" type="image/png" href="<?php echo e($seo['favicon_url']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo e($seo['og_title']); ?>">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['og_description'])): ?>
        <meta property="og:description" content="<?php echo e($seo['og_description']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['og_image'])): ?>
        <meta property="og:image" content="<?php echo e($seo['og_image']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <meta property="og:url" content="<?php echo e($seo['og_url']); ?>">
    <meta property="og:type" content="<?php echo e($seo['og_type']); ?>">
    <meta property="og:site_name" content="<?php echo e($seo['og_site_name']); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="<?php echo e($seo['twitter_card']); ?>">
    <meta name="twitter:title" content="<?php echo e($seo['twitter_title']); ?>">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['twitter_description'])): ?>
        <meta name="twitter:description" content="<?php echo e($seo['twitter_description']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['twitter_image'])): ?>
        <meta name="twitter:image" content="<?php echo e($seo['twitter_image']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($seo['twitter_site'])): ?>
        <meta name="twitter:site" content="<?php echo e($seo['twitter_site']); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($needsLivewire): ?>
        <?php echo app('Illuminate\Foundation\Vite')('resources/js/app.js'); ?>
        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php else: ?>
        <?php echo app('Illuminate\Foundation\Vite')('resources/js/alpine.js'); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php echo $__env->yieldPushContent('styles'); ?>

    <?php echo $__env->yieldPushContent('json_ld'); ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metaPixel->isEnabled()): ?>
        <?php echo $metaPixel->getBaseScript(); ?>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</head>
<body class="min-h-screen flex flex-col bg-white">
    <script>
        window.__alpineInitCount = 0;
        document.addEventListener('alpine:init', () => { window.__alpineInitCount++; });
    </script>
    <?php echo $__env->make('components.storefront.announcement-bar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('components.storefront.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="flex-grow">
        <?php echo $__env->yieldContent('content'); ?>
        <?php echo $slot ?? ''; ?>

    </main>

    <?php echo $__env->make('components.storefront.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('components.storefront.whatsapp-float', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>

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
                    cartLink.setAttribute('aria-label', count > 0 ? '<?php echo e(__('global.cart')); ?> (' + count + ')' : '<?php echo e(__('global.cart')); ?>');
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

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($needsLivewire): ?>
        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/layouts/app.blade.php ENDPATH**/ ?>