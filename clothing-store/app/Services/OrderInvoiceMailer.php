<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\OrderInvoiceMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderInvoiceMailer
{
    public function __construct(
        protected MailConfigService $mailConfig,
        protected ActivityLogger $activityLogger,
    ) {}

    /**
     * Send the PDF invoice email for an order.
     */
    public function send(
        Order $order,
        ?string $recipientEmail = null,
        string $trigger = 'manual',
        ?User $sentBy = null,
    ): bool {
        $email = trim((string) ($recipientEmail ?: $order->getInvoiceRecipientEmail() ?: ''));

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('No valid recipient email address is available for this order.');
        }

        if (! $this->mailConfig->isConfiguredForDelivery()) {
            throw new \RuntimeException('Email / SMTP delivery is disabled or not configured in Settings.');
        }

        $this->mailConfig->apply();

        try {
            Mail::to($email, $order->shipping_name)
                ->send(new OrderInvoiceMail($order, $trigger));

            $order->forceFill([
                'invoice_generated_at' => $order->invoice_generated_at ?? now(),
                'invoice_emailed_at' => now(),
                'invoice_emailed_to' => $email,
                'invoice_email_error' => null,
            ])->saveQuietly();

            if ($sentBy !== null) {
                $this->activityLogger->log($order, 'orders', 'Invoice emailed', $sentBy, [
                    'invoice_number' => $order->getInvoiceNumber(),
                    'recipient' => $email,
                    'trigger' => $trigger,
                ]);
            }

            return true;
        } catch (\Throwable $e) {
            $errorMessage = Str::limit($e->getMessage(), 500);

            $order->forceFill([
                'invoice_email_error' => $errorMessage,
            ])->saveQuietly();

            Log::error('Failed to send order invoice email', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'recipient' => $email,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
