<?php
    $activeVariants = $product->getActiveVariantsWithStock();
    $firstVariantId = $activeVariants->first()?->id ?? 0;
    $productUrl = route('product.show', $product->slug);
?>
<article <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = ''.e($cardKey ?? 'product-card-'.$product->id).''; ?>wire:key="<?php echo e($cardKey ?? 'product-card-'.$product->id); ?>" class="store-product-card group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg hover:border-gray-200 transition-all duration-300">
    <div class="aspect-[4/5] relative bg-gray-50 overflow-hidden">
        <a href="<?php echo e($productUrl); ?>" class="block w-full h-full" aria-label="<?php echo e($product->getDisplayNameAttribute()); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->getFirstImageUrl('card')): ?>
                <img src="<?php echo e($product->getFirstImageUrl('card')); ?>"
                     alt="<?php echo e($product->getDisplayNameAttribute()); ?>"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                     loading="lazy">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-300" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                    </svg>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->is_new): ?>
            <span class="absolute top-2 left-2 bg-primary text-white text-xs font-medium px-2 py-1 rounded"><?php echo e(__('New')); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->compare_at_price && $product->price < $product->compare_at_price): ?>
            <span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-medium px-2 py-1 rounded">
                -<?php echo e(round(($product->compare_at_price - $product->price) / $product->compare_at_price * 100)); ?>%
            </span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="absolute bottom-2 left-2 right-2 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-200 flex gap-2 justify-center">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeVariants->count() === 1): ?>
                <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="variant_id" value="<?php echo e($firstVariantId); ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="store-product-card__action bg-white text-gray-900 px-4 py-2 rounded-lg text-sm font-medium shadow-lg hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" aria-label="<?php echo e(__('Add to cart')); ?>: <?php echo e($product->getDisplayNameAttribute()); ?>">
                        <?php echo e(__('Add to Cart')); ?>

                    </button>
                </form>
            <?php elseif($activeVariants->isNotEmpty()): ?>
                <a href="<?php echo e($productUrl); ?>" class="store-product-card__action bg-white text-gray-900 px-4 py-2 rounded-lg text-sm font-medium shadow-lg hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <?php echo e(__('Choose options')); ?>

                </a>
            <?php else: ?>
                <button type="button" disabled class="store-product-card__action bg-white/90 text-gray-500 px-4 py-2 rounded-lg text-sm font-medium shadow-lg cursor-not-allowed">
                    <?php echo e(__('Out of stock')); ?>

                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <a href="<?php echo e($productUrl); ?>"
               class="store-product-card__view bg-white text-gray-900 p-2 rounded-lg shadow-lg hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary inline-flex items-center justify-center"
               aria-label="<?php echo e(__('View product')); ?>: <?php echo e($product->getDisplayNameAttribute()); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5" stroke-width="1.8"/></svg>
            </a>
        </div>
    </div>

    <div class="p-4">
        <a href="<?php echo e($productUrl); ?>" class="block" aria-label="<?php echo e($product->getDisplayNameAttribute()); ?>">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1"><?php echo e($product->category?->getDisplayNameAttribute()); ?></p>
            <h3 class="font-medium text-gray-900 mb-2 line-clamp-1"><?php echo e($product->getDisplayNameAttribute()); ?></h3>

            <div class="store-product-card__price flex items-center gap-2">
                <span class="font-bold text-gray-900"><?php echo e(number_format($product->price / 100, 2)); ?> <?php echo e(config('store.currency', 'BDT')); ?></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->compare_at_price && $product->price < $product->compare_at_price): ?>
                    <span class="text-sm text-gray-500 line-through"><?php echo e(number_format($product->compare_at_price / 100, 2)); ?> <?php echo e(config('store.currency', 'BDT')); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeVariants->isEmpty()): ?>
                <p class="text-xs text-red-600 mt-2"><?php echo e(__('product.out_of_stock')); ?></p>
            <?php elseif($activeVariants->where('stock', '<=', 5)->isNotEmpty()): ?>
                <p class="text-xs text-amber-600 mt-2"><?php echo e(__('Low stock')); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
    </div>
</article>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/storefront/partials/product-card.blade.php ENDPATH**/ ?>