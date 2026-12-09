

<?php $__env->startSection('title', $page->getDisplayNameAttribute() . ' - ' . settings('store_name', config('store.name'))); ?>

<?php $__env->startSection('content'); ?>
<div class="static-page">
    <div class="static-page__inner">
        <nav class="shop-breadcrumbs static-page__breadcrumbs" aria-label="<?php echo e(__('Breadcrumb')); ?>">
            <a href="<?php echo e(route('home')); ?>"><?php echo e(__('Home')); ?></a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?php echo e($page->getDisplayNameAttribute()); ?></span>
        </nav>

        <article class="static-page__article">
            <header class="static-page__header">
                <p class="static-page__eyebrow"><?php echo e(__('Helpful information')); ?></p>
                <h1><?php echo e($page->getDisplayNameAttribute()); ?></h1>
            </header>

            <div class="static-page__content">
                <?php echo $page->getDisplayContentAttribute(); ?>

            </div>
        </article>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('storefront.cart-drawer');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2706415440-0', $__key);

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
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/storefront/pages/show.blade.php ENDPATH**/ ?>