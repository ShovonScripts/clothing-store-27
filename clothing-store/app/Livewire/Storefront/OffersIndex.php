<?php

declare(strict_types=1);

namespace App\Livewire\Storefront;

use App\Actions\PlaceOrderAction;
use App\Data\CartLineData;
use App\Data\CheckoutData;
use App\Enums\PaymentMethod;
use App\Exceptions\OutOfStockException;
use App\Models\Area;
use App\Models\ComboItem;
use App\Models\DeliveryZone;
use App\Models\District;
use App\Models\OfferLandingPage;
use App\Models\ProductVariant;
use App\Services\PricingService;
use App\Services\SettingsService;
use App\Support\PhoneNormalizer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class OffersIndex extends Component
{
    public OfferLandingPage $landing;

    public bool $showCheckout = false;

    public int $activeImageIndex = 0;

    public int $quantity = 1;

    public int $selectedColorId = 0;

    public string $selectedSize = '';

    public int $selectedVariantId = 0;

    public array $comboVariantSelections = [];

    public array $form = [
        'name' => '',
        'phone' => '',
        'email' => '',
        'delivery_zone' => 'inside_dhaka',
        'district_id' => '',
        'area' => '',
        'address' => '',
        'note' => '',
        'payment_method' => 'cod',
        'bkash_trxid' => '',
        'bkash_sender' => '',
        'bkash_amount' => '',
        'coupon_code' => '',
        'idempotency_token' => '',
    ];

    public string $honeypot = '';

    public array $districts = [];

    public array $zoneCharges = [];

    public bool $showBkashFields = false;

    public bool $processing = false;

    public ?array $pricing = null;

    public ?string $error = null;

    public ?array $completedOrder = null;

    public function mount(?OfferLandingPage $landing = null): void
    {
        $landing = $landing ?? OfferLandingPage::current();

        abort_unless($landing && $landing->isPublishedAndReady(), 404);

        $this->landing = $landing->load([
            'product.variants.color',
            'product.media',
            'combo.media',
            'combo.items.product.variants.color',
            'combo.items.product.media',
            'combo.items.variant.color',
        ]);

        $this->districts = District::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'name_bn', 'zone'])
            ->toArray();

        $this->loadZoneCharges();
        $this->initializeDeliveryDefaults();
        $this->initializeVariantSelections();

        $this->form['idempotency_token'] = Str::random(12);

        if (! $this->codEnabled && $this->bkashAvailable) {
            $this->form['payment_method'] = PaymentMethod::BkashSendMoney->value;
            $this->showBkashFields = true;
        } else {
            $this->form['payment_method'] = PaymentMethod::Cod->value;
            $this->showBkashFields = false;
        }

        $this->calculatePricing();
    }

    public function getBkashAvailableProperty(): bool
    {
        return app(SettingsService::class)->isBkashConfigured();
    }

    public function getCodEnabledProperty(): bool
    {
        return app(SettingsService::class)->codEnabled();
    }

    public function getGalleryImagesProperty(): array
    {
        return $this->landing->getGalleryImages();
    }

    public function getSelectedVariantProperty(): ?ProductVariant
    {
        if (! $this->landing->isProductTarget() || ! $this->landing->product || ! $this->selectedVariantId) {
            return null;
        }

        return $this->landing->product->variants->firstWhere('id', $this->selectedVariantId);
    }

    public function getAvailableColorsProperty(): Collection
    {
        if (! $this->landing->isProductTarget() || ! $this->landing->product) {
            return collect();
        }

        return $this->landing->product->variants
            ->where('is_active', true)
            ->filter(fn (ProductVariant $v): bool => $v->color !== null)
            ->unique('color_id')
            ->map(function (ProductVariant $variant): array {
                $hasStock = $this->landing->product->variants
                    ->where('is_active', true)
                    ->where('color_id', $variant->color_id)
                    ->where('stock', '>', 0)
                    ->isNotEmpty();

                return [
                    'id' => (int) $variant->color_id,
                    'name' => $variant->color->getDisplayNameAttribute(),
                    'hex' => $variant->color->hex ?? '#111827',
                    'in_stock' => $hasStock,
                ];
            })
            ->values();
    }

    public function getAvailableSizesProperty(): Collection
    {
        if (! $this->landing->isProductTarget() || ! $this->landing->product) {
            return collect();
        }

        return $this->landing->product->variants
            ->where('is_active', true)
            ->where('color_id', $this->selectedColorId)
            ->map(fn (ProductVariant $variant): array => [
                'id' => (int) $variant->id,
                'size' => $variant->size,
                'stock' => (int) $variant->stock,
                'in_stock' => $variant->stock > 0,
            ])
            ->values();
    }

    public function getMaxStockProperty(): int
    {
        if ($this->landing->isProductTarget()) {
            $variant = $this->selectedVariant;

            return $variant && $variant->is_active ? max(0, (int) $variant->stock) : 0;
        }

        if ($this->landing->isComboTarget() && $this->landing->combo) {
            $combo = $this->landing->combo;
            if ($combo->items->isEmpty()) {
                return 0;
            }

            $requiredPerBundleByVariant = [];
            $variantMap = [];

            foreach ($combo->items as $item) {
                $variant = $this->resolveComboItemVariant($item);
                if (! $variant || ! $variant->is_active || ! $variant->product?->is_active) {
                    return 0;
                }

                $variantId = (int) $variant->id;
                $variantMap[$variantId] = $variant;
                $requiredPerBundleByVariant[$variantId] = ($requiredPerBundleByVariant[$variantId] ?? 0) + max(1, (int) $item->quantity);
            }

            $minBundles = PHP_INT_MAX;
            foreach ($requiredPerBundleByVariant as $variantId => $requiredQty) {
                $stock = max(0, (int) $variantMap[$variantId]->stock);
                $possibleBundles = intdiv($stock, $requiredQty);
                if ($possibleBundles < $minBundles) {
                    $minBundles = $possibleBundles;
                }
            }

            return $minBundles === PHP_INT_MAX ? 0 : $minBundles;
        }

        return 0;
    }

    public function isOutOfStock(): bool
    {
        return $this->maxStock <= 0;
    }

    public function setActiveImage(int $index): void
    {
        $count = count($this->galleryImages);
        if ($index >= 0 && $index < $count) {
            $this->activeImageIndex = $index;
        }
    }

    public function openCheckout(): void
    {
        $this->showCheckout = true;
        $this->completedOrder = null;
        $this->error = null;
        $this->calculatePricing();
        $this->dispatch('offers:scroll-to-checkout');
    }

    public function selectColor(int $colorId): void
    {
        $this->selectedColorId = $colorId;
        $this->syncSelectedVariantForColor();
        $this->clampQuantity();
        $this->calculatePricing();
    }

    public function selectSize(string $size): void
    {
        $this->selectedSize = $size;
        if ($this->landing->product) {
            $variant = $this->landing->product->variants->first(fn (ProductVariant $v): bool => $v->is_active
                && (int) $v->color_id === $this->selectedColorId
                && $v->size === $size
            );
            $this->selectedVariantId = $variant ? (int) $variant->id : 0;
        }
        $this->clampQuantity();
        $this->calculatePricing();
    }

    public function updatedComboVariantSelections(): void
    {
        $this->clampQuantity();
        $this->calculatePricing();
    }

    public function incrementQuantity(): void
    {
        if ($this->quantity < max(1, $this->maxStock)) {
            $this->quantity++;
            $this->calculatePricing();
        }
    }

    public function decrementQuantity(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
            $this->calculatePricing();
        }
    }

    public function updatedQuantity($value): void
    {
        $qty = (int) $value;
        $max = max(1, $this->maxStock);
        $this->quantity = max(1, min($qty, $max));
        $this->calculatePricing();
    }

    public function updatedFormPhone(string $value): void
    {
        $this->form['phone'] = PhoneNormalizer::normalize($value);
    }

    public function updatedFormDeliveryZone(string $zone): void
    {
        if (! in_array($zone, ['inside_dhaka', 'outside_dhaka'], true)) {
            return;
        }

        if ($zone === 'inside_dhaka') {
            $currentArea = $this->form['district_id']
                ? $this->resolveAreaForDistrict((int) $this->form['district_id'])
                : null;
            if (! $currentArea || ! $currentArea->is_inside_city) {
                $dhaka = collect($this->districts)->firstWhere('name', 'Dhaka')
                    ?? collect($this->districts)->firstWhere('zone', 'inside_dhaka');
                if ($dhaka) {
                    $this->form['district_id'] = (string) $dhaka['id'];
                }
            }
        } else {
            $currentDistrict = collect($this->districts)->firstWhere('id', (int) $this->form['district_id']);
            if (! $currentDistrict || $currentDistrict['zone'] !== 'outside_dhaka') {
                $outside = collect($this->districts)->firstWhere('zone', 'outside_dhaka');
                if ($outside) {
                    $this->form['district_id'] = (string) $outside['id'];
                }
            }
        }

        $this->calculatePricing();
    }

    public function updatedFormDistrictId(): void
    {
        if ($this->form['district_id']) {
            $area = $this->resolveAreaForDistrict((int) $this->form['district_id']);
            if ($area) {
                $this->form['delivery_zone'] = $area->is_inside_city ? 'inside_dhaka' : 'outside_dhaka';
            }
        }

        $this->calculatePricing();
    }

    public function updatedFormPaymentMethod(): void
    {
        if ($this->form['payment_method'] === PaymentMethod::BkashSendMoney->value && ! $this->bkashAvailable) {
            $this->form['payment_method'] = PaymentMethod::Cod->value;
            $this->addError('form.payment_method', __('bKash is not configured. Please choose Cash on Delivery.'));
        }

        if ($this->form['payment_method'] === PaymentMethod::Cod->value && ! $this->codEnabled && $this->bkashAvailable) {
            $this->form['payment_method'] = PaymentMethod::BkashSendMoney->value;
        }

        $this->showBkashFields = $this->form['payment_method'] === PaymentMethod::BkashSendMoney->value;
        $this->calculatePricing();

        if ($this->showBkashFields && $this->pricing && blank($this->form['bkash_amount'])) {
            $this->form['bkash_amount'] = number_format($this->pricing['total'] / 100, 2, '.', '');
        }
    }

    public function applyCoupon(): void
    {
        $this->resetErrorBag('form.coupon_code');
        $this->form['coupon_code'] = strtoupper(trim((string) $this->form['coupon_code']));

        if ($this->form['coupon_code'] === '') {
            $this->calculatePricing();

            return;
        }

        $this->calculatePricing();

        if ($this->pricing && empty($this->pricing['coupon'])) {
            $this->form['coupon_code'] = '';
            $this->addError('form.coupon_code', __('Coupon code is invalid, expired, or does not meet order requirements.'));
        }
    }

    public function removeCoupon(): void
    {
        $this->resetErrorBag('form.coupon_code');
        $this->form['coupon_code'] = '';
        $this->calculatePricing();
    }

    public function calculatePricing(): void
    {
        if (! $this->form['district_id']) {
            $this->pricing = null;

            return;
        }

        $area = $this->resolveAreaForDistrict((int) $this->form['district_id']);

        if (! $area) {
            $this->pricing = null;

            return;
        }

        $lines = $this->buildOrderLines();
        if ($lines->isEmpty()) {
            $this->pricing = null;

            return;
        }

        try {
            $this->pricing = app(PricingService::class)->calculate(
                (int) $this->form['district_id'],
                $area->id,
                $this->form['coupon_code'] ?: null,
                $this->isBkash() ? 2 : 1,
                $lines,
                $this->form['phone'] ? PhoneNormalizer::normalize($this->form['phone']) : null,
            );
            $this->error = null;
        } catch (\Throwable $e) {
            $this->pricing = null;
            $this->error = $e->getMessage();
        }
    }

    public function submit(): void
    {
        $this->showCheckout = true;
        $this->error = null;

        $this->validate([
            'honeypot' => 'prohibited',
            'form.name' => 'required|string|max:100',
            'form.phone' => 'required|string|min:11|max:14',
            'form.email' => 'nullable|email|max:100',
            'form.delivery_zone' => 'required|in:inside_dhaka,outside_dhaka',
            'form.district_id' => 'required|exists:districts,id',
            'form.area' => 'required|string|max:100',
            'form.address' => 'required|string|max:500',
            'form.payment_method' => 'required|in:cod,bkash_send_money',
            'form.bkash_trxid' => $this->isBkash() ? 'required|string|min:8|max:12' : 'nullable',
            'form.bkash_sender' => $this->isBkash() ? 'required|string|min:11|max:14' : 'nullable',
            'form.bkash_amount' => $this->isBkash() ? 'required|numeric|min:0.01|max:9999999' : 'nullable',
            'form.note' => 'nullable|string|max:500',
        ], [], [
            'form.name' => __('Full Name'),
            'form.phone' => __('Phone Number'),
            'form.email' => __('Email'),
            'form.delivery_zone' => __('Delivery Zone'),
            'form.district_id' => __('District'),
            'form.area' => __('Area'),
            'form.address' => __('Delivery Address'),
            'form.payment_method' => __('Payment Method'),
            'form.bkash_trxid' => __('bKash TrxID'),
            'form.bkash_sender' => __('bKash Sender Number'),
            'form.bkash_amount' => __('bKash Amount'),
        ]);

        $this->form['phone'] = PhoneNormalizer::normalize($this->form['phone']);
        if ($this->form['bkash_sender']) {
            $this->form['bkash_sender'] = PhoneNormalizer::normalize($this->form['bkash_sender']);
        }

        if ($this->isBkash() && ! $this->bkashAvailable) {
            $this->addError('form.payment_method', __('bKash is not configured. Please choose Cash on Delivery.'));

            return;
        }

        if (! $this->isBkash() && ! $this->codEnabled) {
            $this->addError('form.payment_method', __('Cash on Delivery is currently unavailable.'));

            return;
        }

        $rateLimitKey = 'checkout:'.sha1((string) request()->ip());
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $this->addError('throttle', __('Too many checkout attempts. Please try again later.'));

            return;
        }
        RateLimiter::hit($rateLimitKey);

        $this->landing->refresh();
        $this->landing->load([
            'product.variants.color',
            'combo.items.product.variants.color',
            'combo.items.variant.color',
        ]);

        if (! $this->landing->isPublishedAndReady()) {
            $this->error = __('This promotional offer is no longer active.');

            return;
        }

        if ($this->isOutOfStock() || $this->quantity > $this->maxStock) {
            $this->error = __('Selected item quantity exceeds available stock.');

            return;
        }

        $lines = $this->buildOrderLines();
        if ($lines->isEmpty()) {
            $this->error = __('Please select a valid variant option before ordering.');

            return;
        }

        $area = $this->resolveAreaForDistrict((int) $this->form['district_id']);

        if (! $area) {
            $this->error = __('No delivery areas configured for this district.');

            return;
        }

        try {
            $pricing = app(PricingService::class)->calculate(
                (int) $this->form['district_id'],
                $area->id,
                $this->form['coupon_code'] ?: null,
                $this->isBkash() ? 2 : 1,
                $lines,
                $this->form['phone'],
            );
        } catch (\Throwable $e) {
            $this->error = $e->getMessage();

            return;
        }

        $bkashAmountMinor = 0;
        if ($this->isBkash()) {
            $bkashAmountMinor = (int) round((float) $this->form['bkash_amount'] * 100);
            if ($bkashAmountMinor < $pricing['total']) {
                $this->addError('form.bkash_amount', __('bKash amount must be at least the order total.'));

                return;
            }
        }

        $this->processing = true;
        $eventId = (string) Str::uuid();
        $pixelItems = collect($pricing['breakdown']['items']);

        $this->dispatch('meta-pixel:initiate-checkout', params: [
            'content_type' => 'product',
            'content_ids' => $pixelItems->map(fn (array $item) => (string) $item['variant_id'])->toArray(),
            'contents' => $pixelItems->map(fn (array $item) => [
                'id' => (string) $item['variant_id'],
                'quantity' => $item['qty'],
                'item_price' => $item['price'] / 100,
            ])->toArray(),
            'value' => $pricing['total'] / 100,
            'currency' => 'BDT',
            'num_items' => $pixelItems->sum('qty'),
        ], eventId: $eventId);

        $paymentMethodLabel = $this->isBkash() ? 'bKash Send Money' : 'Cash on Delivery';
        $this->dispatch('meta-pixel:add-payment-info', params: [
            'payment_method' => $paymentMethodLabel,
        ], eventId: $eventId);

        try {
            $checkoutData = CheckoutData::fromRequest([
                'name' => $this->form['name'],
                'phone' => $this->form['phone'],
                'email' => $this->form['email'] ?: null,
                'district_id' => (int) $this->form['district_id'],
                'area' => $this->form['area'],
                'address' => $this->form['address'],
                'note' => $this->form['note'],
                'payment_method' => $this->form['payment_method'],
                'bkash_trxid' => $this->isBkash() ? $this->form['bkash_trxid'] : null,
                'bkash_sender' => $this->isBkash() ? $this->form['bkash_sender'] : null,
                'bkash_amount' => $bkashAmountMinor,
                'coupon_code' => $this->form['coupon_code'] ?: '',
                'idempotency_token' => $this->form['idempotency_token'],
                'total' => $pricing['total'],
                'ip' => request()->ip(),
                'meta_pixel_event_id' => $eventId,
                'clear_cart' => false,
            ], $lines, (string) request()->ip());

            $order = app(PlaceOrderAction::class)->execute($checkoutData);
            $order->load(['items', 'shippingDistrict', 'shippingArea']);

            session()->put('order_success_id', $order->getKey());

            $this->dispatch('meta-pixel:lead', params: [
                'content_type' => 'product',
                'content_ids' => $pixelItems->map(fn (array $item) => (string) $item['variant_id'])->toArray(),
                'contents' => $pixelItems->map(fn (array $item) => [
                    'id' => (string) $item['variant_id'],
                    'quantity' => $item['qty'],
                    'item_price' => $item['price'] / 100,
                ])->toArray(),
                'value' => $pricing['total'] / 100,
                'currency' => 'BDT',
                'num_items' => $pixelItems->sum('qty'),
            ], eventId: $eventId);

            $this->completedOrder = [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status_label' => $order->status->label(),
                'payment_method_label' => $order->payment_method->label(),
                'payment_status_label' => $order->payment_status->label(),
                'subtotal' => $order->subtotal,
                'delivery_charge' => $order->delivery_charge,
                'discount' => $order->discount,
                'total' => $order->total,
                'shipping_name' => $order->shipping_name,
                'shipping_phone' => $order->shipping_phone,
                'shipping_address' => $order->shipping_address,
                'district_name' => $order->shippingDistrict?->name ?? '',
                'items' => $order->items->map(fn ($item): array => [
                    'name' => $item->product_name,
                    'size' => $item->variant_size,
                    'color' => $item->variant_color,
                    'qty' => $item->qty,
                    'line_total' => $item->line_total,
                ])->toArray(),
            ];

            $this->form['idempotency_token'] = Str::random(12);
            $this->form['bkash_trxid'] = '';
            $this->form['bkash_sender'] = '';
            $this->form['bkash_amount'] = '';
            $this->quantity = 1;

            // Refresh stock counts after reservation
            $this->landing->load([
                'product.variants.color',
                'combo.items.product.variants.color',
                'combo.items.variant.color',
            ]);
            $this->calculatePricing();
            $this->dispatch('offers:scroll-to-confirmation');
        } catch (OutOfStockException $e) {
            $this->error = __('Sorry, one of the selected items is out of stock. Please check availability and try again.');
        } catch (\InvalidArgumentException $e) {
            $this->error = $e->getMessage();
        } catch (\Throwable $e) {
            $this->error = __('An unexpected error occurred while placing your order. Please try again.');
            logger()->error('Offers landing checkout failed', ['error' => $e->getMessage()]);
        } finally {
            $this->processing = false;
        }
    }

    public function startNewOrder(): void
    {
        $this->completedOrder = null;
        $this->showCheckout = true;
        $this->error = null;
        $this->form['idempotency_token'] = Str::random(12);
        $this->calculatePricing();
    }

    protected function buildOrderLines(): Collection
    {
        if ($this->landing->isProductTarget() && $this->landing->product) {
            if (! $this->selectedVariantId) {
                return collect();
            }

            return collect([
                CartLineData::forVariant(
                    variantId: $this->selectedVariantId,
                    qty: max(1, $this->quantity),
                    offerLandingPageId: $this->landing->id,
                ),
            ]);
        }

        if ($this->landing->isComboTarget() && $this->landing->combo) {
            $combo = $this->landing->combo;
            if ($combo->items->isEmpty()) {
                return collect();
            }

            $lines = collect();
            $bundleQty = max(1, $this->quantity);

            foreach ($combo->items as $item) {
                $variant = $this->resolveComboItemVariant($item);
                if (! $variant) {
                    return collect();
                }

                $lines->push(CartLineData::forCombo(
                    comboId: $combo->id,
                    qty: $item->quantity * $bundleQty,
                    offerLandingPageId: $this->landing->id,
                    variantId: $variant->id,
                    comboQty: $bundleQty,
                ));
            }

            return $lines;
        }

        return collect();
    }

    protected function resolveComboItemVariant(ComboItem $item): ?ProductVariant
    {
        if (! $item->product) {
            return null;
        }

        if ($item->product_variant_id) {
            return $item->product->variants->firstWhere('id', $item->product_variant_id) ?? $item->variant;
        }

        $selectedId = (int) ($this->comboVariantSelections[$item->id] ?? 0);
        if ($selectedId > 0) {
            $chosen = $item->product->variants->firstWhere('id', $selectedId);
            if ($chosen && $chosen->is_active) {
                return $chosen;
            }
        }

        return $item->product->variants
            ->where('is_active', true)
            ->sortByDesc(fn (ProductVariant $v): int => $v->stock > 0 ? 1 : 0)
            ->first();
    }

    protected function initializeVariantSelections(): void
    {
        if ($this->landing->isProductTarget() && $this->landing->product) {
            $activeVariants = $this->landing->product->variants->where('is_active', true);
            $preferred = $activeVariants->firstWhere('stock', '>', 0) ?? $activeVariants->first();

            if ($preferred) {
                $this->selectedColorId = (int) $preferred->color_id;
                $this->selectedSize = (string) $preferred->size;
                $this->selectedVariantId = (int) $preferred->id;
            }

            return;
        }

        if ($this->landing->isComboTarget() && $this->landing->combo) {
            foreach ($this->landing->combo->items as $item) {
                $variant = $this->resolveComboItemVariant($item);
                if ($variant) {
                    $this->comboVariantSelections[$item->id] = (int) $variant->id;
                }
            }
        }
    }

    protected function syncSelectedVariantForColor(): void
    {
        if (! $this->landing->product) {
            return;
        }

        $variantsForColor = $this->landing->product->variants
            ->where('is_active', true)
            ->where('color_id', $this->selectedColorId);

        $matchingSize = $variantsForColor->firstWhere('size', $this->selectedSize);
        $preferred = ($matchingSize && $matchingSize->stock > 0)
            ? $matchingSize
            : ($variantsForColor->firstWhere('stock', '>', 0) ?? $matchingSize ?? $variantsForColor->first());

        if ($preferred) {
            $this->selectedSize = (string) $preferred->size;
            $this->selectedVariantId = (int) $preferred->id;
        } else {
            $this->selectedSize = '';
            $this->selectedVariantId = 0;
        }
    }

    protected function clampQuantity(): void
    {
        $max = max(1, $this->maxStock);
        if ($this->quantity > $max) {
            $this->quantity = $max;
        } elseif ($this->quantity < 1) {
            $this->quantity = 1;
        }
    }

    protected function loadZoneCharges(): void
    {
        $settings = app(SettingsService::class);
        $zones = DeliveryZone::query()->where('is_active', true)->get()->keyBy('key');

        $insideCharge = (int) ($zones->get('inside_dhaka')?->charge ?? $settings->deliveryInsideDhaka());
        $outsideCharge = (int) ($zones->get('outside_dhaka')?->charge ?? $settings->deliveryOutsideDhaka());

        $this->zoneCharges = [
            'inside_dhaka' => [
                'label' => $zones->get('inside_dhaka')?->name ?? __('Inside Dhaka'),
                'charge' => $insideCharge * 100,
                'days' => ($zones->get('inside_dhaka')?->est_days_min ?? 1).'-'.($zones->get('inside_dhaka')?->est_days_max ?? 2).' '.__('days'),
            ],
            'outside_dhaka' => [
                'label' => $zones->get('outside_dhaka')?->name ?? __('Outside Dhaka'),
                'charge' => $outsideCharge * 100,
                'days' => ($zones->get('outside_dhaka')?->est_days_min ?? 2).'-'.($zones->get('outside_dhaka')?->est_days_max ?? 5).' '.__('days'),
            ],
        ];
    }

    protected function resolveAreaForDistrict(int $districtId): ?Area
    {
        $area = Area::query()
            ->where('district_id', $districtId)
            ->where('is_active', true)
            ->first();

        if ($area) {
            return $area;
        }

        $district = District::query()
            ->where('id', $districtId)
            ->where('is_active', true)
            ->first();

        if (! $district) {
            return null;
        }

        return Area::firstOrCreate(
            [
                'district_id' => $district->id,
                'name' => $district->name.' Sadar',
            ],
            [
                'name_bn' => ($district->name_bn ?: $district->name).' সদর',
                'is_inside_city' => $district->zone === 'inside_dhaka',
                'is_active' => true,
            ]
        );
    }

    protected function initializeDeliveryDefaults(): void
    {
        $inside = collect($this->districts)->firstWhere('zone', 'inside_dhaka');
        $fallback = $inside ?? collect($this->districts)->first();

        if ($fallback) {
            $this->form['delivery_zone'] = $fallback['zone'] ?? 'inside_dhaka';
            $this->form['district_id'] = (string) $fallback['id'];
        }
    }

    protected function isBkash(): bool
    {
        return $this->form['payment_method'] === PaymentMethod::BkashSendMoney->value;
    }

    public function render()
    {
        return view('livewire.storefront.offers-index', [
            'gallery' => $this->galleryImages,
            'selectedVariant' => $this->selectedVariant,
            'availableColors' => $this->availableColors,
            'availableSizes' => $this->availableSizes,
            'maxStock' => $this->maxStock,
            'offerUnitPrice' => $this->landing->getEffectiveOfferPrice($this->selectedVariant),
            'regularUnitPrice' => $this->landing->getEffectiveRegularPrice($this->selectedVariant),
            'discountPercentage' => $this->landing->getDiscountPercentage($this->selectedVariant),
            'savingsAmount' => $this->landing->getSavingsAmount($this->selectedVariant),
        ]);
    }
}
