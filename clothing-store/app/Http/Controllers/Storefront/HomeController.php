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
            ->whereIn('placement', ['home_primary', 'home_support_1', 'home_support_2', 'hero'])
            ->orderBy('sort_order')
            ->get()
            ->groupBy('placement');

        // Keep existing hero campaigns visible until an admin assigns a new main banner.
        $primaryBanner = $homeBanners->get('home_primary')?->first()
            ?? $homeBanners->get('hero')?->first();
        $supportBanners = collect([
            $homeBanners->get('home_support_1')?->first(),
            $homeBanners->get('home_support_2')?->first(),
        ])->filter();

        // Keep the new layout polished from day one; each fallback is replaced by its admin slot.
        $primaryBanner ??= new Banner([
            'title' => __('Made for the way you move'),
            'subtitle' => __('Easy fits and everyday pieces, made to wear on repeat.'),
            'button_text' => __('Shop the collection'),
            'button_link' => route('shop'),
        ]);
        $primaryBanner->setAttribute('fallback_style', 'primary');

        $supportBanners = collect([
            $supportBanners->get(0) ?? new Banner([
                'title' => __('The everyday edit'),
                'subtitle' => __('The pieces your week is built around.'),
                'button_text' => __('Shop essentials'),
                'button_link' => route('shop'),
            ]),
            $supportBanners->get(1) ?? new Banner([
                'title' => __('Fresh fits, just in'),
                'subtitle' => __('Meet your next favorite.'),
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

        return view('storefront.home', compact('primaryBanner', 'supportBanners', 'categories', 'featuredProducts', 'newProducts', 'freeDeliveryOver'));
    }
}
