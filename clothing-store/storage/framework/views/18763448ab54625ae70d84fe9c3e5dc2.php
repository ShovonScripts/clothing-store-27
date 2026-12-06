<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(__('Invoice')); ?> <?php echo e($invoiceNumber); ?></title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color: #1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f3f4f6; padding: 24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e5e7eb;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #111827; padding: 24px 28px; color: #ffffff;">
                            <div style="font-size: 20px; font-weight: 700; margin-bottom: 4px;"><?php echo e($storeName); ?></div>
                            <div style="font-size: 13px; color: #d1d5db;">
                                <?php echo e($trigger === 'confirmed' ? __('Order Confirmed & Invoice Attached') : __('Order Received & PDF Invoice Attached')); ?>

                            </div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 28px;">
                            <p style="margin: 0 0 14px; font-size: 15px;">
                                <?php echo e(__('Hi :name,', ['name' => $order->shipping_name])); ?>

                            </p>
                            <p style="margin: 0 0 20px; font-size: 14px; line-height: 1.6; color: #4b5563;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($trigger === 'confirmed'): ?>
                                    <?php echo e(__('Great news! Your order has been confirmed. Your updated PDF invoice is attached to this email.')); ?>

                                <?php else: ?>
                                    <?php echo e(__('Thank you for shopping with us! We have received your order and attached your PDF invoice to this email.')); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>

                            <!-- Summary Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 22px;">
                                <tr>
                                    <td style="padding: 16px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="4" style="font-size: 13px;">
                                            <tr>
                                                <td style="color: #6b7280;"><?php echo e(__('Invoice #')); ?></td>
                                                <td align="right" style="font-weight: 700; color: #111827;"><?php echo e($invoiceNumber); ?></td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280;"><?php echo e(__('Order #')); ?></td>
                                                <td align="right" style="font-weight: 600; color: #111827;"><?php echo e($order->order_number); ?></td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280;"><?php echo e(__('Order Date')); ?></td>
                                                <td align="right" style="color: #111827;"><?php echo e($order->created_at->format('M d, Y h:i A')); ?></td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280;"><?php echo e(__('Order Status')); ?></td>
                                                <td align="right" style="font-weight: 600; color: #111827;"><?php echo e($order->status->label()); ?></td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280;"><?php echo e(__('Payment')); ?></td>
                                                <td align="right" style="color: #111827;"><?php echo e($order->payment_method->label()); ?> (<?php echo e($order->payment_status->label()); ?>)</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #111827; font-weight: 700; padding-top: 10px; border-top: 1px solid #e5e7eb;"><?php echo e(__('Total Amount')); ?></td>
                                                <td align="right" style="color: #111827; font-weight: 700; font-size: 16px; padding-top: 10px; border-top: 1px solid #e5e7eb;">৳<?php echo e(number_format($order->total / 100, 2)); ?></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Items -->
                            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: #374151; margin-bottom: 10px;">
                                <?php echo e(__('Items Ordered')); ?>

                            </div>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="border-collapse: collapse; font-size: 13px; margin-bottom: 22px;">
                                <thead>
                                    <tr style="background-color: #f3f4f6; border-bottom: 1px solid #e5e7eb;">
                                        <th align="left" style="color: #374151;"><?php echo e(__('Item')); ?></th>
                                        <th align="center" style="color: #374151;"><?php echo e(__('Qty')); ?></th>
                                        <th align="right" style="color: #374151;"><?php echo e(__('Total')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <tr style="border-bottom: 1px solid #f3f4f6;">
                                            <td>
                                                <div style="font-weight: 600; color: #111827;"><?php echo e($item->product_name); ?></div>
                                                <div style="font-size: 12px; color: #6b7280;"><?php echo e($item->variant_size); ?> / <?php echo e($item->variant_color); ?></div>
                                            </td>
                                            <td align="center" style="color: #374151;"><?php echo e($item->qty); ?></td>
                                            <td align="right" style="font-weight: 600; color: #111827;">৳<?php echo e(number_format($item->line_total / 100, 2)); ?></td>
                                        </tr>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </tbody>
                            </table>

                            <!-- Delivery Address -->
                            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: #374151; margin-bottom: 6px;">
                                <?php echo e(__('Delivery Address')); ?>

                            </div>
                            <p style="margin: 0 0 24px; font-size: 13px; line-height: 1.5; color: #4b5563;">
                                <?php echo e($order->shipping_name); ?><br>
                                <?php echo e($order->shipping_phone); ?><br>
                                <?php echo e($order->shipping_address); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingArea?->name): ?>, <?php echo e($order->shippingArea->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingDistrict?->name): ?>, <?php echo e($order->shippingDistrict->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>

                            <!-- CTA -->
                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin: 0 auto 8px;">
                                <tr>
                                    <td align="center" style="background-color: #111827; border-radius: 8px;">
                                        <a href="<?php echo e(route('track.order')); ?>" style="display: inline-block; padding: 12px 24px; font-size: 14px; font-weight: 600; color: #ffffff; text-decoration: none;">
                                            <?php echo e(__('Track Your Order')); ?>

                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; border-top: 1px solid #e5e7eb; padding: 18px 28px; text-align: center; font-size: 12px; color: #6b7280;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($footerNote)): ?>
                                <p style="margin: 0 0 6px; font-weight: 600; color: #374151;"><?php echo e($footerNote); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <p style="margin: 0;">
                                <?php echo e($storeName); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storePhone)): ?> • <?php echo e($storePhone); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storeEmail)): ?> • <?php echo e($storeEmail); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/emails/order-invoice.blade.php ENDPATH**/ ?>