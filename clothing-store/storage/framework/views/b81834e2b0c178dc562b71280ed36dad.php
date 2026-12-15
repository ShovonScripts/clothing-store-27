<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <title><?php echo e(__('Invoice')); ?> - <?php echo e($invoiceNumber); ?></title>
    <style>
        body {
            font-family: freesans, hindsiliguri, sans-serif;
            font-size: 10pt;
            line-height: 1.45;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table {
            border-bottom: 2px solid #111827;
            margin-bottom: 18px;
        }
        .header-table td {
            vertical-align: top;
            padding-bottom: 14px;
        }
        .store-logo {
            max-height: 48px;
            max-width: 160px;
            margin-bottom: 6px;
        }
        .store-name {
            font-size: 17pt;
            font-weight: bold;
            color: #111827;
            margin: 0 0 4px 0;
        }
        .muted {
            color: #4b5563;
            font-size: 8.8pt;
        }
        .invoice-title {
            font-size: 20pt;
            font-weight: bold;
            color: #111827;
            text-align: right;
            letter-spacing: 1px;
            margin: 0 0 8px 0;
        }
        .meta-table {
            width: 100%;
        }
        .meta-table td {
            padding: 2px 0;
            font-size: 9pt;
            text-align: right;
        }
        .meta-label {
            color: #6b7280;
            padding-right: 8px;
        }
        .meta-value {
            color: #111827;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            font-size: 8pt;
            font-weight: bold;
            border-radius: 3px;
        }
        .badge-paid {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge-neutral {
            background-color: #f3f4f6;
            color: #374151;
        }
        .info-grid {
            margin-bottom: 18px;
        }
        .info-box {
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
            padding: 10px 12px;
            vertical-align: top;
            width: 49%;
        }
        .info-box-title {
            font-size: 8.5pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #6b7280;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }
        .info-line {
            font-size: 9.2pt;
            line-height: 1.45;
            margin: 2px 0;
            color: #1f2937;
        }
        .items-table {
            margin-bottom: 16px;
        }
        .items-table th {
            background-color: #111827;
            color: #ffffff;
            font-size: 8.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 8px 8px;
            text-align: left;
            border: 1px solid #111827;
        }
        .items-table td {
            padding: 8px 8px;
            font-size: 9.2pt;
            border-bottom: 1px solid #e5e7eb;
            border-left: 1px solid #f3f4f6;
            border-right: 1px solid #f3f4f6;
            vertical-align: top;
        }
        .items-table tr.alt td {
            background-color: #f9fafb;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .summary-wrap {
            margin-bottom: 18px;
        }
        .payment-box {
            width: 54%;
            vertical-align: top;
            padding-right: 14px;
        }
        .payment-card {
            width: 100%;
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
        }
        .payment-card td {
            padding: 3px 12px;
            font-size: 9.2pt;
            line-height: 1.45;
            color: #1f2937;
        }
        .payment-card-title {
            padding: 10px 12px 6px 12px !important;
            font-size: 8.8pt !important;
            font-weight: bold;
            color: #111827 !important;
            text-transform: uppercase;
            border-bottom: 1px solid #e5e7eb;
        }
        .payment-card tr.first-row td {
            padding-top: 7px;
        }
        .payment-card tr.last-row td {
            padding-bottom: 10px;
        }
        .totals-box {
            width: 46%;
            vertical-align: top;
        }
        .totals-table td {
            padding: 5px 8px;
            font-size: 9.5pt;
            border-bottom: 1px solid #e5e7eb;
        }
        .totals-table .label {
            color: #4b5563;
            text-align: left;
        }
        .totals-table .amount {
            color: #111827;
            font-weight: bold;
            text-align: right;
        }
        .totals-table .discount-row td {
            color: #15803d;
        }
        .totals-table .grand-total td {
            background-color: #111827;
            color: #ffffff;
            font-size: 10.5pt;
            font-weight: bold;
            padding: 8px;
            border-bottom: none;
        }
        .notes-box {
            border: 1px solid #e5e7eb;
            padding: 9px 12px;
            margin-bottom: 14px;
            font-size: 8.8pt;
            color: #374151;
            background-color: #fffbeb;
        }
        .terms-box {
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
            margin-top: 10px;
            font-size: 8.2pt;
            color: #6b7280;
        }
        .footer {
            margin-top: 18px;
            padding-top: 10px;
            border-top: 1px solid #d1d5db;
            text-align: center;
            font-size: 8.5pt;
            color: #6b7280;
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

    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoDataUri): ?>
                    <img src="<?php echo e($logoDataUri); ?>" alt="<?php echo e($storeName); ?>" class="store-logo"><br>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="store-name"><?php echo e($storeName); ?></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storeAddress)): ?>
                    <div class="muted"><?php echo nl2br(e($storeAddress)); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storePhone)): ?>
                    <div class="muted"><?php echo e(__('Phone')); ?>: <?php echo e($storePhone); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storeEmail)): ?>
                    <div class="muted"><?php echo e(__('Email')); ?>: <?php echo e($storeEmail); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storeWebsite)): ?>
                    <div class="muted"><?php echo e($storeWebsite); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td style="width: 45%; text-align: right;">
                <div class="invoice-title"><?php echo e(__('INVOICE')); ?></div>
                <table class="meta-table">
                    <tr>
                        <td class="meta-label"><?php echo e(__('Invoice #')); ?>:</td>
                        <td class="meta-value"><?php echo e($invoiceNumber); ?></td>
                    </tr>
                    <tr>
                        <td class="meta-label"><?php echo e(__('Order #')); ?>:</td>
                        <td class="meta-value"><?php echo e($order->order_number); ?></td>
                    </tr>
                    <tr>
                        <td class="meta-label"><?php echo e(__('Date')); ?>:</td>
                        <td class="meta-value"><?php echo e($order->created_at->format('M d, Y h:i A')); ?></td>
                    </tr>
                    <tr>
                        <td class="meta-label"><?php echo e(__('Order Status')); ?>:</td>
                        <td class="meta-value"><?php echo e($order->status->label()); ?></td>
                    </tr>
                    <tr>
                        <td class="meta-label"><?php echo e(__('Payment')); ?>:</td>
                        <td>
                            <span class="badge <?php echo e($paymentBadgeClass); ?>"><?php echo e($order->payment_status->label()); ?></span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="info-grid">
        <tr>
            <td class="info-box">
                <div class="info-box-title"><?php echo e(__('Bill To')); ?></div>
                <div class="info-line"><strong><?php echo e($order->shipping_name); ?></strong></div>
                <div class="info-line"><?php echo e(__('Phone')); ?>: <?php echo e($order->shipping_phone); ?></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->getInvoiceRecipientEmail()): ?>
                    <div class="info-line"><?php echo e(__('Email')); ?>: <?php echo e($order->getInvoiceRecipientEmail()); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="info-line">
                    <?php echo e($order->shipping_address); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingArea?->name): ?>, <?php echo e($order->shippingArea->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingDistrict?->name): ?>, <?php echo e($order->shippingDistrict->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </td>
            <td style="width: 2%;"></td>
            <td class="info-box">
                <div class="info-box-title"><?php echo e(__('Ship To & Courier')); ?></div>
                <div class="info-line"><strong><?php echo e($order->shipping_name); ?></strong></div>
                <div class="info-line"><?php echo e(__('Phone')); ?>: <?php echo e($order->shipping_phone); ?></div>
                <div class="info-line">
                    <?php echo e($order->shipping_address); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingArea?->name): ?>, <?php echo e($order->shippingArea->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->shippingDistrict?->name): ?>, <?php echo e($order->shippingDistrict->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->courier) || filled($order->consignment_id)): ?>
                    <div class="info-line" style="margin-top: 5px; padding-top: 4px; border-top: 1px dashed #d1d5db;">
                        <strong><?php echo e(__('Courier')); ?>:</strong> <?php echo e($order->courier ?: '—'); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->consignment_id)): ?>
                            <br><strong><?php echo e(__('Consignment ID')); ?>:</strong> <?php echo e($order->consignment_id); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 6%;" class="text-center">#</th>
                <th style="width: 40%;"><?php echo e(__('Item')); ?></th>
                <th style="width: 11%;" class="text-center"><?php echo e(__('Size')); ?></th>
                <th style="width: 12%;" class="text-center"><?php echo e(__('Color')); ?></th>
                <th style="width: 8%;" class="text-center"><?php echo e(__('Qty')); ?></th>
                <th style="width: 11%;" class="text-right"><?php echo e(__('Unit Price')); ?></th>
                <th style="width: 12%;" class="text-right"><?php echo e(__('Total')); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr class="<?php echo e($index % 2 === 1 ? 'alt' : ''); ?>">
                    <td class="text-center"><?php echo e($index + 1); ?></td>
                    <td>
                        <strong><?php echo e($item->product_name); ?></strong>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->combo): ?>
                            <br><span class="muted"><?php echo e(__('Combo')); ?>: <?php echo e($item->combo->name); ?></span>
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

    <table class="summary-wrap">
        <tr>
            <td class="payment-box">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showPaymentDetails): ?>
                    <table class="payment-card">
                        <tr>
                            <td class="payment-card-title"><?php echo e(__('Payment Information')); ?></td>
                        </tr>
                        <tr class="first-row">
                            <td><strong><?php echo e(__('Method')); ?>:</strong> <?php echo e($order->payment_method->label()); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php echo e(__('Status')); ?>:</strong> <?php echo e($order->payment_status->label()); ?></td>
                        </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->isBkash()): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->bkash_trxid)): ?>
                                <tr>
                                    <td><strong><?php echo e(__('bKash TrxID')); ?>:</strong> <?php echo e($order->bkash_trxid); ?></td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->bkash_sender)): ?>
                                <tr>
                                    <td><strong><?php echo e(__('Sender')); ?>:</strong> <?php echo e($order->bkash_sender); ?></td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->bkash_amount !== null): ?>
                                <tr class="last-row">
                                    <td><strong><?php echo e(__('Amount Sent')); ?>:</strong> ৳<?php echo e(number_format($order->bkash_amount / 100, 2)); ?></td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php elseif($order->isCod()): ?>
                            <tr class="last-row">
                                <td>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->payment_status === \App\Enums\PaymentStatus::Paid): ?>
                                        <strong><?php echo e(__('Amount Collected')); ?>:</strong> ৳<?php echo e(number_format($order->total / 100, 2)); ?>

                                    <?php else: ?>
                                        <strong><?php echo e(__('Amount Due on Delivery')); ?>:</strong> ৳<?php echo e(number_format($order->total / 100, 2)); ?>

                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </table>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td class="totals-box">
                <table class="totals-table">
                    <tr>
                        <td class="label"><?php echo e(__('Subtotal')); ?></td>
                        <td class="amount">৳<?php echo e(number_format($order->subtotal / 100, 2)); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->discount > 0): ?>
                        <tr class="discount-row">
                            <td class="label">
                                <?php echo e(__('Discount')); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->coupon?->code): ?>
                                    (<?php echo e($order->coupon->code); ?>)
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="amount">-৳<?php echo e(number_format($order->discount / 100, 2)); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr>
                        <td class="label"><?php echo e(__('Delivery Charge')); ?></td>
                        <td class="amount">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->delivery_charge === 0): ?>
                                <?php echo e(__('Free')); ?>

                            <?php else: ?>
                                ৳<?php echo e(number_format($order->delivery_charge / 100, 2)); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                    <tr class="grand-total">
                        <td class="label" style="color: #ffffff;"><?php echo e(__('Grand Total')); ?></td>
                        <td class="amount" style="color: #ffffff;">৳<?php echo e(number_format($order->total / 100, 2)); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($order->note)): ?>
        <div class="notes-box">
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
            <p style="margin: 0 0 4px 0; font-weight: bold; color: #374151;"><?php echo e($footerNote); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <p style="margin: 0 0 3px 0;">
            <?php echo e($storeName); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storePhone)): ?> • <?php echo e($storePhone); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($storeEmail)): ?> • <?php echo e($storeEmail); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </p>
        <p style="margin: 0;"><?php echo e(__('This is a computer-generated invoice. No signature is required.')); ?></p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/orders/invoice-pdf.blade.php ENDPATH**/ ?>