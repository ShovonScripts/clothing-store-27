<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class SettingsService
{
    public const CACHE_KEY = 'store_settings';

    public const CACHE_TTL = 3600; // 1 hour

    protected static array $staticCache = [];

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->getAll();

        return $settings[$key] ?? $default;
    }

    public function getAll(): array
    {
        if (! empty(self::$staticCache)) {
            return self::$staticCache;
        }

        return self::$staticCache = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return DB::table('settings')
                ->select('key', 'value', 'type')
                ->get()
                ->mapWithKeys(function ($setting) {
                    $castValue = $this->castValue($setting->value, $setting->type ?? 'string');

                    return [$setting->key => $castValue];
                })
                ->toArray();
        });
    }

    public static function clearStaticCache(): void
    {
        self::$staticCache = [];
    }

    public function set(string $key, mixed $value, string $type = 'string', string $group = 'general'): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => $key],
            [
                'value' => $this->serializeValue($value, $type),
                'type' => $type,
                'group' => $group,
            ]
        );

        $this->clearCache();
    }

    public function forget(string $key): void
    {
        DB::table('settings')->where('key', $key)->delete();
        $this->clearCache();
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        self::clearStaticCache();
    }

    private function castValue(mixed $value, string $type): mixed
    {
        return match ($type) {
            'int' => (int) $value,
            'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($value, true),
            'encrypted' => $this->decryptValue($value),
            default => $value,
        };
    }

    private function serializeValue(mixed $value, string $type): string
    {
        return match ($type) {
            'json' => json_encode($value),
            'bool' => $value ? '1' : '0',
            'encrypted' => filled($value) ? Crypt::encryptString((string) $value) : '',
            default => (string) $value,
        };
    }

    private function decryptValue(mixed $value): string
    {
        if (! filled($value)) {
            return '';
        }

        try {
            return Crypt::decryptString((string) $value);
        } catch (DecryptException) {
            return (string) $value;
        }
    }

    // Typed getters for common settings
    public function storeName(): string
    {
        return $this->get('store_name', config('store.name'));
    }

    public function storePhone(): string
    {
        return $this->get('store_phone', '01XXXXXXXXX');
    }

    public function whatsappNumber(): string
    {
        return $this->get('whatsapp_number', '');
    }

    public function bkashNumber(): string
    {
        return $this->get('bkash_number', '');
    }

    public function isBkashNumberValid(): bool
    {
        $number = $this->bkashNumber();
        if (empty($number)) {
            return false;
        }

        // Must be valid BD mobile: 01[3-9]XXXXXXXX (11 digits starting with 013-019) or 01[0-9]XXXXXXXX for all operators
        return preg_match('/^01[3-9]\d{8}$/', $number) === 1 || preg_match('/^01[0-2]\d{8}$/', $number) === 1;
    }

    public function isBkashConfigured(): bool
    {
        return $this->bkashEnabled() && $this->isBkashNumberValid();
    }

    public function bkashInstructions(string $locale = 'en'): string
    {
        return $this->get("bkash_instructions_{$locale}", '');
    }

    public function bkashVerifyHours(): int
    {
        return $this->get('bkash_verify_hours', 24);
    }

    public function codEnabled(): bool
    {
        return $this->get('cod_enabled', true);
    }

    public function bkashEnabled(): bool
    {
        return $this->get('bkash_enabled', true);
    }

    public function deliveryInsideDhaka(): int
    {
        return (int) $this->get('delivery_inside_dhaka', 70);
    }

    public function deliveryInsideKhulna(): int
    {
        return (int) $this->get('delivery_inside_khulna', 70);
    }

    public function deliveryOutsideDhaka(): int
    {
        return (int) $this->get('delivery_outside_dhaka', 130);
    }

    public function freeDeliveryOver(): int
    {
        return (int) $this->get('free_delivery_over', 0);
    }

    public function lowStockThreshold(): int
    {
        return (int) $this->get('low_stock_threshold', 5);
    }

    public function maxPendingOrdersPerPhonePerDay(): int
    {
        return (int) $this->get('max_pending_orders_per_phone_per_day', 3);
    }

    public function minOrderAmount(): int
    {
        return (int) $this->get('min_order_amount', 0);
    }

    public function announcementText(): string
    {
        return (string) $this->get('announcement_text', '');
    }

    public function announcementEnabled(): bool
    {
        return (bool) $this->get('announcement_enabled', false);
    }

    public function announcementLink(): string
    {
        return (string) $this->get('announcement_link', '');
    }

    public function announcementSpeed(): string
    {
        return (string) $this->get('announcement_speed', 'normal');
    }

    public function metaPixelId(): string
    {
        return $this->get('meta_pixel_id', '');
    }

    public function invoiceFooterNote(): string
    {
        return (string) $this->get('invoice_footer_note', '');
    }

    public function invoicePrefix(): string
    {
        return (string) $this->get('invoice_prefix', 'INV-');
    }

    public function invoicePaperSize(): string
    {
        return (string) $this->get('invoice_paper_size', 'A4');
    }

    public function invoiceShowLogo(): bool
    {
        return (bool) $this->get('invoice_show_logo', true);
    }

    public function invoiceShowPaymentDetails(): bool
    {
        return (bool) $this->get('invoice_show_payment_details', true);
    }

    public function invoiceAutoEmailOn(): string
    {
        return (string) $this->get('invoice_auto_email_on', 'placed');
    }

    public function invoiceTerms(): string
    {
        return (string) $this->get('invoice_terms', '');
    }

    public function mailEnabled(): bool
    {
        return (bool) $this->get('mail_enabled', true);
    }

    public function mailDriver(): string
    {
        $driver = (string) $this->get('mail_driver', '');

        return $driver !== '' ? $driver : (string) config('mail.default', 'log');
    }

    public function mailHost(): string
    {
        $host = (string) $this->get('mail_host', '');

        return $host !== '' ? $host : (string) config('mail.mailers.smtp.host', '');
    }

    public function mailPort(): int
    {
        $port = $this->get('mail_port');

        return filled($port) ? (int) $port : (int) config('mail.mailers.smtp.port', 587);
    }

    public function mailEncryption(): string
    {
        return (string) $this->get('mail_encryption', 'tls');
    }

    public function mailUsername(): string
    {
        $username = (string) $this->get('mail_username', '');

        return $username !== '' ? $username : (string) config('mail.mailers.smtp.username', '');
    }

    public function mailPassword(): string
    {
        $password = (string) $this->get('mail_password', '');

        return $password !== '' ? $password : (string) config('mail.mailers.smtp.password', '');
    }

    public function mailFromAddress(): string
    {
        $address = (string) $this->get('mail_from_address', '');
        if ($address !== '') {
            return $address;
        }

        $storeEmail = (string) $this->get('store_email', '');
        if ($storeEmail !== '' && filter_var($storeEmail, FILTER_VALIDATE_EMAIL)) {
            return $storeEmail;
        }

        return (string) config('mail.from.address', 'hello@example.com');
    }

    public function mailFromName(): string
    {
        $name = (string) $this->get('mail_from_name', '');

        return $name !== '' ? $name : $this->storeName();
    }

    public function mailReplyTo(): string
    {
        return (string) $this->get('mail_reply_to', '');
    }

    public function maintenanceOrdersPaused(): bool
    {
        return $this->get('maintenance_orders_paused', false);
    }

    // SEO Settings - General
    public function seoTitle(): string
    {
        return $this->get('seo_title', '');
    }

    public function seoDescription(): string
    {
        return $this->get('seo_description', '');
    }

    public function seoKeywords(): string
    {
        return $this->get('seo_keywords', '');
    }

    public function seoAuthor(): string
    {
        return $this->get('seo_author', '');
    }

    public function seoWebsiteName(): string
    {
        return $this->get('seo_website_name', '');
    }

    public function canonicalBaseUrl(): string
    {
        return $this->get('canonical_base_url', config('app.url'));
    }

    public function defaultMetaRobots(): string
    {
        return $this->get('default_meta_robots', 'index, follow');
    }

    public function defaultSeoImage(): string
    {
        return $this->get('default_seo_image', '');
    }

    public function faviconUrl(): string
    {
        return $this->get('favicon_url', '');
    }

    // SEO Settings - Homepage
    public function homepageSeoTitle(): string
    {
        return $this->get('homepage_seo_title', '');
    }

    public function homepageSeoDescription(): string
    {
        return $this->get('homepage_seo_description', '');
    }

    public function homepageSeoKeywords(): string
    {
        return $this->get('homepage_seo_keywords', '');
    }

    public function homepageCanonicalUrl(): string
    {
        return $this->get('homepage_canonical_url', '');
    }

    public function homepageOgImage(): string
    {
        return $this->get('homepage_og_image', '');
    }

    public function homepageRobots(): string
    {
        return $this->get('homepage_robots', 'index, follow');
    }

    // SEO Settings - Social Media
    public function facebookUrl(): string
    {
        return $this->get('facebook_url', '');
    }

    public function instagramUrl(): string
    {
        return $this->get('instagram_url', '');
    }

    public function youtubeUrl(): string
    {
        return $this->get('youtube_url', '');
    }

    public function tiktokUrl(): string
    {
        return $this->get('tiktok_url', '');
    }

    public function twitterUrl(): string
    {
        return $this->get('twitter_url', '');
    }

    public function defaultOgTitle(): string
    {
        return $this->get('default_og_title', '');
    }

    public function defaultOgDescription(): string
    {
        return $this->get('default_og_description', '');
    }

    public function defaultOgImage(): string
    {
        return $this->get('default_og_image', '');
    }

    public function twitterCardType(): string
    {
        return $this->get('twitter_card_type', 'summary_large_image');
    }

    // SEO Settings - Robots.txt
    public function robotsTxt(): string
    {
        return $this->get('robots_txt', '');
    }

    // SEO Settings - Sitemap
    public function sitemapEnabled(): bool
    {
        return $this->get('sitemap_enabled', true);
    }

    /**
     * @return array<int, array{label: string, url: string, open_in_new_tab: bool, is_active: bool}>
     */
    public function headerMenu(): array
    {
        return $this->menuItems('header_menu');
    }

    /**
     * @return array<int, array{label: string, url: string, open_in_new_tab: bool, is_active: bool}>
     */
    public function footerMenu(): array
    {
        return $this->menuItems('footer_menu');
    }

    /**
     * @return array<int, array{label: string, url: string, open_in_new_tab: bool, is_active: bool}>
     */
    private function menuItems(string $key): array
    {
        $items = $this->get($key, []);
        if (! is_array($items)) {
            return [];
        }

        return collect($items)
            ->filter(fn ($item): bool => is_array($item)
                && filled($item['label'] ?? null)
                && filled($item['url'] ?? null)
                && (bool) ($item['is_active'] ?? true))
            ->map(fn (array $item): array => [
                'label' => trim((string) $item['label']),
                'url' => trim((string) $item['url']),
                'open_in_new_tab' => (bool) ($item['open_in_new_tab'] ?? false),
                'is_active' => true,
            ])
            ->values()
            ->all();
    }
}
