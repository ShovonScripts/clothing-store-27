<?php $__env->startSection('title', __('All Categories') . ' - ' . settings('store_name', config('store.name'))); ?>

<?php $__env->startSection('content'); ?>
<div class="category-index">
    <div class="category-index__inner">
        <nav class="shop-breadcrumbs" aria-label="<?php echo e(__('Breadcrumb')); ?>">
            <a href="<?php echo e(route('home')); ?>"><?php echo e(__('Home')); ?></a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?php echo e(__('Categories')); ?></span>
        </nav>

        <header class="category-index__header">
            <p class="category-index__eyebrow"><?php echo e(__('Find your fit')); ?></p>
            <h1><?php echo e(__('Shop by category')); ?></h1>
            <p><?php echo e(__('Explore the collections and find something made for you.')); ?></p>
        </header>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isNotEmpty()): ?>
            <div class="category-index__grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <article class="category-index__card">
                        <a class="category-index__image-link" href="<?php echo e(route('shop', ['category' => $category->slug])); ?>" aria-label="<?php echo e(__('Shop')); ?> <?php echo e($category->displayName()); ?>">
                            <div class="category-index__image">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->image_path): ?>
                                    <img src="<?php echo e(\Illuminate\Support\Str::startsWith($category->image_path, ['http://', 'https://', '/']) ? $category->image_path : '/storage/' . ltrim($category->image_path, '/')); ?>" alt="<?php echo e($category->displayName()); ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="category-index__placeholder" aria-hidden="true"></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="category-index__image-cta"><?php echo e(__('Explore collection')); ?> <span aria-hidden="true">→</span></span>
                            </div>
                        </a>
                        <div class="category-index__content">
                            <div class="category-index__title-row">
                                <h2><?php echo e($category->displayName()); ?></h2>
                                <a href="<?php echo e(route('shop', ['category' => $category->slug])); ?>" aria-label="<?php echo e(__('View all')); ?> <?php echo e($category->displayName()); ?>" class="category-index__arrow">→</a>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->activeChildren->isNotEmpty()): ?>
                                <p class="category-index__subheading"><?php echo e(__('Explore')); ?></p>
                                <div class="category-index__children">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category->activeChildren; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <a href="<?php echo e(route('shop', ['category' => $child->slug])); ?>"><?php echo e($child->displayName()); ?></a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            <?php else: ?>
                                <p class="category-index__subheading"><?php echo e(__('Discover the collection')); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="category-index__empty">
                <div class="category-index__empty-icon" aria-hidden="true">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                </div>
                <h2><?php echo e(__('No categories available')); ?></h2>
                <p><?php echo e(__('Check back soon for new collections.')); ?></p>
                <a href="<?php echo e(route('shop')); ?>"><?php echo e(__('Browse all products')); ?> <span aria-hidden="true">→</span></a>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('storefront.cart-drawer');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3949958973-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/storefront/category/categories.blade.php ENDPATH**/ ?>