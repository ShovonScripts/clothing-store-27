<?php $__env->startSection('code', '404'); ?>
<?php $__env->startSection('badge', 'Page Not Found'); ?>
<?php $__env->startSection('title', 'We could not find that page'); ?>
<?php $__env->startSection('message', 'The page, product, or link you followed may have moved or is no longer available. Explore our current collection or special offers below.'); ?>

<?php $__env->startSection('actions'); ?>
    <a href="/" class="btn btn-primary">Back to Home</a>
    <a href="/shop" class="btn btn-outline">Browse Shop</a>
    <a href="/offers" class="btn btn-accent">Products &amp; Combos</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('links'); ?>
    <a href="/categories">Categories</a>
    <a href="/track">Track Order</a>
    <a href="/cart">View Cart</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/errors/404.blade.php ENDPATH**/ ?>