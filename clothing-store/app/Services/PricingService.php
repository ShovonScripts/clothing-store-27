<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\CartLineData;
use App\Enums\PaymentMethod;
use App\Models\Area;
use App\Models\Combo;
use App\Models\Coupon;
use App\Models\District;
use App\Models\OfferLandingPage;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;

class PricingService
{
    public function __construct(
        protected CartService $cartService,
        protected DeliveryChargeService $deliveryChargeService
    ) {}

    public function calculate(
        int $districtId,
        int $areaId,
        ?string $couponCode = null,
        int $paymentMethod = 1,
        ?iterable $cartLines = null,
        ?string $phone = null,
    ): array {
        $method = $paymentMethod === 2
            ? PaymentMethod::BkashSendMoney->value
            : PaymentMethod::Cod->value;

        $rawLines = collect($cartLines ?? $this->cartService->get()->map(fn ($item) => new CartLineData(
            variantId: (int) $item['variant_id'],
            qty: (int) $item['qty'],
        )));

        $variantIds = $rawLines->pluck('variantId')->unique();
        $variants = ProductVariant::with(['product', 'color'])
            ->whereIn('id', $variantIds)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $resolvedLines = $this->resolveLines($rawLines, $variants);
        $subtotal = $resolvedLines->sum('line_total');

        $delivery = $this->deliveryChargeService->calculate(
            $districtId,
            $areaId,
            $subtotal
        );

        $district = District::whereKey($districtId)->where('is_active', true)->exists();
        $area = Area::whereKey($areaId)
            ->where('district_id', $districtId)
            ->where('is_active', true)
            ->exists();
        if (! $district || ! $area) {
            throw new \InvalidArgumentException('Please select a valid area for the selected district');
        }

        $discount = 0;
        $coupon = null;

        if ($couponCode && strlen(trim($couponCode)) > 0) {
            $coupon = Coupon::where('code', strtoupper(trim($couponCode)))
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
                })
                ->first();

