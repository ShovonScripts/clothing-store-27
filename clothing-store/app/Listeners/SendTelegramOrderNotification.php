<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Services\TelegramOrderNotifier;

/**
 * Sends Telegram order notifications immediately without requiring a queue worker.
 * TelegramOrderNotifier catches all network exceptions and uses a short timeout
 * so checkout is never blocked or failed by Telegram API issues.
 */
class SendTelegramOrderNotification
{
    public function handle(OrderPlaced $event): void
    {
        app(TelegramOrderNotifier::class)->sendNewOrder($event->order);
    }
}
