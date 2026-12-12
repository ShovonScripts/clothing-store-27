<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeoService
{
    public const CACHE_KEY = 'seo_settings';

    public function __construct(private readonly SettingsService $settingsService) {}

    /**
     * The settings are already cached by SettingsService, so this simply
     * returns the same payload and keeps the SEO layer free of a second cache.
     */
    public function getAll(): array
    {
        return $this->settingsService->getAll();
    }

    public function clearCache(): void
    {
        $this->settingsService->clearCache();
    }

    /**
     * Get SEO metadata for a page type.
     */
    public function getMetadata(string $pageType, ?array $context = []): array
    {
        $settings = $this->getAll();
        $siteName = $this->websiteName($settings);
        $baseUrl = $this->getCanonicalBaseUrl($settings);
        $isHomepage = $pageType === 'homepage';

        $title = $this->firstFilled($settings['seo_title'] ?? null) ?? $siteName;
        $description = $this->firstFilled($settings['seo_description'] ?? null)
            ?? $this->firstFilled($settings['store_description'] ?? null)
            ?? '';
        $keywords = (string) ($settings['seo_keywords'] ?? '');
        $author = (string) ($settings['seo_author'] ?? '');
        $robots = $this->firstFilled($settings['default_meta_robots'] ?? null) ?? 'index, follow';
        $ogImage = $this->firstFilled($settings['default_og_image'] ?? null)
            ?? $this->firstFilled($settings['default_seo_image'] ?? null)
            ?? '';

        if ($isHomepage) {
            $title = $this->firstFilled($settings['homepage_seo_title'] ?? null) ?? $title;
            $description = $this->firstFilled($settings['homepage_seo_description'] ?? null) ?? $description;
            $keywords = $this->firstFilled($settings['homepage_seo_keywords'] ?? null) ?? $keywords;
            $robots = $this->firstFilled($settings['homepage_robots'] ?? null) ?? $robots;
            $ogImage = $this->firstFilled($settings['homepage_og_image'] ?? null) ?? $ogImage;
            $canonicalUrl = $this->getHomepageCanonicalUrl($settings);
        } else {
            $canonicalUrl = $this->canonicalUrl(request()->path(), $settings);
        }

        $ogTitle = $this->firstFilled($settings['default_og_title'] ?? null) ?? $title;
        $ogDescription = $this->firstFilled($settings['default_og_description'] ?? null) ?? $description;
        $ogImageUrl = $this->resolveImageUrl($ogImage);

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'author' => $author,
            'canonical_url' => $canonicalUrl,
            'robots' => $robots,
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImageUrl,
            'og_url' => $canonicalUrl,
            'og_type' => 'website',
            'og_site_name' => $siteName,
            'twitter_card' => $this->firstFilled($settings['twitter_card_type'] ?? null) ?? 'summary_large_image',
            'twitter_title' => $ogTitle,
            'twitter_description' => $ogDescription,
            'twitter_image' => $ogImageUrl,
            'twitter_site' => $this->twitterHandle((string) ($settings['twitter_url'] ?? '')),
            'favicon_url' => $this->resolveImageUrl(
                $this->firstFilled($settings['favicon_url'] ?? null)
                    ?? $this->firstFilled($settings['store_favicon'] ?? null)
                    ?? ''
            ),
            'site_name' => $siteName,
            'social_links' => [
                'facebook' => (string) ($settings['facebook_url'] ?? ''),
                'instagram' => (string) ($settings['instagram_url'] ?? ''),
                'youtube' => (string) ($settings['youtube_url'] ?? ''),
                'tiktok' => (string) ($settings['tiktok_url'] ?? ''),
                'twitter' => (string) ($settings['twitter_url'] ?? ''),
            ],
        ];
    }

    /**
     * Get metadata for a product page. Product-level SEO always wins.
     */
    public function getProductMetadata($product): array
    {
        $base = $this->getMetadata('product');

        $productTitle = $this->firstFilled($product->meta_title ?? null);
        $title = $productTitle ?? $product->getDisplayNameAttribute().' - '.$base['title'];

        $description = $this->firstFilled($product->meta_description ?? null)
            ?? $this->firstFilled($product->short_description ?? null)
            ?? Str::limit(strip_tags((string) ($product->description ?? '')), 160);

        $canonicalUrl = $this->canonicalUrl('product/'.$product->slug);

        $base['title'] = $title;
        $base['description'] = $description;
        $base['canonical_url'] = $canonicalUrl;
        $base['og_url'] = $canonicalUrl;
        $base['og_title'] = $title;
        $base['og_description'] = $description !== '' ? $description : $base['og_description'];
        $base['twitter_title'] = $title;
        $base['twitter_description'] = $base['og_description'];
        $base['og_type'] = 'product';

        $productImage = $this->resolveImageUrl($product->getFirstImageUrl('large'));

        if ($productImage !== '') {
            $base['og_image'] = $productImage;
            $base['twitter_image'] = $productImage;
        }

        return $base;
    }

    /**
     * Get metadata for a category page. Category-level SEO wins when present.
     */
    public function getCategoryMetadata($category): array
    {
        $base = $this->getMetadata('category');

        $title = $this->firstFilled($category->meta_title ?? null)
            ?? $category->getDisplayNameAttribute().' - '.$base['title'];
        $description = $this->firstFilled($category->meta_description ?? null)
            ?? $this->firstFilled($category->description ?? null)
            ?? $base['description'];

        $canonicalUrl = $this->canonicalUrl('shop?category='.$category->slug);

        $base['title'] = $title;
        $base['description'] = $description;
        $base['canonical_url'] = $canonicalUrl;
        $base['og_url'] = $canonicalUrl;
        $base['og_title'] = $title;
        $base['og_description'] = $description;
        $base['twitter_title'] = $title;
        $base['twitter_description'] = $description;

        $categoryImage = $this->resolveImageUrl($category->image_path ?? null);

        if ($categoryImage !== '') {
            $base['og_image'] = $categoryImage;
            $base['twitter_image'] = $categoryImage;
        }

        return $base;
    }

    /**
     * Get metadata for a published static page.
     */
    public function getPageMetadata($page): array
    {
        $base = $this->getMetadata('page');

        $title = $this->firstFilled($page->meta_title ?? null)
            ?? $page->getDisplayTitleAttribute().' - '.$base['title'];
        $description = $this->firstFilled($page->meta_description ?? null)
            ?? Str::limit(strip_tags((string) ($page->body ?? '')), 160);

        $canonicalUrl = $this->canonicalUrl('page/'.$page->slug);

        $base['title'] = $title;
        $base['description'] = $description !== '' ? $description : $base['description'];
        $base['canonical_url'] = $canonicalUrl;
        $base['og_url'] = $canonicalUrl;
        $base['og_title'] = $title;
        $base['og_description'] = $base['description'];
        $base['twitter_title'] = $title;
        $base['twitter_description'] = $base['description'];

        return $base;
    }

    public function getShopMetadata(): array
    {
        $base = $this->getMetadata('shop');
        $base['title'] = __('Shop').' - '.$base['title'];
        $base['canonical_url'] = $this->canonicalUrl('shop');
        $base['og_url'] = $base['canonical_url'];

        return $base;
    }

    public function getCategoriesMetadata(): array
    {
        $base = $this->getMetadata('categories');
        $base['title'] = __('All Categories').' - '.$base['title'];
        $base['canonical_url'] = $this->canonicalUrl('categories');
        $base['og_url'] = $base['canonical_url'];

        return $base;
    }

    public function getSearchMetadata(string $query = ''): array
    {
        $base = $this->getMetadata('search');
        $label = trim($query) !== '' ? __('Search').': '.trim($query) : __('Search');
        $base['title'] = $label.' - '.$base['title'];
        $base['canonical_url'] = $this->canonicalUrl('search');
        $base['og_url'] = $base['canonical_url'];
        $base['robots'] = 'noindex, follow';

        return $base;
    }

    public function getOfferLandingMetadata(\App\Models\OfferLandingPage $landing): array
    {
        $base = $this->getMetadata('offer_landing');

        $title = $this->firstFilled($landing->meta_title)
            ?? $this->firstFilled($landing->headline)
            ?? $landing->getTargetDisplayName().' - '.$base['title'];

        $description = $this->firstFilled($landing->meta_description)
            ?? $this->firstFilled($landing->description)
            ?? Str::limit(strip_tags((string) ($landing->promo_content ?? '')), 160);

        $canonicalUrl = $this->canonicalUrl('offers');

        $base['title'] = $title;
        $base['description'] = $description !== '' ? $description : $base['description'];
        $base['keywords'] = $this->firstFilled($landing->meta_keywords) ?? $base['keywords'];
        $base['canonical_url'] = $canonicalUrl;
        $base['og_url'] = $canonicalUrl;
        $base['og_title'] = $title;
        $base['og_description'] = $base['description'];
        $base['twitter_title'] = $title;
        $base['twitter_description'] = $base['description'];
        $base['og_type'] = 'product';

        $ogImage = $this->resolveImageUrl($landing->getOgImageUrl());
        if ($ogImage !== '') {
            $base['og_image'] = $ogImage;
            $base['twitter_image'] = $ogImage;
        }

        return $base;
    }

    public function websiteName(?array $settings = null): string
    {
        $settings ??= $this->getAll();

        return $this->firstFilled($settings['seo_website_name'] ?? null)
            ?? $this->firstFilled($settings['store_name'] ?? null)
            ?? config('store.name');
    }

    public function getCanonicalBaseUrl(?array $settings = null): string
    {
        $settings ??= $this->getAll();
        $baseUrl = $this->firstFilled($settings['canonical_base_url'] ?? null)
            ?? (string) config('app.url');

        return rtrim($baseUrl, '/');
    }

    public function getHomepageCanonicalUrl(?array $settings = null): string
    {
        $settings ??= $this->getAll();

        return $this->firstFilled($settings['homepage_canonical_url'] ?? null)
            ?? $this->getCanonicalBaseUrl($settings);
    }

    public function canonicalUrl(string $path = '', ?array $settings = null): string
    {
        $baseUrl = $this->getCanonicalBaseUrl($settings);

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $path = trim($path, '/');

        return $path === '' ? $baseUrl : $baseUrl.'/'.$path;
    }

    /**
     * Get the current robots.txt content, falling back to the dynamic template.
     */
    public function getRobotsTxt(): string
    {
        $settings = $this->getAll();
        $content = (string) ($settings['robots_txt'] ?? '');

        if (trim($content) === '') {
            return $this->defaultRobotsTemplate();
        }

        $content = html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $content = $this->normaliseRobotsTxt($content);

        return $content;
    }

    /**
     * Build the default robots.txt template using the configured site URL.
     */
    public function defaultRobotsTemplate(): string
    {
        $baseUrl = $this->getCanonicalBaseUrl();

        return "User-agent: *\n"
            ."Allow: /\n"
            ."Disallow: /admin/\n"
            ."Disallow: /cart\n"
            ."Disallow: /checkout\n"
            ."Disallow: /order/\n"
            ."Disallow: /track\n\n"
            ."Sitemap: {$baseUrl}/sitemap.xml\n";
    }

    public function isSitemapEnabled(): bool
    {
        $settings = $this->getAll();

        return (bool) ($settings['sitemap_enabled'] ?? true);
    }

    /**
     * Ensure robots.txt is plain text and contains a sitemap reference.
     */
    public function normaliseRobotsTxt(string $content, ?string $baseUrl = null): string
    {
        $content = str_replace(["\r\n", "\r"], "\n", trim($content));

        if (! preg_match('/^Sitemap\s*:/mi', $content)) {
            $baseUrl = rtrim($baseUrl ?? $this->getCanonicalBaseUrl(), '/');
            $content .= "\n\nSitemap: ".$baseUrl.'/sitemap.xml';
        }

        return $content."\n";
    }

    public function resolveImageUrl(?string $path): string
    {
        $path = $this->firstFilled($path);

        if ($path === null) {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, '/')) {
            return $this->getCanonicalBaseUrl().$path;
        }

        return Storage::disk('public')->url($path);
    }

    private function twitterHandle(string $url): string
    {
        $url = trim($url);

        if ($url === '') {
            return '';
        }

        $path = (string) parse_url($url, PHP_URL_PATH);
        $handle = trim(explode('/', trim($path, '/'))[0] ?? '', '@/');

        return $handle !== '' ? '@'.$handle : '';
    }

    private function firstFilled(mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
