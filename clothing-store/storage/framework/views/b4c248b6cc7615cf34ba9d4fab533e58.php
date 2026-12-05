<?php
    $announcement = settings('announcement_text');
    $enabled = settings('announcement_enabled', true);
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($enabled && $announcement): ?>
<div class="bg-accent text-white py-2 px-4 text-center text-sm font-medium" role="status" aria-live="polite">
    <?php echo e($announcement); ?>

</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/components/storefront/announcement-bar.blade.php ENDPATH**/ ?>