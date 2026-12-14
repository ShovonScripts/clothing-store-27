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

        $order->loadMissing('shippingDistrict');

        $districtName = $order->shippingDistrict?->name;
        $address = $districtName
            ? "{$order->shipping_address}, {$districtName}"
            : $order->shipping_address;

        $paymentLabel = $order->payment_method?->label() ?? 'COD';
        $routeName = 'filament.admin.resources.orders.view';
        $adminUrl = Route::has($routeName)
            ? route($routeName, ['record' => $order])
            : url('/admin');

        $lines = [
            '<b>'.e((string) config('app.name')).' — New Order Received!</b>',
            '',
            '<b>Order:</b> #'.e($order->order_number),
            '<b>Total:</b> '.e(moneyShort((int) $order->total)).' ('.e($paymentLabel).')',
            '<b>Customer:</b> '.e($order->shipping_name).' ('.e($order->shipping_phone).')',
            '<b>Address:</b> '.e($address),
        ];

        $items = $order->items_snapshot ?? [];
        if (is_array($items) && count($items) > 0) {
            $lines[] = '';
            $lines[] = '<b>Items:</b>';
            foreach ($items as $item) {
                $lines[] = '• '.e((string) ($item['name'] ?? 'Item'))
                    .' ('.e((string) ($item['size'] ?? '-')).'/'.e((string) ($item['color'] ?? '-')).')'
                    .' x '.(int) ($item['qty'] ?? 1);
            }
        }

        $lines[] = '';
        $lines[] = '<a href="'.e($adminUrl).'">View Order in Admin</a>';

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
}
