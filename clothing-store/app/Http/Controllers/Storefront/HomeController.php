<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Services\SettingsService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $homeBanners = Banner::active()
            ->whereIn('placement', ['home_primary', 'home_support_1', 'home_support_2', 'home_mid', 'home_bottom', 'hero'])
            ->orderBy('sort_order')
            ->get()
            ->groupBy('placement');

        $midBanner = $homeBanners->get('home_mid')?->first();
        $bottomBanner = $homeBanners->get('home_bottom')?->first();

        // Keep existing hero campaigns visible until an admin assigns a new main banner.
        $primaryBanner = $homeBanners->get('home_primary')?->first()
            ?? $homeBanners->get('hero')?->first();
        $supportBanners = collect([
            $homeBanners->get('home_support_1')?->first(),
            $homeBanners->get('home_support_2')?->first(),
        ])->filter();

        // Keep the new layout polished from day one; each fallback is replaced by its admin slot.
        $primaryBanner ??= new Banner([
            'title' => __("Multi-Brand Men's Denim & Winter Edit"),
            'subtitle' => __('American Eagle, Woodland, Nostrum & Kingfisher denim alongside winter layers — delivered nationwide across Bangladesh.'),
            'button_text' => __('Shop the collection'),
            'button_link' => route('shop'),
        ]);
        $primaryBanner->setAttribute('fallback_style', 'primary');

        $supportBanners = collect([
            $supportBanners->get(0) ?? new Banner([
                'title' => __('Signature denim collection'),
                'subtitle' => __('Waist 30–40 · 100% colour guarantee · 6-month guarantee.'),
                'button_text' => __('Shop jeans'),
                'button_link' => route('shop', ['category' => 'jeans']),
            ]),
            $supportBanners->get(1) ?? new Banner([
                'title' => __('Winter essentials'),
                'subtitle' => __('Windbreakers, hoodies & fleece tees — up to 52% off.'),
                'button_text' => __('See new arrivals'),
                'button_link' => route('shop').'?sort=newest',
            ]),
        ]);
        $supportBanners->each(fn (Banner $banner, int $index) => $banner->setAttribute('fallback_style', 'support-'.($index + 1)));

        $categories = Category::where('is_active', true)
            ->where('show_on_home', true)
            ->whereNull('parent_id')
            ->with('activeChildren')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->with(['category', 'media', 'variants.color'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        $newProducts = Product::where('is_active', true)
            ->where('is_new', true)
            ->whereNotIn('id', $featuredProducts->modelKeys())
            ->with(['category', 'media', 'variants.color'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        $freeDeliveryOver = app(SettingsService::class)->freeDeliveryOver();

        return view('storefront.home', compact('primaryBanner', 'supportBanners', 'midBanner', 'bottomBanner', 'categories', 'featuredProducts', 'newProducts', 'freeDeliveryOver'));
    }
}
