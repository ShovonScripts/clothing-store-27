<?php $__env->startSection('code', '429'); ?>
<?php $__env->startSection('badge', 'Too Many Requests'); ?>
<?php $__env->startSection('title', 'Please slow down for a moment'); ?>
<?php $__env->startSection('message', 'We received too many requests from your connection in a short time. Wait a few seconds and try again.'); ?>

<?php $__env->startSection('actions'); ?>
    <button type="button" onclick="window.location.reload()" class="btn btn-primary">Try Again</button>
    <a href="/" class="btn btn-outline">Back to Home</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/errors/429.blade.php ENDPATH**/ ?>