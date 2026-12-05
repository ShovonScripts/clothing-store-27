<?php $__env->startSection('code', '403'); ?>
<?php $__env->startSection('badge', 'Access Restricted'); ?>
<?php $__env->startSection('title', 'You do not have permission to view this page'); ?>
<?php $__env->startSection('message', 'If you believe you should have access, please sign in with an authorized account or return to the storefront.'); ?>

<?php $__env->startSection('actions'); ?>
    <a href="/" class="btn btn-primary">Back to Home</a>
    <a href="/shop" class="btn btn-outline">Browse Shop</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/errors/403.blade.php ENDPATH**/ ?>