<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Services\MailConfigService;
use App\Services\TelegramOrderNotifier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class NotifyAdminsOfNewOrder implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order;

        Log::info('NotifyAdminsOfNewOrder listener called', ['order_id' => $order->id]);

        $admins = User::query()
            ->where('is_active', true)
            ->permission('view_orders')
            ->distinct()
            ->get();

        Log::info('Admins found with view_orders permission', ['count' => $admins->count()]);

        foreach ($admins as $user) {
            Log::info('Sending notification to user', ['user_id' => $user->id, 'user_name' => $user->name]);
            $user->notify(new NewOrderNotification($order));
        }

        $notificationEmail = trim((string) config('mail.order_notification_email', ''));
        if ($notificationEmail !== '') {
            $mailConfig = app(MailConfigService::class);
            if ($mailConfig->isConfiguredForDelivery()) {
                try {
                    $order->loadMissing('shippingDistrict');
                    $mailConfig->apply();
                    Notification::route('mail', $notificationEmail)
                        ->notify(new NewOrderNotification($order));
                    Log::info('Order email notification sent', ['order_id' => $order->id, 'email' => $notificationEmail]);
                } catch (\Throwable $e) {
                    Log::error('Failed to send order email notification', [
                        'order_id' => $order->id,
                        'email' => $notificationEmail,
                        'error' => $e->getMessage(),
                    ]);
                }
            } else {
                Log::info('Skipping admin order email notification because mail delivery is not configured.');
            }
        }

        app(TelegramOrderNotifier::class)->sendNewOrder($order);
    }
}
