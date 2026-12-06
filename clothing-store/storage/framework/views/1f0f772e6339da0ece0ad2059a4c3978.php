<div class="min-h-screen bg-gray-50">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('storefront.cart-drawer');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-843335333-0', $__key);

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

    <main class="container mx-auto px-4 py-12">
        <div class="max-w-2xl mx-auto">
            <!-- Success Animation -->
            <div class="text-center mb-8 animate-fade-slide-in">
                <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900"><?php echo e(__('Order Confirmed!')); ?></h1>
                <p class="text-gray-500 mt-2"><?php echo e(__('Thank you for your order. We\'ll process it shortly.')); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->getInvoiceRecipientEmail()): ?>
                    <p class="text-sm text-emerald-700 mt-2">
                        <?php echo e(__('A PDF invoice is being sent to :email.', ['email' => $order->getInvoiceRecipientEmail()])); ?>

                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Order Details -->
            <div class="bg-white rounded-xl border border-gray-100 p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-900"><?php echo e(__('Order Details')); ?></h2>
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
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
                        <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo e($order->payment_status === \App\Enums\PaymentStatus::Paid ? 'bg-green-100 text-green-800' : ($order->payment_status === \App\Enums\PaymentStatus::AwaitingVerification ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')); ?>">
                            <?php echo e($order->payment_status->label()); ?>

                        </span>
                    </div>
                </div>

                <div class="border-t pt-4 mb-6">
                    <h3 class="font-medium text-gray-900 mb-3"><?php echo e(__('Shipping Address')); ?></h3>
                    <address class="text-sm text-gray-600 not-italic">
                        <p><?php echo e($order->shipping_name); ?></p>
                        <p><?php echo e($order->shipping_phone); ?></p>
                        <p><?php echo e($order->shipping_address); ?>, <?php echo e($order->shippingArea?->name); ?>, <?php echo e($order->shippingDistrict?->name); ?></p>
                    </address>
                </div>

                <div class="border-t pt-4">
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

                <div class="border-t pt-4 mt-4">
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
                            <dt class="font-semibold text-gray-900"><?php echo e(__('Total Paid')); ?></dt>
                            <dd class="font-bold text-lg text-gray-900">৳<?php echo e(number_format($order->total / 100, 2)); ?></dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="bg-blue-50 rounded-xl border border-blue-100 p-6 mb-6">
                <h3 class="text-lg font-semibold text-blue-800 mb-2"><?php echo e(__('What happens next?')); ?></h3>
                <ol class="space-y-2 text-sm text-blue-700">
                    <li class="flex items-center gap-2"><span class="w-5 h-5 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs">1</span> <?php echo e(__('We\'ll review and confirm your order within 24 hours.')); ?></li>
                    <li class="flex items-center gap-2"><span class="w-5 h-5 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs">2</span> <?php echo e(__('You\'ll receive an SMS with tracking details once shipped.')); ?></li>
                    <li class="flex items-center gap-2"><span class="w-5 h-5 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs">3</span> <?php echo e(__('Delivery within 1-2 days (Dhaka) or 2-5 days (outside Dhaka).')); ?></li>
                </ol>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo e(route('orders.invoice.customer-pdf', $order)); ?>" target="_blank" class="flex-1 px-6 py-3 border border-gray-300 bg-white rounded-lg text-center font-medium text-gray-800 hover:bg-gray-50 transition-colors">
                    <?php echo e(__('Download PDF Invoice')); ?>

                </a>
                <a href="<?php echo e(route('track.order')); ?>" class="flex-1 px-6 py-3 border border-gray-300 rounded-lg text-center font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    <?php echo e(__('Track Order')); ?>

                </a>
                <a href="<?php echo e(route('shop')); ?>" class="flex-1 px-6 py-3 bg-primary text-white rounded-lg text-center font-medium hover:bg-primary/90 transition-colors">
                    <?php echo e(__('Continue Shopping')); ?>

                </a>
            </div>

            <p class="text-center text-sm text-gray-500 mt-6">
                <?php echo e(__('Need help? Contact us at')); ?> <a href="https://wa.me/<?php echo e(settings('whatsapp_api_number')); ?>" class="text-primary hover:underline" target="_blank"><?php echo e(__('WhatsApp')); ?></a>
            </p>
        </div>
    </main>
</div>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/livewire/storefront/order-success.blade.php ENDPATH**/ ?>