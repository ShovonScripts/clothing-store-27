<div class="min-h-screen bg-gray-50">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('storefront.cart-drawer');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-402479546-0', $__key);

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

    <main class="container mx-auto px-4 py-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900"><?php echo e(__('Shopping Cart')); ?> (<?php echo e($count); ?>)</h1>
            <p class="text-gray-500 mt-1"><?php echo e(__('Review your items before checkout')); ?></p>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->isEmpty()): ?>
            <div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a2 2 0 00-2-2H6a2 2 0 00-2 2v4m8 0a2 2 0 012 2v4m0 0H6m10 0l-2 2h-8a2 2 0 01-2-2V7a2 2 0 012-2h8a2 2 0 012 2v4m0 0l2 2" />
                </svg>
                <h2 class="mt-4 text-xl font-medium text-gray-900"><?php echo e(__('Your cart is empty')); ?></h2>
                <p class="mt-2 text-gray-500"><?php echo e(__('Looks like you haven\'t added any items yet.')); ?></p>
                <a href="<?php echo e(route('shop')); ?>" class="mt-6 inline-flex items-center px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <?php echo e(__('Continue Shopping')); ?>

                </a>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('global.product')); ?></th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Size / Color')); ?></th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Price')); ?></th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Quantity')); ?></th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Total')); ?></th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="<?php echo e($item['image'] ?? asset('images/placeholder.svg')); ?>" alt="<?php echo e($item['product_name']); ?>" class="w-16 h-16 object-cover rounded-lg">
                                            <div>
                                                <h3 class="text-sm font-medium text-gray-900"><?php echo e($item['product_name']); ?></h3>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="text-sm text-gray-500"><?php echo e($item['variant_size']); ?> / <?php echo e($item['variant_color']); ?></p>
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        <span class="text-sm font-medium text-gray-900">৳<?php echo e(number_format($item['price'] / 100, 2)); ?></span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <button wire:click="updateQty(<?php echo e($item['variant_id']); ?>, <?php echo e($item['qty'] - 1); ?>)" class="w-8 h-8 rounded border border-gray-300 flex items-center justify-center hover:bg-gray-50" aria-label="Decrease">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                                            </button>
                                            <span class="w-8 text-center text-sm font-medium"><?php echo e($item['qty']); ?></span>
                                            <button wire:click="updateQty(<?php echo e($item['variant_id']); ?>, <?php echo e($item['qty'] + 1); ?>)" class="w-8 h-8 rounded border border-gray-300 flex items-center justify-center hover:bg-gray-50" aria-label="Increase">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        <span class="text-sm font-medium text-gray-900">৳<?php echo e(number_format(($item['price'] * $item['qty']) / 100, 2)); ?></span>
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        <button wire:click="remove(<?php echo e($item['variant_id']); ?>)" class="text-gray-400 hover:text-red-500" aria-label="Remove">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t bg-gray-50">
                    <div class="flex justify-end gap-4">
                        <button wire:click="clear" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                            <?php echo e(__('Clear Cart')); ?>

                        </button>
                        <a href="<?php echo e(route('checkout')); ?>" class="px-6 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
                            <?php echo e(__('Proceed to Checkout')); ?>

                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-6 lg:ml-64 lg:w-1/3">
                <div class="bg-white rounded-xl border border-gray-100 p-6 sticky top-24">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4"><?php echo e(__('Order Summary')); ?></h2>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-500"><?php echo e(__('Subtotal')); ?></dt>
                            <dd class="font-medium text-gray-900">৳<?php echo e(number_format($subtotal / 100, 2)); ?></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500"><?php echo e(__('Estimated Delivery')); ?></dt>
                            <dd class="font-medium text-gray-900"><?php echo e(__('Calculated at checkout')); ?></dd>
                        </div>
                        <div class="border-t pt-3 flex justify-between">
                            <dt class="font-medium text-gray-900"><?php echo e(__('Total')); ?></dt>
                            <dd class="font-bold text-lg text-gray-900">৳<?php echo e(number_format($subtotal / 100, 2)); ?></dd>
                        </div>
                    </dl>
                    <p class="mt-4 text-xs text-gray-500 text-center"><?php echo e(__('Delivery charges will be calculated at checkout based on your location.')); ?></p>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </main>
</div>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/livewire/storefront/cart-page.blade.php ENDPATH**/ ?>