<?php $__env->startSection('title', settings('store_name', config('store.name'))); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($primaryBanner || $supportBanners->isNotEmpty()): ?>
        <section class="home-banners <?php echo e($supportBanners->isNotEmpty() ? 'home-banners--with-support' : ''); ?>" aria-label="<?php echo e(__('Featured collections')); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($primaryBanner): ?>
                <?php echo $__env->make('storefront.partials.home-banner-card', ['banner' => $primaryBanner, 'variant' => 'primary'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($supportBanners->isNotEmpty()): ?>
                <div class="home-banners__support <?php echo e($supportBanners->count() === 1 ? 'home-banners__support--single' : ''); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $supportBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php echo $__env->make('storefront.partials.home-banner-card', ['banner' => $banner, 'variant' => 'support'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div class="home-content container mx-auto px-4 py-10 md:py-14">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isNotEmpty()): ?>
            <section class="home-section home-category-section" aria-label="<?php echo e(__('Shop by Category')); ?>">
                <div class="home-section__heading">
                    <div>
                        <p class="home-section__eyebrow"><?php echo e(__('Find your fit')); ?></p>
                        <h2><?php echo e(__('Shop by category')); ?></h2>
                    </div>
                    <a href="<?php echo e(route('categories')); ?>" class="home-section__link"><?php echo e(__('Explore all')); ?><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div>
                <div class="home-category-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a href="<?php echo e(route('shop', ['category' => $category->slug])); ?>" class="home-category-card group">
                            <div class="home-category-card__media">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->image_path): ?>
                                    <img src="<?php echo e(\Illuminate\Support\Str::startsWith($category->image_path, ['http://', 'https://', '/']) ? $category->image_path : '/storage/' . ltrim($category->image_path, '/')); ?>"
                                         alt=""
                                         class="home-category-card__image"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="home-category-card__placeholder" aria-hidden="true"></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="home-category-card__details">
                                <h3><?php echo e($category->getDisplayNameAttribute()); ?></h3>
                                <span><?php echo e($category->activeChildren->isNotEmpty() ? $category->activeChildren->count() . ' ' . ($category->activeChildren->count() === 1 ? __('subcategory') : __('subcategories')) : __('Explore the collection')); ?></span>
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featuredProducts->isNotEmpty()): ?>
            <section aria-label="<?php echo e(__('Featured Products')); ?>" class="home-section mt-16 md:mt-20">
                <div class="home-section__heading">
                    <div><p class="home-section__eyebrow"><?php echo e(__('Chosen for you')); ?></p><h2><?php echo e(__('Featured favourites')); ?></h2></div>
                    <a href="<?php echo e(route('shop')); ?>" class="home-section__link"><?php echo e(__('Shop all')); ?><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php echo $__env->make('storefront.partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($newProducts->isNotEmpty()): ?>
            <section aria-label="<?php echo e(__('New Arrivals')); ?>" class="home-section mt-16 md:mt-20">
                <div class="home-section__heading">
                    <div><p class="home-section__eyebrow"><?php echo e(__('Just landed')); ?></p><h2><?php echo e(__('New arrivals')); ?></h2></div>
                    <a href="<?php echo e(route('shop')); ?>?sort=newest" class="home-section__link"><?php echo e(__('Explore new in')); ?><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $newProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php echo $__env->make('storefront.partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php
            $paymentMethods = collect([
                settings('cod_enabled', true) ? __('Cash on delivery') : null,
                settings('bkash_enabled', true) ? 'bKash' : null,
            ])->filter()->implode(' / ');
        ?>
        <section class="home-benefits mt-16 md:mt-20" aria-label="<?php echo e(__('Shopping with confidence')); ?>">
            <div class="home-benefits__grid">
                <div class="home-benefits__item">
                    <span class="home-benefits__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M3 7h11v11H3zM14 11h4l3 3v4h-7z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="7.5" cy="18.5" r="1.5" fill="currentColor"/><circle cx="17.5" cy="18.5" r="1.5" fill="currentColor"/></svg></span>
                    <div><h3><?php echo e($freeDeliveryOver > 0 ? __('Free delivery over :amount', ['amount' => moneyShort((int) ceil($freeDeliveryOver / 100))]) : __('Delivery across Bangladesh')); ?></h3><p><?php echo e($freeDeliveryOver > 0 ? __('Delivery charges are shown before you place your order.') : __('Delivery charges are calculated at checkout.')); ?></p></div>
                </div>
                <div class="home-benefits__item">
                    <span class="home-benefits__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M3 10h18M7 15h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                    <div><h3><?php echo e(__('Flexible ways to pay')); ?></h3><p><?php echo e($paymentMethods ?: __('Available payment methods are shown at checkout.')); ?></p></div>
                </div>
                <div class="home-benefits__item">
                    <span class="home-benefits__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M3 12a9 9 0 1 0 2.64-6.36L3 8m0-5v5h5m4-1v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <div><h3><?php echo e(__('Know where your order is')); ?></h3><p><a href="<?php echo e(route('track.order')); ?>"><?php echo e(__('Track your order')); ?></a> <?php echo e(__('with your phone number and order number.')); ?></p></div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/storefront/home.blade.php ENDPATH**/ ?>