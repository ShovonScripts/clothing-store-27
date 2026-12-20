<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Services\SettingsService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'store_name', 'value' => 'R M Fashion House', 'type' => 'string', 'group' => 'store'],
            ['key' => 'store_phone', 'value' => '+880 1713-993667', 'type' => 'string', 'group' => 'store'],
            ['key' => 'store_email', 'value' => 'shop@rmfashionhouse.com', 'type' => 'string', 'group' => 'store'],
            ['key' => 'store_website', 'value' => 'https://rmfashionhouse.com', 'type' => 'string', 'group' => 'store'],
            ['key' => 'store_description', 'value' => '', 'type' => 'string', 'group' => 'store'],
            ['key' => 'store_logo', 'value' => '', 'type' => 'string', 'group' => 'branding'],
            ['key' => 'store_favicon', 'value' => '', 'type' => 'string', 'group' => 'branding'],
            ['key' => 'whatsapp_number', 'value' => '+880 1713-993667', 'type' => 'string', 'group' => 'store'],
            ['key' => 'whatsapp_api_number', 'value' => '8801713993667', 'type' => 'string', 'group' => 'store'],
            ['key' => 'facebook_url', 'value' => '', 'type' => 'string', 'group' => 'store'],
            ['key' => 'instagram_url', 'value' => '', 'type' => 'string', 'group' => 'store'],
            ['key' => 'tiktok_url', 'value' => '', 'type' => 'string', 'group' => 'store'],
            ['key' => 'messenger_url', 'value' => '', 'type' => 'string', 'group' => 'store'],
            ['key' => 'store_address', 'value' => "Opposite Pother Bazar Clinic\nDighalia Road, Pother Bazar\nUpazila: Dighalia, District: Khulna-9220", 'type' => 'string', 'group' => 'store'],
            ['key' => 'bkash_number', 'value' => '01713993667', 'type' => 'string', 'group' => 'payments'],
            ['key' => 'bkash_instructions_bn', 'value' => 'বিকাশ পেমেন্টের জন্য 01713993667 নম্বরে Send Money করুন। তারপর TrxID এবং প্রেরক নম্বর দিন।', 'type' => 'string', 'group' => 'payments'],
            ['key' => 'bkash_instructions_en', 'value' => 'Send money to 01713993667 via bKash. Then enter TrxID and sender number.', 'type' => 'string', 'group' => 'payments'],
            ['key' => 'bkash_verify_hours', 'value' => '24', 'type' => 'int', 'group' => 'payments'],
            ['key' => 'cod_enabled', 'value' => '1', 'type' => 'bool', 'group' => 'payments'],
            ['key' => 'bkash_enabled', 'value' => '1', 'type' => 'bool', 'group' => 'payments'],
            ['key' => 'delivery_inside_dhaka', 'value' => '70', 'type' => 'int', 'group' => 'delivery'],
            ['key' => 'delivery_inside_khulna', 'value' => '70', 'type' => 'int', 'group' => 'delivery'],
            ['key' => 'delivery_outside_dhaka', 'value' => '130', 'type' => 'int', 'group' => 'delivery'],
            ['key' => 'free_delivery_over', 'value' => '500000', 'type' => 'int', 'group' => 'delivery'],
            ['key' => 'low_stock_threshold', 'value' => '5', 'type' => 'int', 'group' => 'inventory'],
            ['key' => 'max_pending_orders_per_phone_per_day', 'value' => '3', 'type' => 'int', 'group' => 'security'],
            ['key' => 'min_order_amount', 'value' => '0', 'type' => 'int', 'group' => 'orders'],
            ['key' => 'announcement_text', 'value' => '', 'type' => 'string', 'group' => 'marketing'],
            ['key' => 'announcement_enabled', 'value' => '0', 'type' => 'bool', 'group' => 'marketing'],
            ['key' => 'announcement_link', 'value' => '', 'type' => 'string', 'group' => 'marketing'],
            ['key' => 'announcement_speed', 'value' => 'normal', 'type' => 'string', 'group' => 'marketing'],
            ['key' => 'meta_pixel_id', 'value' => '', 'type' => 'string', 'group' => 'marketing'],
            ['key' => 'pixel_purchase_on', 'value' => 'approved', 'type' => 'string', 'group' => 'marketing'],
            ['key' => 'invoice_footer_note', 'value' => 'Thank you for shopping with us!', 'type' => 'string', 'group' => 'invoice'],
            ['key' => 'invoice_prefix', 'value' => 'INV-', 'type' => 'string', 'group' => 'invoice'],
            ['key' => 'invoice_paper_size', 'value' => 'A4', 'type' => 'string', 'group' => 'invoice'],
            ['key' => 'invoice_show_logo', 'value' => '1', 'type' => 'bool', 'group' => 'invoice'],
            ['key' => 'invoice_show_payment_details', 'value' => '1', 'type' => 'bool', 'group' => 'invoice'],
            ['key' => 'invoice_auto_email_on', 'value' => 'placed', 'type' => 'string', 'group' => 'invoice'],
            ['key' => 'invoice_terms', 'value' => 'Items may be exchanged within 7 days of delivery if unworn and with original tags intact.', 'type' => 'string', 'group' => 'invoice'],
            ['key' => 'mail_enabled', 'value' => '1', 'type' => 'bool', 'group' => 'mail'],
            ['key' => 'mail_driver', 'value' => '', 'type' => 'string', 'group' => 'mail'],
            ['key' => 'mail_host', 'value' => '', 'type' => 'string', 'group' => 'mail'],
            ['key' => 'mail_port', 'value' => '587', 'type' => 'int', 'group' => 'mail'],
            ['key' => 'mail_encryption', 'value' => 'tls', 'type' => 'string', 'group' => 'mail'],
            ['key' => 'mail_username', 'value' => '', 'type' => 'string', 'group' => 'mail'],
            ['key' => 'mail_password', 'value' => '', 'type' => 'encrypted', 'group' => 'mail'],
            ['key' => 'mail_from_address', 'value' => '', 'type' => 'string', 'group' => 'mail'],
            ['key' => 'mail_from_name', 'value' => '', 'type' => 'string', 'group' => 'mail'],
            ['key' => 'mail_reply_to', 'value' => '', 'type' => 'string', 'group' => 'mail'],
            ['key' => 'maintenance_orders_paused', 'value' => '0', 'type' => 'bool', 'group' => 'maintenance'],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                $setting
            );
        }

        app(SettingsService::class)->clearCache();
    }
}
