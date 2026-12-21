<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class TelegramOrderNotifier
{
    public function isConfigured(): bool
    {
        return trim((string) config('services.telegram.bot_token', '')) !== ''
            && trim((string) config('services.telegram.chat_id', '')) !== '';
    }

    /**
     * Send an instant new-order notification to the configured Telegram chat.
     */
    public function sendNewOrder(Order $order): void
    {
        if (! $this->isConfigured()) {
            return;
        }

        $token = trim((string) config('services.telegram.bot_token'));
        $chatId = trim((string) config('services.telegram.chat_id'));

        $order->loadMissing(['shippingDistrict', 'shippingArea', 'coupon', 'items']);

        $storeName = trim((string) settings('store_name', ''));
        if ($storeName === '') {
            $storeName = (string) config('app.name', 'Store');
        }

        $addressParts = array_filter([
            trim((string) $order->shipping_address),
            $order->shippingArea?->name,
            $order->shippingDistrict?->name,
        ]);
        $address = implode(', ', $addressParts);

        $zoneLabels = [
            'inside_dhaka' => 'Inside Dhaka',
            'inside_khulna' => 'Inside Khulna',
            'outside_dhaka' => 'Outside Dhaka',
        ];
        $zoneLabel = $zoneLabels[(string) $order->delivery_zone_key] ?? null;

        $statusLabel = $order->status?->label() ?? ucfirst((string) ($order->status?->value ?? 'Pending'));
        $paymentLabel = $order->payment_method?->label() ?? 'Cash on Delivery (COD)';
        $paymentStatusLabel = $order->payment_status?->label() ?? ucfirst((string) ($order->payment_status?->value ?? 'Pending'));
        $orderTime = ($order->created_at ?? now())->format('d M Y, h:i A');

        $routeName = 'filament.admin.resources.orders.view';
        $adminUrl = Route::has($routeName)
            ? route($routeName, ['record' => $order])
            : url('/admin');

        $divider = '━━━━━━━━━━━━━━━━━━';

        $lines = [
            '🛍 <b>NEW ORDER — '.e($storeName).'</b>',
            $divider,
            '🧾 <b>Order:</b> #'.e($order->order_number),
            '🕒 <b>Time:</b> '.e($orderTime),
            '📊 <b>Status:</b> '.e($statusLabel),
            '',
            '👤 <b>CUSTOMER DETAILS</b>',
            '• <b>Name:</b> '.e($order->shipping_name),
            '• <b>Phone:</b> '.e($order->shipping_phone),
        ];

        if (filled($order->customer_email)) {
            $lines[] = '• <b>Email:</b> '.e((string) $order->customer_email);
        }

        $lines[] = '• <b>Address:</b> '.e($address !== '' ? $address : '-');

        if ($zoneLabel !== null) {
            $lines[] = '• <b>Delivery Zone:</b> '.e($zoneLabel);
        }

        if (filled($order->note)) {
            $lines[] = '• <b>Note:</b> '.e((string) $order->note);
        }

        $items = $this->resolveItems($order);
        if (count($items) > 0) {
            $totalQty = array_sum(array_map(static fn (array $item): int => $item['qty'], $items));
            $lines[] = '';
            $lines[] = '🛒 <b>ORDER ITEMS ('.$totalQty.' '.($totalQty === 1 ? 'pc' : 'pcs').')</b>';

            foreach ($items as $index => $item) {
                $num = $index + 1;
                $variantParts = [];
                if ($item['size'] !== '' && $item['size'] !== '-') {
                    $variantParts[] = 'Size: '.e($item['size']);
                }
                if ($item['color'] !== '' && $item['color'] !== '-') {
                    $variantParts[] = 'Color: '.e($item['color']);
                }

                $lines[] = $num.'. <b>'.e($item['name']).'</b>';
                if (count($variantParts) > 0) {
                    $lines[] = '   '.implode(' | ', $variantParts);
                }
                $lines[] = '   '.$item['qty'].' × '.$this->formatPrice($item['price'])
                    .' = <b>'.$this->formatPrice($item['line_total']).'</b>';
            }
        }

        $subtotal = (int) $order->subtotal;
        $delivery = (int) $order->delivery_charge;
        $discount = (int) ($order->discount > 0 ? $order->discount : $order->discount_amount);
        $total = (int) $order->total;

        $lines[] = '';
        $lines[] = '💰 <b>PRICE BREAKDOWN</b>';
        $lines[] = '• Subtotal: '.$this->formatPrice($subtotal);
        $lines[] = '• Delivery: '.($delivery > 0 ? $this->formatPrice($delivery) : 'Free');

        if ($discount > 0) {
            $couponCode = $order->coupon?->code;
            $discountLabel = $couponCode ? 'Discount ('.e($couponCode).')' : 'Discount';
            $lines[] = '• '.$discountLabel.': -'.$this->formatPrice($discount);
        }

        $lines[] = $divider;
        $lines[] = '• <b>Grand Total: '.$this->formatPrice($total).'</b>';

        $lines[] = '';
        $lines[] = '💳 <b>PAYMENT</b>';
        $lines[] = '• <b>Method:</b> '.e($paymentLabel);
        $lines[] = '• <b>Status:</b> '.e($paymentStatusLabel);

        if ($order->payment_method?->requiresVerification()) {
            if (filled($order->bkash_sender)) {
                $lines[] = '• <b>Sender:</b> '.e((string) $order->bkash_sender);
            }
            if (filled($order->bkash_trxid)) {
                $lines[] = '• <b>TrxID:</b> <code>'.e((string) $order->bkash_trxid).'</code>';
            }
            if ((int) $order->bkash_amount > 0) {
                $lines[] = '• <b>Amount Sent:</b> '.$this->formatPrice((int) $order->bkash_amount);
            }
        } else {
            $codAmount = (int) ($order->cod_amount > 0 ? $order->cod_amount : $total);
            $lines[] = '• <b>Payable on Delivery:</b> '.$this->formatPrice($codAmount);
        }

        $lines[] = '';
        $lines[] = '🔗 <a href="'.e($adminUrl).'">View Order in Admin Panel</a>';

        try {
            $response = Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => implode("\n", $lines),
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ]);

            if (! $response->successful()) {
                Log::error('Telegram order notification failed', [
                    'order_id' => $order->id,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            } else {
                Log::info('Telegram order notification sent', ['order_id' => $order->id]);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send Telegram order notification', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Format a poisha (minor unit, 1 BDT = 100 poisha) amount cleanly for Telegram messages.
     */
    private function formatPrice(int $poisha): string
    {
        $taka = $poisha / 100;
        $decimals = ($poisha % 100 === 0) ? 0 : 2;

        return '৳'.number_format($taka, $decimals, '.', ',');
    }

    /**
     * @return array<int, array{name: string, size: string, color: string, qty: int, price: int, line_total: int}>
     */
    private function resolveItems(Order $order): array
    {
        $snapshot = $order->items_snapshot ?? [];
        if (is_array($snapshot) && count($snapshot) > 0) {
            $normalized = [];
            foreach ($snapshot as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $qty = max(1, (int) ($item['qty'] ?? 1));
                $price = (int) ($item['price'] ?? 0);
                $lineTotal = isset($item['line_total']) ? (int) $item['line_total'] : ($price * $qty);
                $normalized[] = [
                    'name' => (string) ($item['name'] ?? 'Item'),
                    'size' => (string) ($item['size'] ?? ''),
                    'color' => (string) ($item['color'] ?? ''),
                    'qty' => $qty,
                    'price' => $price,
                    'line_total' => $lineTotal,
                ];
            }

            if (count($normalized) > 0) {
                return $normalized;
            }
        }

        $resolved = [];
        foreach ($order->items as $item) {
            $qty = max(1, (int) $item->qty);
            $price = (int) $item->price;
            $resolved[] = [
                'name' => (string) ($item->product_name ?: 'Item'),
                'size' => (string) ($item->variant_size ?? ''),
                'color' => (string) ($item->variant_color ?? ''),
                'qty' => $qty,
                'price' => $price,
                'line_total' => (int) ($item->line_total > 0 ? $item->line_total : ($price * $qty)),
            ];
        }

        return $resolved;
    }
}
