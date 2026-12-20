<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Services\SettingsService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeoSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $baseUrl = rtrim((string) (config('app.url') ?: 'https://rmfashionhouse.com'), '/');
        $storeName = 'R M Fashion House';

        $settings = [
            // General SEO Settings
            [
                'key' => 'seo_title',
                'value' => "{$storeName} — Men's Denim, Jackets & Clothing in Bangladesh",
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'seo_description',
                'value' => "Shop men's multi-brand denim jeans (American Eagle, Woodland, Nostrum, Kingfisher, Tommy Jeans), chinos, hoodies & windbreakers in Bangladesh. Cash on Delivery & bKash available.",
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'seo_keywords',
                'value' => "R M Fashion House, men's fashion Bangladesh, denim jeans Bangladesh, American Eagle jeans BD, Woodland jeans BD, Nostrum denim, Kingfisher jeans, Tommy Jeans BD, winter hoodies BD, windbreaker jacket BD, mens clothing Khulna, online clothing store Bangladesh",
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'seo_author',
                'value' => $storeName,
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'seo_website_name',
                'value' => $storeName,
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'canonical_base_url',
                'value' => $baseUrl,
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'default_meta_robots',
                'value' => 'index, follow',
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'default_seo_image',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'favicon_url',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_general',
            ],

            // Homepage SEO Settings
            [
                'key' => 'homepage_seo_title',
                'value' => "{$storeName} — Multi-Brand Men's Denim & Winter Fashion BD",
                'type' => 'string',
                'group' => 'seo_homepage',
            ],
            [
                'key' => 'homepage_seo_description',
                'value' => 'Discover American Eagle, Woodland, Nostrum, Kingfisher & Tommy Jeans (Waist 30–40) plus hoodies, fleece tees & windbreakers. 100% colour guarantee on core denim & nationwide delivery from Khulna.',
                'type' => 'string',
                'group' => 'seo_homepage',
            ],
            [
                'key' => 'homepage_seo_keywords',
                'value' => "R M Fashion House, men's denim Bangladesh, jeans waist 30 to 40, men's winter hoodie BD, fleece t-shirt Bangladesh, windbreaker jacket BD, Khulna clothing store, COD bKash fashion",
                'type' => 'string',
                'group' => 'seo_homepage',
            ],
            [
                'key' => 'homepage_canonical_url',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_homepage',
            ],
            [
                'key' => 'homepage_og_image',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_homepage',
            ],
            [
                'key' => 'homepage_robots',
                'value' => 'index, follow',
                'type' => 'string',
                'group' => 'seo_homepage',
            ],

            // Social Media SEO Settings
            [
                'key' => 'facebook_url',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_social',
            ],
            [
                'key' => 'instagram_url',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_social',
            ],
            [
                'key' => 'youtube_url',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_social',
            ],
            [
                'key' => 'tiktok_url',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_social',
            ],
            [
                'key' => 'twitter_url',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_social',
            ],
            [
                'key' => 'default_og_title',
                'value' => "{$storeName} — Men's Fashion & Denim Store BD",
                'type' => 'string',
                'group' => 'seo_social',
            ],
            [
                'key' => 'default_og_description',
                'value' => "Quality men's denim jeans, chinos, joggers, windbreakers & hoodies with nationwide delivery across Bangladesh.",
                'type' => 'string',
                'group' => 'seo_social',
            ],
            [
                'key' => 'default_og_image',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_social',
            ],
            [
                'key' => 'twitter_card_type',
                'value' => 'summary_large_image',
                'type' => 'string',
                'group' => 'seo_social',
            ],

            // Robots.txt
            [
                'key' => 'robots_txt',
                'value' => "User-agent: *\nAllow: /\n\nDisallow: /admin\nDisallow: /cart\nDisallow: /checkout\nDisallow: /order/\nDisallow: /track\nDisallow: /search\n\nSitemap: {$baseUrl}/sitemap.xml",
                'type' => 'string',
                'group' => 'seo_robots',
            ],

            // Sitemap Settings
            [
                'key' => 'sitemap_enabled',
                'value' => '1',
                'type' => 'bool',
                'group' => 'seo_sitemap',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                $setting
            );
        }

        app(SettingsService::class)->clearCache();

        $this->command?->info('Seeded '.count($settings).' SEO settings.');
    }
}
