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
        $settings = [
            // General SEO Settings
            [
                'key' => 'seo_title',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'seo_description',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'seo_keywords',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'seo_author',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'seo_website_name',
                'value' => config('store.name'),
                'type' => 'string',
                'group' => 'seo_general',
            ],
            [
                'key' => 'canonical_base_url',
                'value' => config('app.url'),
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
                'value' => '',
                'type' => 'string',
                'group' => 'seo_homepage',
            ],
            [
                'key' => 'homepage_seo_description',
                'value' => '',
                'type' => 'string',
                'group' => 'seo_homepage',
            ],
            [
                'key' => 'homepage_seo_keywords',
                'value' => '',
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
                'value' => '',
                'type' => 'string',
                'group' => 'seo_social',
            ],
            [
                'key' => 'default_og_description',
                'value' => '',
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
                'value' => "User-agent: *\nAllow: /\n\nDisallow: /admin\nDisallow: /cart\nDisallow: /checkout\nDisallow: /order/\nDisallow: /track\n\nSitemap: ".config('app.url').'/sitemap.xml',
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
