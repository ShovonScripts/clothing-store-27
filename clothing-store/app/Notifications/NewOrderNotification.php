<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Route;

class NewOrderNotification extends Notification
{
    public function __construct(public Order $order) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        if ($notifiable instanceof AnonymousNotifiable) {
            return ['mail'];
        }

        return ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order;
        $routeName = 'filament.admin.resources.orders.view';
        $adminUrl = Route::has($routeName)
            ? route($routeName, ['record' => $order])
            : url('/admin');

        $districtName = $order->shippingDistrict?->name;
        $addressLine = $districtName
            ? "{$order->shipping_address}, {$districtName}"
            : $order->shipping_address;

        $paymentLabel = $order->payment_method?->label() ?? 'COD';

        $message = (new MailMessage)
            ->subject(__('New Order #:number (:total)', [
                'number' => $order->order_number,
                'total' => moneyShort((int) $order->total),
            ]))
            ->greeting(__('New Order Received!'))
            ->line(__('Order Number: :number', ['number' => $order->order_number]))
            ->line(__('Total Amount: :total (:method)', [
                'total' => moneyShort((int) $order->total),
                'method' => $paymentLabel,
            ]))
            ->line(__('Customer: :name (:phone)', [
                'name' => $order->shipping_name,
                'phone' => $order->shipping_phone,
            ]))
            ->line(__('Delivery Address: :address', ['address' => $addressLine]));

        $items = $order->items_snapshot ?? [];
        if (is_array($items) && count($items) > 0) {
            $summary = collect($items)
                ->map(fn (array $item): string => sprintf(
                    '%s (%s/%s) x %d',
                    $item['name'] ?? 'Item',
                    $item['size'] ?? '-',
                    $item['color'] ?? '-',
                    (int) ($item['qty'] ?? 1)
                ))
                ->implode(', ');

            $message->line(__('Items: :items', ['items' => $summary]));
        }

        return $message
            ->action(__('View Order in Admin'), $adminUrl)
            ->line(__('Thank you for using :app.', ['app' => config('app.name')]));
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $routeName = 'filament.admin.resources.orders.view';

        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'title' => __('New order received'),
            'body' => __('Order :number for :total', [
                'number' => $this->order->order_number,
                'total' => moneyShort((int) $this->order->total),
            ]),
            'url' => Route::has($routeName)
                ? route($routeName, ['record' => $this->order])
                : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