            if ($coupon && $coupon->isValidFor($subtotal, $method, $phone)) {
                $discount = $coupon->calculateDiscount($subtotal);
            } else {
                $coupon = null;
            }
        }

        return [
            'subtotal' => $subtotal,
            'delivery_charge' => $delivery,
            'discount' => $discount,
            'coupon' => $coupon ? [
                'code' => $coupon->code,
                'name' => $coupon->name,
                'discount' => $discount,
                'id' => $coupon->id,
            ] : null,
            'total' => max(0, $subtotal + $delivery - $discount),
            'breakdown' => [
                'items' => $resolvedLines->map(function (array $item) {
                    return [
                        'variant_id' => $item['variant_id'],
                        'product_id' => $item['product_id'],
                        'combo_id' => $item['combo_id'] ?? null,
                        'offer_landing_page_id' => $item['offer_landing_page_id'] ?? null,
                        'name' => $item['product_name'],
                        'product_slug' => $item['product_slug'],
                        'size' => $item['variant_size'],
                        'color' => $item['variant_color'],
                        'image' => $item['image'],
                        'price' => $item['price'],
                        'qty' => $item['qty'],
                        'line_total' => $item['line_total'],
                        'bundle_price' => $item['bundle_price'] ?? null,
                    ];
                })->values()->toArray(),
            ],
        ];
    }

    protected function resolveLines(Collection $rawLines, Collection $variants): Collection
    {
        if ($rawLines->isEmpty()) {
            return collect();
        }

        $comboLine = $rawLines->first(fn (CartLineData $line): bool => $line->isCombo());
        if ($comboLine) {
            return $this->resolveComboBundleLines($rawLines, $variants, $comboLine);
        }

        return $rawLines->map(function (CartLineData $line) use ($variants): array {
            $variant = $variants->get($line->variantId);

            if (! $variant) {
                throw new \InvalidArgumentException("Variant {$line->variantId} not found");
            }

            if (! $variant->is_active || ! $variant->product->is_active) {
                throw new \InvalidArgumentException("Variant {$line->variantId} is unavailable");
            }

            if ($line->qty < 1) {
                throw new \InvalidArgumentException('Quantity must be at least 1');
            }

            $unitPrice = $variant->price ?? $variant->product->price;
            $landingId = $line->offerLandingPageId;

            if ($landingId !== null) {
                $landing = OfferLandingPage::with('product')->find($landingId);
                if (! $landing || ! $landing->isPublishedAndReady() || ! $landing->isProductTarget()) {
                    throw new \InvalidArgumentException('Selected offer is no longer available');
                }
                if ((int) $variant->product_id !== (int) $landing->product_id) {
                    throw new \InvalidArgumentException('Selected variant does not belong to the featured offer');
                }

                $unitPrice = $landing->getEffectiveOfferPrice($variant);
            }

            return [
                'variant_id' => $line->variantId,
                'qty' => $line->qty,
                'price' => $unitPrice,
                'line_total' => $unitPrice * $line->qty,
                'combo_id' => null,
                'offer_landing_page_id' => $landingId,
                'bundle_price' => null,
                'product_id' => $variant->product_id,
                'product_name' => $variant->product->name,
                'product_slug' => $variant->product->slug,
                'variant_size' => $variant->size,
                'variant_color' => $variant->color?->name ?? '',
                'variant_color_hex' => $variant->color?->hex ?? '#000000',
                'image' => $variant->product->getFirstImageUrl('thumb'),
            ];
        })->values();
    }

    protected function resolveComboBundleLines(Collection $rawLines, Collection $variants, CartLineData $firstComboLine): Collection
    {
        $comboId = (int) $firstComboLine->comboId;
        $comboQty = max(1, (int) $firstComboLine->comboQty);
        $landingId = $firstComboLine->offerLandingPageId;

        $combo = Combo::with('items')->find($comboId);
        if (! $combo || ! $combo->is_active) {
            throw new \InvalidArgumentException('Selected combo is unavailable');
        }

        if ($combo->items->isEmpty()) {
            throw new \InvalidArgumentException('Combo has no items configured');
        }

        $landing = null;
        if ($landingId !== null) {
            $landing = OfferLandingPage::with('combo')->find($landingId);
            if (! $landing || ! $landing->isPublishedAndReady() || ! $landing->isComboTarget() || (int) $landing->combo_id !== $comboId) {
                throw new \InvalidArgumentException('Selected offer is no longer available');
            }
        }

        if ($rawLines->count() !== $combo->items->count()) {
            throw new \InvalidArgumentException('Combo component selection is incomplete');
        }

        $comboItems = $combo->items->values();
        $componentRows = collect();

        foreach ($comboItems as $index => $comboItem) {
            /** @var CartLineData|null $line */
            $line = $rawLines->values()->get($index);
            if (! $line || (int) $line->comboId !== $comboId || $line->offerLandingPageId !== $landingId) {
                throw new \InvalidArgumentException('Invalid combo component line');
            }

            $variant = $variants->get($line->variantId);
            if (! $variant || ! $variant->is_active || ! $variant->product->is_active) {
                throw new \InvalidArgumentException("Variant {$line->variantId} is unavailable");
            }

            if ((int) $variant->product_id !== (int) $comboItem->product_id) {
                throw new \InvalidArgumentException('Selected variant does not match combo product');
            }

            if ($comboItem->product_variant_id && (int) $variant->id !== (int) $comboItem->product_variant_id) {
                throw new \InvalidArgumentException('Selected variant does not match locked combo variant');
            }

            $expectedQty = $comboItem->quantity * $comboQty;
            if ((int) $line->qty !== $expectedQty) {
                throw new \InvalidArgumentException('Combo component quantity mismatch');
            }

            $regularUnit = $variant->price ?? $variant->product->price;
            $componentRows->push([
                'variant' => $variant,
                'qty' => $expectedQty,
                'regular_line_total' => max(1, $regularUnit * $expectedQty),
            ]);
        }

        $bundleUnitPrice = $landing ? $landing->getEffectiveOfferPrice() : $combo->combo_price;
        $bundleTotal = $bundleUnitPrice * $comboQty;

        $totalWeight = max(1, (int) $componentRows->sum('regular_line_total'));
        $allocatedSum = 0;
        $lastIndex = $componentRows->count() - 1;

        return $componentRows->map(function (array $row, int $index) use (
            $bundleTotal,
            $bundleUnitPrice,
            $totalWeight,
            &$allocatedSum,
            $lastIndex,
            $comboId,
            $landingId
        ): array {
            /** @var ProductVariant $variant */
            $variant = $row['variant'];
            $qty = $row['qty'];

            if ($index === $lastIndex) {
                $lineTotal = max(0, $bundleTotal - $allocatedSum);
            } else {
                $lineTotal = (int) round(($bundleTotal * $row['regular_line_total']) / $totalWeight);
                $allocatedSum += $lineTotal;
            }

            $unitPrice = $qty > 0 ? intdiv($lineTotal, $qty) : 0;

            return [
                'variant_id' => $variant->id,
                'qty' => $qty,
                'price' => $unitPrice,
                'line_total' => $lineTotal,
                'combo_id' => $comboId,
                'offer_landing_page_id' => $landingId,
                'bundle_price' => $bundleUnitPrice,
                'product_id' => $variant->product_id,
                'product_name' => $variant->product->name,
                'product_slug' => $variant->product->slug,
                'variant_size' => $variant->size,
                'variant_color' => $variant->color?->name ?? '',
                'variant_color_hex' => $variant->color?->hex ?? '#000000',
                'image' => $variant->product->getFirstImageUrl('thumb'),
            ];
        })->values();
    }

    public function validateCoupon(string $code, int $subtotal, int $paymentMethod, ?string $phone = null): array
    {
        $method = $paymentMethod === 2
            ? PaymentMethod::BkashSendMoney->value
            : PaymentMethod::Cod->value;

        $coupon = Coupon::where('code', strtoupper($code))
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->first();

        if (! $coupon) {
            return ['valid' => false, 'message' => 'Invalid or expired coupon code'];
        }

        if (! $coupon->isValidFor($subtotal, $method, $phone)) {
            return ['valid' => false, 'message' => 'Coupon not applicable to this order'];
        }

        return [
            'valid' => true,
            'coupon' => $coupon,
            'discount' => $coupon->calculateDiscount($subtotal),
        ];
    }
}
