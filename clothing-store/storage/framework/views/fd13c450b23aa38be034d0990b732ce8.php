<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(__('Packing Slip')); ?> - <?php echo e($order->order_number); ?></title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Noto Sans Bengali', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .slip-container {
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #333;
        }
        .company-info h1 {
            margin: 0 0 10px;
            font-size: 24px;
            color: #333;
        }
        .company-info p {
            margin: 5px 0;
            color: #666;
        }
        .slip-details {
            text-align: right;
        }
        .slip-details h2 {
            margin: 0 0 15px;
            font-size: 20px;
            color: #333;
        }
        .slip-meta {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 8px 20px;
        }
        .slip-meta div {
            display: contents;
        }
        .slip-meta label {
            font-weight: bold;
            color: #666;
        }
        .slip-meta span {
            color: #333;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
        }
        .addresses {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .address-block h4 {
            margin: 0 0 8px;
            font-size: 12px;
            color: #666;
        }
        .address-block p {
            margin: 3px 0;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            color: #333;
        }
        td {
            color: #333;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
        .barcode {
            text-align: center;
            margin: 20px 0;
            font-family: 'Libre Barcode 128', monospace;
            font-size: 36px;
        }
        @media print {
            body {
                padding: 0;
            }
            .slip-container {
                border: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="slip-container">
        <div class="header">
            <div class="company-info">
                <h1><?php echo e(settings('store_name', config('store.name'))); ?></h1>
                <p><?php echo nl2br(e((string) settings('store_address', config('store.address', '')))); ?></p>
                <p><?php echo e(settings('store_phone', config('store.phone'))); ?></p>
            </div>
            <div class="slip-details">
                <h2><?php echo e(__('Packing Slip')); ?></h2>
                <div class="slip-meta">
                    <label><?php echo e(__('Order #')); ?></label>
                    <span><?php echo e($order->order_number); ?></span>
                    <label><?php echo e(__('Date')); ?></label>
                    <span><?php echo e($order->created_at->format('M d, Y')); ?></span>
                </div>
            </div>
        </div>

        <div class="section">
            <h3 class="section-title"><?php echo e(__('Shipping Address')); ?></h3>
            <div class="addresses">
                <div class="address-block">
                    <h4><?php echo e(__('Ship To')); ?></h4>
                    <p><?php echo e($order->shipping_name); ?></p>
                    <p><?php echo e($order->shipping_phone); ?></p>
                    <p><?php echo e($order->shipping_address); ?>, <?php echo e($order->shippingArea?->name); ?>, <?php echo e($order->shippingDistrict?->name); ?></p>
                </div>
            </div>
        </div>

        <div class="section">
            <h3 class="section-title"><?php echo e(__('Items to Pack')); ?></h3>
            <table>
                <thead>
                    <tr>
                        <th style="width: 50%;"><?php echo e(__('global.product')); ?></th>
                        <th class="text-center" style="width: 15%;"><?php echo e(__('Size')); ?></th>
                        <th class="text-center" style="width: 15%;"><?php echo e(__('Color')); ?></th>
                        <th class="text-center" style="width: 10%;"><?php echo e(__('Qty')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td><?php echo e($item->product_name); ?></td>
                            <td class="text-center"><?php echo e($item->variant_size); ?></td>
                            <td class="text-center"><?php echo e($item->variant_color); ?></td>
                            <td class="text-center"><?php echo e($item->qty); ?></td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h3 class="section-title"><?php echo e(__('Order Summary')); ?></h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <h4><?php echo e(__('Order Details')); ?></h4>
                    <p><strong><?php echo e(__('Order #')); ?>:</strong> <?php echo e($order->order_number); ?></p>
                    <p><strong><?php echo e(__('Date')); ?>:</strong> <?php echo e($order->created_at->format('M d, Y')); ?></p>
                    <p><strong><?php echo e(__('Payment')); ?>:</strong> <?php echo e($order->payment_method->label()); ?></p>
                </div>
                <div>
                    <h4><?php echo e(__('Totals')); ?></h4>
                    <p><strong><?php echo e(__('Items')); ?>:</strong> <?php echo e($order->items->sum('qty')); ?></p>
                    <p><strong><?php echo e(__('Total')); ?>:</strong> ৳<?php echo e(number_format($order->total / 100, 2)); ?></p>
                </div>
            </div>
        </div>

        <div class="footer">
            <p><?php echo e(settings('store_name', config('store.name'))); ?> - <?php echo e(settings('store_phone', config('store.phone'))); ?> - <?php echo e(settings('store_email', config('store.email'))); ?></p>
            <p><?php echo e(__('This packing slip is for internal use only.')); ?></p>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/orders/packing-slip.blade.php ENDPATH**/ ?>