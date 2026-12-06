<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Invoice') }} {{ $invoiceNumber }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color: #1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f3f4f6; padding: 24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e5e7eb;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #111827; padding: 24px 28px; color: #ffffff;">
                            <div style="font-size: 20px; font-weight: 700; margin-bottom: 4px;">{{ $storeName }}</div>
                            <div style="font-size: 13px; color: #d1d5db;">
                                {{ $trigger === 'confirmed' ? __('Order Confirmed & Invoice Attached') : __('Order Received & PDF Invoice Attached') }}
                            </div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 28px;">
                            <p style="margin: 0 0 14px; font-size: 15px;">
                                {{ __('Hi :name,', ['name' => $order->shipping_name]) }}
                            </p>
                            <p style="margin: 0 0 20px; font-size: 14px; line-height: 1.6; color: #4b5563;">
                                @if ($trigger === 'confirmed')
                                    {{ __('Great news! Your order has been confirmed. Your updated PDF invoice is attached to this email.') }}
                                @else
                                    {{ __('Thank you for shopping with us! We have received your order and attached your PDF invoice to this email.') }}
                                @endif
                            </p>

                            <!-- Summary Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 22px;">
                                <tr>
                                    <td style="padding: 16px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="4" style="font-size: 13px;">
                                            <tr>
                                                <td style="color: #6b7280;">{{ __('Invoice #') }}</td>
                                                <td align="right" style="font-weight: 700; color: #111827;">{{ $invoiceNumber }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280;">{{ __('Order #') }}</td>
                                                <td align="right" style="font-weight: 600; color: #111827;">{{ $order->order_number }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280;">{{ __('Order Date') }}</td>
                                                <td align="right" style="color: #111827;">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280;">{{ __('Order Status') }}</td>
                                                <td align="right" style="font-weight: 600; color: #111827;">{{ $order->status->label() }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280;">{{ __('Payment') }}</td>
                                                <td align="right" style="color: #111827;">{{ $order->payment_method->label() }} ({{ $order->payment_status->label() }})</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #111827; font-weight: 700; padding-top: 10px; border-top: 1px solid #e5e7eb;">{{ __('Total Amount') }}</td>
                                                <td align="right" style="color: #111827; font-weight: 700; font-size: 16px; padding-top: 10px; border-top: 1px solid #e5e7eb;">৳{{ number_format($order->total / 100, 2) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Items -->
                            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: #374151; margin-bottom: 10px;">
                                {{ __('Items Ordered') }}
                            </div>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="border-collapse: collapse; font-size: 13px; margin-bottom: 22px;">
                                <thead>
                                    <tr style="background-color: #f3f4f6; border-bottom: 1px solid #e5e7eb;">
                                        <th align="left" style="color: #374151;">{{ __('Item') }}</th>
                                        <th align="center" style="color: #374151;">{{ __('Qty') }}</th>
                                        <th align="right" style="color: #374151;">{{ __('Total') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr style="border-bottom: 1px solid #f3f4f6;">
                                            <td>
                                                <div style="font-weight: 600; color: #111827;">{{ $item->product_name }}</div>
                                                <div style="font-size: 12px; color: #6b7280;">{{ $item->variant_size }} / {{ $item->variant_color }}</div>
                                            </td>
                                            <td align="center" style="color: #374151;">{{ $item->qty }}</td>
                                            <td align="right" style="font-weight: 600; color: #111827;">৳{{ number_format($item->line_total / 100, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Delivery Address -->
                            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: #374151; margin-bottom: 6px;">
                                {{ __('Delivery Address') }}
                            </div>
                            <p style="margin: 0 0 24px; font-size: 13px; line-height: 1.5; color: #4b5563;">
                                {{ $order->shipping_name }}<br>
                                {{ $order->shipping_phone }}<br>
                                {{ $order->shipping_address }}@if($order->shippingArea?->name), {{ $order->shippingArea->name }}@endif @if($order->shippingDistrict?->name), {{ $order->shippingDistrict->name }}@endif
                            </p>

                            <!-- CTA -->
                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin: 0 auto 8px;">
                                <tr>
                                    <td align="center" style="background-color: #111827; border-radius: 8px;">
                                        <a href="{{ route('track.order') }}" style="display: inline-block; padding: 12px 24px; font-size: 14px; font-weight: 600; color: #ffffff; text-decoration: none;">
                                            {{ __('Track Your Order') }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; border-top: 1px solid #e5e7eb; padding: 18px 28px; text-align: center; font-size: 12px; color: #6b7280;">
                            @if (filled($footerNote))
                                <p style="margin: 0 0 6px; font-weight: 600; color: #374151;">{{ $footerNote }}</p>
                            @endif
                            <p style="margin: 0;">
                                {{ $storeName }}@if(filled($storePhone)) • {{ $storePhone }}@endif @if(filled($storeEmail)) • {{ $storeEmail }}@endif
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
