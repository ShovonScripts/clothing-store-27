<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Combo;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(Request $request): View
    {
        $query = Offer::query()
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function ($q) {
                $q->whereNull('promo_starts_at')
                    ->orWhere('promo_starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('promo_ends_at')
                    ->orWhere('promo_ends_at', '>=', now());
            })
            ->with(['category', 'media', 'combo'])
            ->orderBy('sort_order')
            ->orderBy('published_at', 'desc');

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by type (combo vs product)
        if ($request->filled('type')) {
            if ($request->type === 'combo') {
                $query->where('is_combo', true);
            } elseif ($request->type === 'product') {
                $query->where('is_combo', false);
            }
        }

        // Filter by featured
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('name_bn', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort
        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'newest' => $query->latest('published_at'),
            'oldest' => $query->oldest('published_at'),
            'price_asc' => $query->orderBy('offer_price', 'asc'),
            'price_desc' => $query->orderBy('offer_price', 'desc'),
            'popular' => $query->orderBy('views', 'desc'),
            default => $query->latest('published_at'),
        };

        $offers = $query->paginate(12)->withQueryString();

        // Get categories for filter sidebar
        $categories = Category::active()->root()->with('activeChildren')->orderBy('sort_order')->get();

        return view('storefront.offers.index', [
            'offers' => $offers,
            'categories' => $categories,
            'sort' => $sort,
        ]);
    }

    public function show(Offer $offer): View
    {
        // Check if offer is accessible
        if (! $offer->is_active || $offer->published_at > now()) {
            abort(404);
        }

        // Check promo period
        if ($offer->promo_starts_at && $offer->promo_starts_at > now()) {
            abort(404);
        }
        if ($offer->promo_ends_at && $offer->promo_ends_at < now()) {
            abort(404);
        }

        $offer->load(['category', 'media', 'combo', 'combo.items.product', 'combo.items.variant']);

        // Increment views
        $offer->increment('views');

        // Get related offers
        $relatedOffers = Offer::active()
            ->where('id', '!=', $offer->id)
            ->where('category_id', $offer->category_id)
            ->with('media')
            ->limit(4)
            ->get();

        return view('storefront.offers.show', [
            'offer' => $offer,
            'relatedOffers' => $relatedOffers,
        ]);
    }

    public function comboShow(Combo $combo): View
    {
        // Check if combo is accessible
        if (! $combo->is_active) {
            abort(404);
        }

        if ($combo->promo_starts_at && $combo->promo_starts_at > now()) {
            abort(404);
        }
        if ($combo->promo_ends_at && $combo->promo_ends_at < now()) {
            abort(404);
        }

        $combo->load(['offer', 'media', 'items.product', 'items.variant', 'items.product.media']);

        // Increment views
        $combo->increment('views');

        // Get related combos
        $relatedCombos = Combo::active()
            ->where('id', '!=', $combo->id)
            ->with('media')
            ->limit(4)
            ->get();

        return view('storefront.offers.combo-show', [
            'combo' => $combo,
            'relatedCombos' => $relatedCombos,
        ]);
    }
}
