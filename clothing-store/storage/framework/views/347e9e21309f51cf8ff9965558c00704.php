<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(__('Invoice')); ?> - <?php echo e($invoiceNumber); ?></title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Noto Sans Bengali', Arial, sans-serif;
            font-size: 13px;
            line-height: 1.5;
            color: #1f2937;
            background-color: #f3f4f6;
            margin: 0;
            padding: 24px 16px;
        }
        .toolbar {
            max-width: 820px;
            margin: 0 auto 16px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
        }
        .btn-primary {
            background: #111827;
            border-color: #111827;
            color: #ffffff;
        }
        .invoice-container {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 36px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 2px solid #111827;
        }
        .store-logo {
            max-height: 54px;
            max-width: 180px;
            margin-bottom: 8px;
        }
        .company-info h1 {
            margin: 0 0 6px;
            font-size: 22px;
            color: #111827;
        }
        .company-info p {
            margin: 2px 0;
            color: #4b5563;
            font-size: 12px;
        }
        .invoice-details {
            text-align: right;
            min-width: 240px;
        }
        .invoice-details h2 {
            margin: 0 0 10px;
            font-size: 26px;
            letter-spacing: 1px;
            color: #111827;
        }
        .invoice-meta {
            display: grid;
            grid-template-columns: auto auto;
            justify-content: end;
            gap: 4px 14px;
            font-size: 12px;
        }
        .invoice-meta label {
            color: #6b7280;
        }
        .invoice-meta span {
            color: #111827;
            font-weight: 600;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 9999px;
        }
        .badge-paid { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-neutral { background: #f3f4f6; color: #374151; }
        .addresses {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 24px;
        }
        .address-block {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px 16px;
        }
        .address-block h4 {
            margin: 0 0 8px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 6px;
        }
        .address-block p {
            margin: 3px 0;
            font-size: 12.5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th {
            background-color: #111827;
            color: #ffffff;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 10px;
            text-align: left;
            border: 1px solid #111827;
        }
        .items-table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 10px;
            vertical-align: top;
        }
        .items-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            margin-bottom: 20px;
        }
        .payment-info {
            flex: 1;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px 16px;
        }
        .payment-info h4 {
            margin: 0 0 8px;
            font-size: 11.5px;
            text-transform: uppercase;
            color: #111827;
        }
        .payment-info p {
            margin: 4px 0;
            font-size: 12.5px;
        }
        .totals {
            width: 300px;
        }
        .totals table {
            margin-bottom: 0;
        }
        .totals td {
            padding: 7px 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        .totals .grand-total td {
            background: #111827;
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;
            border-bottom: none;
        }
        .note-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 14px;
            font-size: 12px;
        }
        .terms-box {
            border-top: 1px solid #e5e7eb;
            padding-top: 12px;
            font-size: 11.5px;
            color: #6b7280;
        }
        .footer {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid #d1d5db;
            text-align: center;
            color: #6b7280;
            font-size: 11.5px;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .invoice-container {
                border: none;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <?php
        $paymentBadgeClass = match ($order->payment_status) {
            \App\Enums\PaymentStatus::Paid => 'badge-paid',
            \App\Enums\PaymentStatus::AwaitingVerification => 'badge-pending',
            \App\Enums\PaymentStatus::Rejected => 'badge-danger',
            default => 'badge-neutral',
        };
    ?>

    <div class="toolbar no-print">
        <a href="<?php echo e(route('orders.invoice.pdf', $order)); ?>" class="btn">
            <?php echo e(__('Download PDF')); ?>

        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            <?php echo e(__('Print Invoice')); ?>

        </button>
    </div>

    <div class="invoice-container">
        <div class="header">
            <div class="company-info">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoDataUri): ?>
                    <img src="<?php echo e($logoDataUri); ?>" alt="<?php echo e($storeName); ?>" class="store-logo">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <h1><?php echo e($storeName); ?></h1>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storeAddress)): ?>
                    <p><?php echo nl2br(e($storeAddress)); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storePhone)): ?>
                    <p><?php echo e(__('Phone')); ?>: <?php echo e($storePhone); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storeEmail)): ?>
                    <p><?php echo e(__('Email')); ?>: <?php echo e($storeEmail); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="invoice-details">
                <h2><?php echo e(__('INVOICE')); ?></h2>
                <div class="invoice-meta">
                    <label><?php echo e(__('Invoice #')); ?></label>
                    <span><?php echo e($invoiceNumber); ?></span>
                    <label><?php echo e(__('Order #')); ?></label>
                    <span><?php echo e($order->order_number); ?></span>
                    <label><?php echo e(__('Date')); ?></label>
                    <span><?php echo e($order->created_at->format('M d, Y h:i A')); ?></span>
                    <label><?php echo e(__('Status')); ?></label>
                    <span><?php echo e($order->status->label()); ?></span>
                    <label><?php echo e(__('Payment')); ?></label>
                    <span><span class="badge <?php echo e($paymentBadgeClass); ?>"><?php echo e($order->payment_status->label()); ?></span></span>
                </div>
            </div>
        </div>

        <div class="addresses">
            <div class="address-block">
                <h4><?php echo e(__('Bill To')); ?></h4>
                <p><strong><?php echo e($order->shipping_name); ?></strong></p>
                <p><?php echo e($order->shipping_phone); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->getInvoiceRecipientEmail()): ?>
                    <p><?php echo e($order->getInvoiceRecipientEmail()); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <p><?php echo e($order->shipping_address); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingArea?->name): ?>, <?php echo e($order->shippingArea->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingDistrict?->name): ?>, <?php echo e($order->shippingDistrict->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
            </div>
            <div class="address-block">
                <h4><?php echo e(__('Ship To & Courier')); ?></h4>
                <p><strong><?php echo e($order->shipping_name); ?></strong></p>
                <p><?php echo e($order->shipping_phone); ?></p>
                <p><?php echo e($order->shipping_address); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingArea?->name): ?>, <?php echo e($order->shippingArea->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingDistrict?->name): ?>, <?php echo e($order->shippingDistrict->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->courier) || filled($order->consignment_id)): ?>
                    <p style="margin-top: 6px; padding-top: 6px; border-top: 1px dashed #d1d5db;">
                        <strong><?php echo e(__('Courier')); ?>:</strong> <?php echo e($order->courier ?: '—'); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->consignment_id)): ?>
                            <br><strong><?php echo e(__('Consignment ID')); ?>:</strong> <?php echo e($order->consignment_id); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 6%;">#</th>
                    <th style="width: 40%;"><?php echo e(__('Item')); ?></th>
                    <th class="text-center" style="width: 11%;"><?php echo e(__('Size')); ?></th>
                    <th class="text-center" style="width: 12%;"><?php echo e(__('Color')); ?></th>
                    <th class="text-center" style="width: 8%;"><?php echo e(__('Qty')); ?></th>
                    <th class="text-right" style="width: 11%;"><?php echo e(__('Unit Price')); ?></th>
                    <th class="text-right" style="width: 12%;"><?php echo e(__('Total')); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="text-center"><?php echo e($index + 1); ?></td>
                        <td>
                            <strong><?php echo e($item->product_name); ?></strong>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->combo): ?>
                                <div style="font-size: 11px; color: #6b7280;"><?php echo e(__('Combo')); ?>: <?php echo e($item->combo->name); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-center"><?php echo e($item->variant_size ?: '—'); ?></td>
                        <td class="text-center"><?php echo e($item->variant_color ?: '—'); ?></td>
                        <td class="text-center"><?php echo e($item->qty); ?></td>
                        <td class="text-right">৳<?php echo e(number_format($item->price / 100, 2)); ?></td>
                        <td class="text-right"><strong>৳<?php echo e(number_format($item->line_total / 100, 2)); ?></strong></td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tbody>
        </table>

        <div class="summary-row">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showPaymentDetails): ?>
                <div class="payment-info">
                    <h4><?php echo e(__('Payment Information')); ?></h4>
                    <p><strong><?php echo e(__('Method')); ?>:</strong> <?php echo e($order->payment_method->label()); ?></p>
                    <p><strong><?php echo e(__('Status')); ?>:</strong> <?php echo e($order->payment_status->label()); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->isBkash()): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->bkash_trxid)): ?>
                            <p><strong><?php echo e(__('bKash TrxID')); ?>:</strong> <?php echo e($order->bkash_trxid); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->bkash_sender)): ?>
                            <p><strong><?php echo e(__('Sender')); ?>:</strong> <?php echo e($order->bkash_sender); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->bkash_amount !== null): ?>
                            <p><strong><?php echo e(__('Amount Sent')); ?>:</strong> ৳<?php echo e(number_format($order->bkash_amount / 100, 2)); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php elseif($order->isCod()): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->payment_status === \App\Enums\PaymentStatus::Paid): ?>
                            <p><strong><?php echo e(__('Amount Collected')); ?>:</strong> ৳<?php echo e(number_format($order->total / 100, 2)); ?></p>
                        <?php else: ?>
                            <p><strong><?php echo e(__('Amount Due on Delivery')); ?>:</strong> ৳<?php echo e(number_format($order->total / 100, 2)); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="totals">
                <table>
                    <tr>
                        <td><?php echo e(__('Subtotal')); ?></td>
                        <td class="text-right">৳<?php echo e(number_format($order->subtotal / 100, 2)); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->discount > 0): ?>
                        <tr style="color: #15803d;">
                            <td>
                                <?php echo e(__('Discount')); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->coupon?->code): ?>
                                    (<?php echo e($order->coupon->code); ?>)
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="text-right">-৳<?php echo e(number_format($order->discount / 100, 2)); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr>
                        <td><?php echo e(__('Delivery Charge')); ?></td>
                        <td class="text-right">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->delivery_charge === 0): ?>
                                <?php echo e(__('Free')); ?>

                            <?php else: ?>
                                ৳<?php echo e(number_format($order->delivery_charge / 100, 2)); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                    <tr class="grand-total">
                        <td><?php echo e(__('Grand Total')); ?></td>
                        <td class="text-right">৳<?php echo e(number_format($order->total / 100, 2)); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->note)): ?>
            <div class="note-box">
                <strong><?php echo e(__('Customer Note')); ?>:</strong> <?php echo e($order->note); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($terms)): ?>
            <div class="terms-box">
                <strong><?php echo e(__('Terms & Exchange Policy')); ?>:</strong> <?php echo e($terms); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="footer">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($footerNote)): ?>
                <p style="font-weight: 600; color: #374151; margin: 0 0 4px;"><?php echo e($footerNote); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <p style="margin: 0 0 3px;"><?php echo e($storeName); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storePhone)): ?> • <?php echo e($storePhone); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storeEmail)): ?> • <?php echo e($storeEmail); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
            <p style="margin: 0;"><?php echo e(__('This is a computer-generated invoice. No signature is required.')); ?></p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/orders/invoice.blade.php ENDPATH**/ ?>