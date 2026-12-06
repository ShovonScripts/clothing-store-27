<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Order;
use App\Services\InvoiceService;
use App\Services\SettingsService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderInvoiceMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public Order $order,
        public string $trigger = 'manual',
    ) {
        $this->order->loadMissing(['items', 'customer', 'shippingDistrict', 'shippingArea', 'coupon', 'payment']);
    }

    public function envelope(): Envelope
    {
        $settings = app(SettingsService::class);
        $storeName = $settings->storeName();
        $invoiceNumber = $this->order->getInvoiceNumber();
        $replyTo = $settings->mailReplyTo();

        $subject = match ($this->trigger) {
            'confirmed' => __('Order Confirmed — Invoice :invoice (Order #:order) - :store', [
                'invoice' => $invoiceNumber,
                'order' => $this->order->order_number,
                'store' => $storeName,
            ]),
            default => __('Your Invoice :invoice for Order #:order - :store', [
                'invoice' => $invoiceNumber,
                'order' => $this->order->order_number,
                'store' => $storeName,
            ]),
        };

        $replyToAddresses = [];
        if (filled($replyTo) && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $replyToAddresses[] = new Address($replyTo, $storeName);
        }

        return new Envelope(
            subject: $subject,
            replyTo: $replyToAddresses,
        );
    }

    public function content(): Content
    {
        $settings = app(SettingsService::class);

        return new Content(
            view: 'emails.order-invoice',
            with: [
                'order' => $this->order,
                'invoiceNumber' => $this->order->getInvoiceNumber(),
                'storeName' => $settings->storeName(),
                'storePhone' => $settings->storePhone(),
                'storeEmail' => (string) $settings->get('store_email', ''),
                'footerNote' => $settings->invoiceFooterNote(),
                'trigger' => $this->trigger,
            ],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $invoiceService = app(InvoiceService::class);
        $pdfBinary = $invoiceService->generatePdf($this->order, markGenerated: true);
        $filename = $invoiceService->filename($this->order);

        return [
            Attachment::fromData(fn (): string => $pdfBinary, $filename)
                ->withMime('application/pdf'),
        ];
    }
}
