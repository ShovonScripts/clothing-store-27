<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Services\SeoService;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function index(SeoService $seoService): Response
    {
        if (! $seoService->isSitemapEnabled()) {
            return response('Sitemap disabled', 404)
                ->header('Content-Type', 'text/plain; charset=utf-8');
        }

        $baseUrl = $seoService->getCanonicalBaseUrl();
        $urls = [];

        $addUrl = function (string $loc, ?Carbon $lastmod, string $changefreq, string $priority) use (&$urls): void {
            if ($loc === '' || isset($urls[$loc])) {
                return;
            }

            $urls[$loc] = [
                'loc' => $loc,
                'lastmod' => $lastmod?->format('Y-m-d'),
                'changefreq' => $changefreq,
                'priority' => $priority,
            ];
        };

        $addUrl($seoService->getHomepageCanonicalUrl(), now(), 'daily', '1.0');

        Page::query()
            ->where('is_active', true)
            ->get(['slug', 'updated_at'])
            ->each(function (Page $page) use ($addUrl, $baseUrl): void {
                $addUrl($baseUrl.'/page/'.$page->slug, $page->updated_at, 'monthly', '0.7');
            });

        Category::query()
            ->where('is_active', true)
            ->get(['slug', 'updated_at'])
            ->each(function (Category $category) use ($addUrl, $baseUrl): void {
                $addUrl($baseUrl.'/shop?category='.$category->slug, $category->updated_at, 'weekly', '0.9');
            });

        Product::query()
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->get(['slug', 'updated_at'])
            ->each(function (Product $product) use ($addUrl, $baseUrl): void {
                $addUrl($baseUrl.'/product/'.$product->slug, $product->updated_at, 'weekly', '0.8');
            });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.$this->escape($url['loc']).'</loc>'."\n";

            if ($url['lastmod']) {
                $xml .= '    <lastmod>'.$url['lastmod'].'</lastmod>'."\n";
            }

            $xml .= '    <changefreq>'.$url['changefreq'].'</changefreq>'."\n";
            $xml .= '    <priority>'.$url['priority'].'</priority>'."\n";
            $xml .= '  </url>'."\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
