<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\OrderConfirmed;
use App\Services\MailConfigService;
use App\Services\OrderInvoiceMailer;
use App\Services\SettingsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendCustomerInvoiceOnOrderConfirmed implements ShouldQueue
{
    use InteractsWithQueue;

    public int $tries = 3;

    public int $backoff = 30;

    public function handle(OrderConfirmed $event): void
    {
        $settings = app(SettingsService::class);

        if (! app(MailConfigService::class)->isConfiguredForDelivery()) {
            return;
        }

        if (! in_array($settings->invoiceAutoEmailOn(), ['confirmed', 'both'], true)) {
            return;
        }

        $order = $event->order->fresh(['items', 'customer', 'shippingDistrict', 'shippingArea', 'coupon', 'payment']);
        if (! $order || ! $order->getInvoiceRecipientEmail()) {
            return;
        }

        app(OrderInvoiceMailer::class)->send($order, trigger: 'confirmed');
    }
}
