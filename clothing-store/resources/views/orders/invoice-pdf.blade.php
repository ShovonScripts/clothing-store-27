<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('Invoice') }} - {{ $invoiceNumber }}</title>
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
    @php
        $paymentBadgeClass = match ($order->payment_status) {
            \App\Enums\PaymentStatus::Paid => 'badge-paid',
            \App\Enums\PaymentStatus::AwaitingVerification => 'badge-pending',
            \App\Enums\PaymentStatus::Rejected => 'badge-danger',
            default => 'badge-neutral',
        };
    @endphp

    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                @if ($logoDataUri)
                    <img src="{{ $logoDataUri }}" alt="{{ $storeName }}" class="store-logo"><br>
                @endif
                <div class="store-name">{{ $storeName }}</div>
                @if (filled($storeAddress))
                    <div class="muted">{!! nl2br(e($storeAddress)) !!}</div>
                @endif
                @if (filled($storePhone))
                    <div class="muted">{{ __('Phone') }}: {{ $storePhone }}</div>
                @endif
                @if (filled($storeEmail))
                    <div class="muted">{{ __('Email') }}: {{ $storeEmail }}</div>
                @endif
                @if (filled($storeWebsite))
                    <div class="muted">{{ $storeWebsite }}</div>
                @endif
            </td>
            <td style="width: 45%; text-align: right;">
                <div class="invoice-title">{{ __('INVOICE') }}</div>
                <table class="meta-table">
                    <tr>
                        <td class="meta-label">{{ __('Invoice #') }}:</td>
                        <td class="meta-value">{{ $invoiceNumber }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">{{ __('Order #') }}:</td>
                        <td class="meta-value">{{ $order->order_number }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">{{ __('Date') }}:</td>
                        <td class="meta-value">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">{{ __('Order Status') }}:</td>
                        <td class="meta-value">{{ $order->status->label() }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">{{ __('Payment') }}:</td>
                        <td>
                            <span class="badge {{ $paymentBadgeClass }}">{{ $order->payment_status->label() }}</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="info-grid">
        <tr>
            <td class="info-box">
                <div class="info-box-title">{{ __('Bill To') }}</div>
                <div class="info-line"><strong>{{ $order->shipping_name }}</strong></div>
                <div class="info-line">{{ __('Phone') }}: {{ $order->shipping_phone }}</div>
                @if ($order->getInvoiceRecipientEmail())
                    <div class="info-line">{{ __('Email') }}: {{ $order->getInvoiceRecipientEmail() }}</div>
                @endif
                <div class="info-line">
                    {{ $order->shipping_address }}@if($order->shippingArea?->name), {{ $order->shippingArea->name }}@endif @if($order->shippingDistrict?->name), {{ $order->shippingDistrict->name }}@endif
                </div>
            </td>
            <td style="width: 2%;"></td>
            <td class="info-box">
                <div class="info-box-title">{{ __('Ship To & Courier') }}</div>
                <div class="info-line"><strong>{{ $order->shipping_name }}</strong></div>
                <div class="info-line">{{ __('Phone') }}: {{ $order->shipping_phone }}</div>
                <div class="info-line">
                    {{ $order->shipping_address }}@if($order->shippingArea?->name), {{ $order->shippingArea->name }}@endif @if($order->shippingDistrict?->name), {{ $order->shippingDistrict->name }}@endif
                </div>
                @if (filled($order->courier) || filled($order->consignment_id))
                    <div class="info-line" style="margin-top: 5px; padding-top: 4px; border-top: 1px dashed #d1d5db;">
                        <strong>{{ __('Courier') }}:</strong> {{ $order->courier ?: '—' }}
                        @if (filled($order->consignment_id))
                            <br><strong>{{ __('Consignment ID') }}:</strong> {{ $order->consignment_id }}
                        @endif
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 6%;" class="text-center">#</th>
                <th style="width: 40%;">{{ __('Item') }}</th>
                <th style="width: 11%;" class="text-center">{{ __('Size') }}</th>
                <th style="width: 12%;" class="text-center">{{ __('Color') }}</th>
                <th style="width: 8%;" class="text-center">{{ __('Qty') }}</th>
                <th style="width: 11%;" class="text-right">{{ __('Unit Price') }}</th>
                <th style="width: 12%;" class="text-right">{{ __('Total') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $index => $item)
                <tr class="{{ $index % 2 === 1 ? 'alt' : '' }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->product_name }}</strong>
                        @if ($item->combo)
                            <br><span class="muted">{{ __('Combo') }}: {{ $item->combo->name }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->variant_size ?: '—' }}</td>
                    <td class="text-center">{{ $item->variant_color ?: '—' }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                    <td class="text-right">৳{{ number_format($item->price / 100, 2) }}</td>
                    <td class="text-right"><strong>৳{{ number_format($item->line_total / 100, 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary-wrap">
        <tr>
            <td class="payment-box">
                @if ($showPaymentDetails)
                    <table class="payment-card">
                        <tr>
                            <td class="payment-card-title">{{ __('Payment Information') }}</td>
                        </tr>
                        <tr class="first-row">
                            <td><strong>{{ __('Method') }}:</strong> {{ $order->payment_method->label() }}</td>
                        </tr>
                        <tr>
                            <td><strong>{{ __('Status') }}:</strong> {{ $order->payment_status->label() }}</td>
                        </tr>
                        @if ($order->isBkash())
                            @if (filled($order->bkash_trxid))
                                <tr>
                                    <td><strong>{{ __('bKash TrxID') }}:</strong> {{ $order->bkash_trxid }}</td>
                                </tr>
                            @endif
                            @if (filled($order->bkash_sender))
                                <tr>
                                    <td><strong>{{ __('Sender') }}:</strong> {{ $order->bkash_sender }}</td>
                                </tr>
                            @endif
                            @if ($order->bkash_amount !== null)
                                <tr class="last-row">
                                    <td><strong>{{ __('Amount Sent') }}:</strong> ৳{{ number_format($order->bkash_amount / 100, 2) }}</td>
                                </tr>
                            @endif
                        @elseif ($order->isCod())
                            <tr class="last-row">
                                <td>
                                    @if ($order->payment_status === \App\Enums\PaymentStatus::Paid)
                                        <strong>{{ __('Amount Collected') }}:</strong> ৳{{ number_format($order->total / 100, 2) }}
                                    @else
                                        <strong>{{ __('Amount Due on Delivery') }}:</strong> ৳{{ number_format($order->total / 100, 2) }}
                                    @endif
                                </td>
                            </tr>
                        @endif
                    </table>
                @endif
            </td>
            <td class="totals-box">
                <table class="totals-table">
                    <tr>
                        <td class="label">{{ __('Subtotal') }}</td>
                        <td class="amount">৳{{ number_format($order->subtotal / 100, 2) }}</td>
                    </tr>
                    @if ($order->discount > 0)
                        <tr class="discount-row">
                            <td class="label">
                                {{ __('Discount') }}
                                @if ($order->coupon?->code)
                                    ({{ $order->coupon->code }})
                                @endif
                            </td>
                            <td class="amount">-৳{{ number_format($order->discount / 100, 2) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="label">{{ __('Delivery Charge') }}</td>
                        <td class="amount">
                            @if ($order->delivery_charge === 0)
                                {{ __('Free') }}
                            @else
                                ৳{{ number_format($order->delivery_charge / 100, 2) }}
                            @endif
                        </td>
                    </tr>
                    <tr class="grand-total">
                        <td class="label" style="color: #ffffff;">{{ __('Grand Total') }}</td>
                        <td class="amount" style="color: #ffffff;">৳{{ number_format($order->total / 100, 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    @if (filled($order->note))
        <div class="notes-box">
            <strong>{{ __('Customer Note') }}:</strong> {{ $order->note }}
        </div>
    @endif

    @if (filled($terms))
        <div class="terms-box">
            <strong>{{ __('Terms & Exchange Policy') }}:</strong> {{ $terms }}
        </div>
    @endif

    <div class="footer">
        @if (filled($footerNote))
            <p style="margin: 0 0 4px 0; font-weight: bold; color: #374151;">{{ $footerNote }}</p>
        @endif
        <p style="margin: 0 0 3px 0;">
            {{ $storeName }}@if(filled($storePhone)) • {{ $storePhone }}@endif @if(filled($storeEmail)) • {{ $storeEmail }}@endif
        </p>
        <p style="margin: 0;">{{ __('This is a computer-generated invoice. No signature is required.') }}</p>
    </div>
</body>
</html>
