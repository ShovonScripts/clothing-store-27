<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Mail;

class MailConfigService
{
    public function __construct(
        protected SettingsService $settings,
    ) {}

    /**
     * Apply runtime mail / SMTP configuration from SettingsService (with .env fallback).
     *
     * @param  array<string, mixed>  $overrides
     */
    public function apply(array $overrides = [], bool $forceInTests = false): void
    {
        $fromAddress = (string) ($overrides['mail_from_address'] ?? $this->settings->mailFromAddress());
        $fromName = (string) ($overrides['mail_from_name'] ?? $this->settings->mailFromName());

        if (filled($fromAddress)) {
            config(['mail.from.address' => $fromAddress]);
        }

        if (filled($fromName)) {
            config(['mail.from.name' => $fromName]);
        }

        // Preserve 'array' / Mail::fake() mailer during automated tests unless explicitly testing config application.
        if (app()->environment('testing') && config('mail.default') === 'array' && ! $forceInTests) {
            return;
        }

        $driver = (string) ($overrides['mail_driver'] ?? $this->settings->mailDriver());
        $host = (string) ($overrides['mail_host'] ?? $this->settings->mailHost());
        $port = (int) ($overrides['mail_port'] ?? $this->settings->mailPort());
        $encryption = (string) ($overrides['mail_encryption'] ?? $this->settings->mailEncryption());
        $username = (string) ($overrides['mail_username'] ?? $this->settings->mailUsername());
        $password = filled($overrides['mail_password'] ?? null)
            ? (string) $overrides['mail_password']
            : $this->settings->mailPassword();

        if ($driver === 'smtp' && $host !== '') {
            $scheme = match ($encryption) {
                'ssl' => 'smtps',
                default => 'smtp',
            };

            $smtpConfig = [
                'transport' => 'smtp',
                'scheme' => $scheme,
                'host' => $host,
                'port' => $port > 0 ? $port : ($encryption === 'ssl' ? 465 : 587),
                'username' => $username !== '' ? $username : null,
                'password' => $password !== '' ? $password : null,
                'timeout' => 15,
                'local_domain' => config('mail.mailers.smtp.local_domain'),
            ];

            if ($encryption === 'none') {
                $smtpConfig['auto_tls'] = false;
            }

            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp' => $smtpConfig,
            ]);
        } elseif (in_array($driver, ['log', 'sendmail', 'array'], true)) {
            config(['mail.default' => $driver]);
        }

        Mail::purge();
    }

    /**
     * Determine whether SMTP/mail delivery is configured and enabled.
     */
    public function isConfiguredForDelivery(): bool
    {
        if (! $this->settings->mailEnabled()) {
            return false;
        }

        $driver = $this->settings->mailDriver();
        if ($driver === 'smtp') {
            return filled($this->settings->mailHost());
        }

        return in_array($driver, ['sendmail', 'log', 'array'], true);
    }

    /**
     * Send a test email synchronously using saved settings (plus optional unsaved form overrides).
     *
     * @param  array<string, mixed>  $overrides
     */
    public function sendTestEmail(string $recipientEmail, array $overrides = []): void
    {
        $this->apply($overrides);

        $storeName = $this->settings->storeName();
        $driver = config('mail.default');
        $host = config('mail.mailers.smtp.host');
        $port = config('mail.mailers.smtp.port');
        $scheme = config('mail.mailers.smtp.scheme');
        $replyTo = (string) ($overrides['mail_reply_to'] ?? $this->settings->mailReplyTo());

        Mail::raw(
            "Hello!\n\nThis is a test email from {$storeName}.\n\nMailer: {$driver}\nSMTP Host: {$host}:{$port} ({$scheme})\nSent at: ".now()->toDateTimeString()."\n\nIf you received this email, your SMTP configuration is working properly and customer PDF invoices are ready to be delivered.",
            function ($message) use ($recipientEmail, $storeName, $replyTo) {
                $message->to($recipientEmail)
                    ->subject("[{$storeName}] SMTP Test Email");

                if (filled($replyTo) && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                    $message->replyTo($replyTo, $storeName);
                }
            }
        );
    }
}
