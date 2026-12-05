<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Combo;
use App\Models\Offer;
use App\Models\OfferLandingPage;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(): View
    {
        $landing = OfferLandingPage::query()
            ->with([
                'product.variants.color',
                'product.media',
                'combo.media',
                'combo.items.product.variants.color',
                'combo.items.product.media',
                'combo.items.variant.color',
            ])
            ->latest('id')
            ->first();

        if (! $landing || ! $landing->isPublishedAndReady()) {
            abort(404);
        }

        return view('storefront.offers.index', [
            'landing' => $landing,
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
