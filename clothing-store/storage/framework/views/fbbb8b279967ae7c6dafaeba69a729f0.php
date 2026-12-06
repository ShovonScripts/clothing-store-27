<div class="min-h-screen bg-gray-50">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('storefront.cart-drawer');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2564185493-0', $__key);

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
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900"><?php echo e(__('Track Your Order')); ?></h1>
                <p class="text-gray-500 mt-2"><?php echo e(__('Enter your order number and phone number to track your order')); ?></p>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-6 mb-6">
                <form wire:submit.prevent="track" class="space-y-4">
                    <div>
                        <label for="orderNumber" class="block text-sm font-medium text-gray-700 mb-1"><?php echo e(__('Order Number')); ?> <span class="text-red-500">*</span></label>
                        <input type="text" wire:model.defer="orderNumber" id="orderNumber" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="e.g., 2311220001" required>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['orderNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1"><?php echo e(__('Phone Number')); ?> <span class="text-red-500">*</span></label>
                        <input type="tel" wire:model.defer="phone" id="phone" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="01XXXXXXXXX" required>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($error): ?>
                        <div class="p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm" role="alert">
                            <?php echo e($error); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <button type="submit" wire:loading.attr="disabled" wire:target="track" class="w-full py-3 px-6 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="track"><?php echo e(__('Track Order')); ?></span>
                        <span wire:loading wire:target="track"><?php echo e(__('Tracking...')); ?></span>
                    </button>
                </form>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order): ?>
                <div class="bg-white rounded-xl border border-gray-100 p-6 mb-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900"><?php echo e(__('Order Details')); ?></h2>
                        <span class="px-3 py-1 rounded-full text-sm font-medium <?php echo e($this->getStatusBadgeClass($order->status)); ?>">
                            <?php echo e($order->status->label()); ?>

                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                        <div>
                            <p class="text-gray-500"><?php echo e(__('Order Number')); ?></p>
                            <p class="font-mono font-medium text-gray-900"><?php echo e($order->order_number); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500"><?php echo e(__('Order Date')); ?></p>
                            <p class="font-medium text-gray-900"><?php echo e($order->created_at->format('Y-m-d H:i')); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500"><?php echo e(__('Payment Method')); ?></p>
                            <p class="font-medium text-gray-900"><?php echo e($order->payment_method->label()); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500"><?php echo e(__('Payment Status')); ?></p>
                            <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo e($this->getPaymentStatusBadgeClass($order->payment_status)); ?>">
                                <?php echo e($order->payment_status->label()); ?>

                            </span>
                        </div>
                    </div>

                    <div class="border-t pt-4 mb-6">
                        <h3 class="font-medium text-gray-900 mb-3"><?php echo e(__('Shipping Address')); ?></h3>
                        <address class="text-sm text-gray-600 not-italic">
                            <p><?php echo e($order->shipping_name); ?></p>
                            <p><?php echo e($maskedPhone); ?></p>
                            <p><?php echo e($order->shipping_address); ?>, <?php echo e($order->shippingArea?->name); ?>, <?php echo e($order->shippingDistrict?->name); ?></p>
                        </address>
                    </div>

                    <div class="border-t pt-4 mb-6">
                        <h3 class="font-medium text-gray-900 mb-3"><?php echo e(__('Order Items')); ?></h3>
                        <div class="space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="flex gap-3 p-3 bg-gray-50 rounded-lg">
                                    <img src="<?php echo e($item->image ?? asset('images/placeholder.svg')); ?>" alt="<?php echo e($item->product_name); ?>" class="w-12 h-12 object-cover rounded-lg">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900"><?php echo e($item->product_name); ?></p>
                                        <p class="text-sm text-gray-500"><?php echo e($item->variant_size); ?> / <?php echo e($item->variant_color); ?> × <?php echo e($item->qty); ?></p>
                                    </div>
                                    <p class="font-medium text-gray-900">৳<?php echo e(number_format($item->line_total / 100, 2)); ?></p>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>

                    <div class="border-t pt-4 mb-6">
                        <h3 class="font-medium text-gray-900 mb-3"><?php echo e(__('Order Timeline')); ?></h3>
                        <div class="space-y-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0 w-2 h-2 bg-primary rounded-full mt-2"></div>
                                    <div class="flex-1 pl-4 border-l-2 border-gray-200">
                                        <p class="text-sm font-medium text-gray-900"><?php echo e($entry['status']); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo e($entry['date']); ?></p>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($entry['note']): ?>
                                            <p class="text-xs text-gray-400 mt-1"><?php echo e($entry['note']); ?></p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h3 class="font-medium text-gray-900 mb-3"><?php echo e(__('Order Summary')); ?></h3>
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-500"><?php echo e(__('Subtotal')); ?></dt>
                                <dd class="font-medium text-gray-900">৳<?php echo e(number_format($order->subtotal / 100, 2)); ?></dd>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->discount > 0): ?>
                                <div class="flex justify-between text-green-600">
                                    <dt><?php echo e(__('Discount')); ?></dt>
                                    <dd class="font-medium">-৳<?php echo e(number_format($order->discount / 100, 2)); ?></dd>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="flex justify-between">
                                <dt class="text-gray-500"><?php echo e(__('Delivery')); ?></dt>
                                <dd class="font-medium text-gray-900">৳<?php echo e(number_format($order->delivery_charge / 100, 2)); ?></dd>
                            </div>
                            <div class="border-t pt-2 flex justify-between">
                                <dt class="font-semibold text-gray-900"><?php echo e(__('Total')); ?></dt>
                                <dd class="font-bold text-lg text-gray-900">৳<?php echo e(number_format($order->total / 100, 2)); ?></dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($invoiceDownloadUrl): ?>
                        <a href="<?php echo e($invoiceDownloadUrl); ?>" target="_blank" class="inline-flex items-center justify-center px-6 py-2 bg-white border border-gray-300 text-gray-800 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                            <?php echo e(__('Download PDF Invoice')); ?>

                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <a href="<?php echo e(route('shop')); ?>" class="inline-flex items-center justify-center px-6 py-2 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        <?php echo e(__('Continue Shopping')); ?>

                    </a>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </main>
</div>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/livewire/storefront/track-order.blade.php ENDPATH**/ ?>