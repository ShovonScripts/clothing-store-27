<?php

declare(strict_types=1);

namespace App\Livewire\Storefront;

use App\Actions\PlaceOrderAction;
use App\Data\CartLineData;
use App\Data\CheckoutData;
use App\Enums\PaymentMethod;
use App\Models\Area;
use App\Models\Combo;
use App\Models\District;
use App\Models\Offer;
use App\Services\CartService;
use App\Services\PricingService;
use App\Services\SettingsService;
use App\Support\PhoneNormalizer;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class OfferDetail extends Component
{
    public Offer $offer;

    public array $form = [
        'name' => '',
        'phone' => '',
        'email' => '',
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

    public bool $showBkashFields = false;

    public bool $processing = false;

    public ?array $pricing = null;

    public ?string $error = null;

    public int $quantity = 1;

    public function getBkashAvailableProperty(): bool
    {
        return app(SettingsService::class)->isBkashConfigured();
    }

    public function getIsComboProperty(): bool
    {
        return $this->offer->is_combo;
    }

    public function getComboProperty(): ?Combo
    {
        return $this->offer->combo;
    }

    protected $listeners = ['refresh-pricing' => 'calculatePricing'];

    public function mount(Offer $offer): void
    {
        $this->offer = $offer->load(['category', 'media', 'combo', 'combo.items.product', 'combo.items.variant']);

        $this->districts = District::where('is_active', true)->orderBy('name')->get(['id', 'name', 'name_bn'])->toArray();
        $this->form['idempotency_token'] = Str::random(8);

        // If bKash is not configured, force COD only
        if (! $this->bkashAvailable) {
            $this->form['payment_method'] = PaymentMethod::Cod->value;
        }

        $this->calculatePricing();
    }

    public function updatedFormPhone(string $value): void
    {
        $this->form['phone'] = PhoneNormalizer::normalize($value);
    }

    public function updatedFormDistrictId(): void
    {
        $this->form['area'] = '';
        $this->calculatePricing();
    }

    public function updatedFormArea(): void
    {
        $this->calculatePricing();
    }

    public function updatedFormPaymentMethod(): void
    {
        // Prevent selecting bKash if not configured
        if ($this->form['payment_method'] === PaymentMethod::BkashSendMoney->value && ! $this->bkashAvailable) {
            $this->form['payment_method'] = PaymentMethod::Cod->value;
            $this->addError('form.payment_method', __('bKash is not configured. Please contact the store.'));
        }

        $this->showBkashFields = $this->form['payment_method'] === PaymentMethod::BkashSendMoney->value;
        $this->calculatePricing();
    }

    public function updatedFormCouponCode(): void
    {
        $this->calculatePricing();
    }

    public function applyCoupon(): void
    {
        $this->calculatePricing();
    }

    public function removeCoupon(): void
    {
        $this->form['coupon_code'] = '';
        $this->calculatePricing();
    }

    public function incrementQuantity(): void
    {
        $maxQty = $this->getMaxStock();
        if ($this->quantity < $maxQty) {
            $this->quantity++;
        }
    }

    public function decrementQuantity(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function updatedQuantity(int $value): void
    {
        $maxStock = $this->getMaxStock();
        if ($value > $maxStock) {
            $this->quantity = $maxStock;
        } elseif ($value < 1) {
            $this->quantity = 1;
        }
    }

    public function calculatePricing(): void
    {
        if (! $this->form['district_id']) {
            $this->pricing = null;
            $this->error = null;

            return;
        }

        // Use a default area_id (first area of the district) for pricing calculation
        // The actual area text is stored separately for shipping
        $defaultArea = Area::where('district_id', $this->form['district_id'])
            ->where('is_active', true)
            ->first();

        if (! $defaultArea) {
            $this->pricing = null;
            $this->error = __('No delivery areas configured for this district');

            return;
        }

        try {
            if ($this->isCombo) {
                $this->pricing = $this->calculateComboPricing($defaultArea->id);
            } else {
                $this->pricing = $this->calculateProductPricing($defaultArea->id);
            }
            $this->error = null;
        } catch (\Exception $e) {
            $this->pricing = null;
            $this->error = $e->getMessage();
        }
    }

    private function calculateProductPricing(int $defaultAreaId): array
    {
        $product = $this->offer;
        $variant = $product->activeVariants()->first();

        if (! $variant) {
            throw new \Exception('No active variants available for this product');
        }

        $lines = collect([new CartLineData(
            variantId: $variant->id,
            qty: $this->quantity,
        )]);

        return app(PricingService::class)->calculate(
            (int) $this->form['district_id'],
            $defaultAreaId,
            $this->form['coupon_code'] ?: null,
            $this->isBkash() ? 2 : 1,
            $lines,
            $this->form['phone'] ? PhoneNormalizer::normalize($this->form['phone']) : null,
        );
    }

    private function calculateComboPricing(int $defaultAreaId): array
    {
        $combo = $this->combo;
        if (! $combo) {
            throw new \Exception('Combo not found');
        }

        $lines = collect();
        foreach ($combo->items as $item) {
            $variantId = $item->product_variant_id ?? $item->product->activeVariants()->first()?->id;
            if ($variantId) {
                $lines->push(new CartLineData(
                    variantId: $variantId,
                    qty: $item->quantity * $this->quantity,
                ));
            }
        }

        if ($lines->isEmpty()) {
            throw new \Exception('No valid items in combo');
        }

        return app(PricingService::class)->calculate(
            (int) $this->form['district_id'],
            $defaultAreaId,
            $this->form['coupon_code'] ?: null,
            $this->isBkash() ? 2 : 1,
            $lines,
            $this->form['phone'] ? PhoneNormalizer::normalize($this->form['phone']) : null,
        );
    }

    public function getMaxStock(): int
    {
        if ($this->isCombo) {
            $combo = $this->combo;
            if (! $combo) {
                return 0;
            }

            $minStock = PHP_INT_MAX;
            foreach ($combo->items as $item) {
                $stock = $item->getTotalStock();
                if ($stock < $minStock) {
                    $minStock = $stock;
                }
            }

            return max(1, (int) ($minStock / $this->quantity));
        }

        $variant = $this->offer->activeVariants()->first();

        return $variant?->stock ?? 0;
    }

    public function isLowStock(): bool
    {
        $stock = $this->getMaxStock();

        return $stock > 0 && $stock <= 5;
    }

    public function isOutOfStock(): bool
    {
        return $this->getMaxStock() <= 0;
    }

    public function submit(): void
    {
        if ($this->isCombo) {
            $this->submitComboOrder();
        } else {
            $this->submitProductOrder();
        }
    }

    private function submitProductOrder(): void
    {
        $this->validate([
            'honeypot' => 'prohibited',
            'form.name' => 'required|string|max:100',
            'form.phone' => 'required|string|min:11|max:14',
            'form.email' => 'nullable|email|max:100',
            'form.district_id' => 'required|exists:districts,id',
            'form.area' => 'required|string|max:100',
            'form.address' => 'required|string|max:500',
            'form.payment_method' => 'required|in:cod,bkash_send_money',
            'form.bkash_trxid' => $this->isBkash() ? 'required|string|min:8|max:12' : 'nullable',
            'form.bkash_sender' => $this->isBkash() ? 'required|string|min:11|max:14' : 'nullable',
            'form.bkash_amount' => $this->isBkash() ? 'required|numeric|min:0.01|max:9999999' : 'nullable',
            'form.note' => 'nullable|string|max:500',
        ], [], [
            'form.name' => 'Name',
            'form.phone' => 'Phone',
            'form.email' => 'Email',
            'form.district_id' => 'District',
            'form.area' => 'Area',
            'form.address' => 'Address',
            'form.payment_method' => 'Payment method',
            'form.bkash_trxid' => 'bKash TrxID',
            'form.bkash_sender' => 'bKash Sender Number',
            'form.bkash_amount' => 'bKash Amount',
        ]);

        $this->form['phone'] = PhoneNormalizer::normalize($this->form['phone']);
        if ($this->form['bkash_sender']) {
            $this->form['bkash_sender'] = PhoneNormalizer::normalize($this->form['bkash_sender']);
        }

        if ($this->isBkash() && ! $this->bkashAvailable) {
            $this->addError('form.payment_method', __('bKash is not configured. Please choose another payment method.'));

            return;
        }

        $rateLimitKey = 'checkout:'.sha1((string) request()->ip());
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $this->addError('throttle', __('Too many checkout attempts. Please try again later.'));

            return;
        }

        RateLimiter::hit($rateLimitKey);

        $product = $this->offer;
        $variant = $product->activeVariants()->first();

        if (! $variant) {
            $this->error = __('No active variants available');

            return;
        }

        $lines = collect([new CartLineData(
            variantId: $variant->id,
            qty: $this->quantity,
        )]);

        if ($lines->isEmpty()) {
            $this->error = __('Your cart is empty');

            return;
        }

        // Get default area for pricing calculation
        $defaultArea = Area::where('district_id', $this->form['district_id'])
            ->where('is_active', true)
            ->first();

        if (! $defaultArea) {
            $this->error = __('No delivery areas configured for this district');

            return;
        }

        try {
            $pricing = app(PricingService::class)->calculate(
                (int) $this->form['district_id'],
                $defaultArea->id,
                $this->form['coupon_code'] ?: null,
                $this->isBkash() ? 2 : 1,
                $lines,
                $this->form['phone'],
            );
        } catch (\Exception $e) {
            $this->error = $e->getMessage();

            return;
        }

        if ($this->isBkash()) {
            $expected = $pricing['total'];
            $bkashAmountMinor = (int) round((float) $this->form['bkash_amount'] * 100);
            if ($bkashAmountMinor < $expected) {
                $this->addError('form.bkash_amount', __('bKash amount must be at least the order total'));

                return;
            }
        }

        $this->processing = true;
        $this->error = null;
        $pixelItems = collect($pricing['breakdown']['items']);

        // Generate a single event ID for the entire checkout flow
        $eventId = (string) Str::uuid();

        // Fire Meta Pixel InitiateCheckout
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

        // Fire Meta Pixel AddPaymentInfo
        $paymentMethod = $this->form['payment_method'] === 'cod' ? 'Cash on Delivery' : 'bKash Send Money';
        $this->dispatch('meta-pixel:add-payment-info', params: [
            'payment_method' => $paymentMethod,
        ], eventId: $eventId);

        try {
            $data = CheckoutData::fromRequest([
                'name' => $this->form['name'],
                'phone' => $this->form['phone'],
                'email' => $this->form['email'],
                'district_id' => (int) $this->form['district_id'],
                'area_id' => (int) $this->form['area_id'],
                'address' => $this->form['address'],
                'note' => $this->form['note'],
                'payment_method' => $this->form['payment_method'],
                'bkash_trxid' => $this->form['bkash_trxid'] ?: null,
                'bkash_sender' => $this->form['bkash_sender'] ?: null,
                'bkash_amount' => $this->isBkash() ? $bkashAmountMinor : 0,
                'coupon_code' => $this->form['coupon_code'] ?: null,
                'idempotency_token' => $this->form['idempotency_token'],
                'total' => $pricing['total'],
                'ip' => request()->ip(),
                'meta_pixel_event_id' => $eventId,
            ], collect([new CartLineData(
                variantId: $this->offer->activeVariants()->first()?->id ?? 0,
                qty: $this->quantity,
            )]), request()->ip());

            $order = app(PlaceOrderAction::class)->execute($data);

            // The success page is public-facing, so grant access only to the
            // browser session that just completed this checkout.
            session()->put('order_success_id', $order->getKey());

            // Fire Meta Pixel Lead event (order placed)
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

            $this->form['idempotency_token'] = Str::random(8);
            $this->pricing = null;

            $this->redirect(route('order.success', $order), navigate: true);
        } catch (\InvalidArgumentException $e) {
            $this->error = $e->getMessage();
        } catch (\Exception $e) {
            $this->error = __('An error occurred. Please try again.');
            logger()->error('Checkout failed', ['error' => $e->getMessage()]);
        } finally {
            $this->processing = false;
        }
    }

    private function submitComboOrder(): void
    {
        $this->validate([
            'honeypot' => 'prohibited',
            'form.name' => 'required|string|max:100',
            'form.phone' => 'required|string|min:11|max:14',
            'form.email' => 'nullable|email|max:100',
            'form.district_id' => 'required|exists:districts,id',
            'form.area' => 'required|string|max:100',
            'form.address' => 'required|string|max:500',
            'form.payment_method' => 'required|in:cod,bkash_send_money',
            'form.bkash_trxid' => $this->isBkash() ? 'required|string|min:8|max:12' : 'nullable',
            'form.bkash_sender' => $this->isBkash() ? 'required|string|min:11|max:14' : 'nullable',
            'form.bkash_amount' => $this->isBkash() ? 'required|numeric|min:0.01|max:9999999' : 'nullable',
            'form.note' => 'nullable|string|max:500',
        ], [], [
            'form.name' => 'Name',
            'form.phone' => 'Phone',
            'form.email' => 'Email',
            'form.district_id' => 'District',
            'form.area' => 'Area',
            'form.address' => 'Address',
            'form.payment_method' => 'Payment method',
            'form.bkash_trxid' => 'bKash TrxID',
            'form.bkash_sender' => 'bKash Sender Number',
            'form.bkash_amount' => 'bKash Amount',
        ]);

        $this->form['phone'] = PhoneNormalizer::normalize($this->form['phone']);
        if ($this->form['bkash_sender']) {
            $this->form['bkash_sender'] = PhoneNormalizer::normalize($this->form['bkash_sender']);
        }

        if ($this->isBkash() && ! $this->bkashAvailable) {
            $this->addError('form.payment_method', __('bKash is not configured. Please choose another payment method.'));

            return;
        }

        $rateLimitKey = 'checkout:'.sha1((string) request()->ip());
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $this->addError('throttle', __('Too many checkout attempts. Please try again later.'));

            return;
        }

        RateLimiter::hit($rateLimitKey);

        $combo = $this->combo;
        if (! $combo) {
            $this->error = __('Combo not found');

            return;
        }

        // Check stock availability for all combo items
        foreach ($combo->items as $item) {
            if (! $item->isAvailable($item->quantity * $this->quantity)) {
                $this->error = __('Insufficient stock for :item', ['item' => $item->getDisplayNameAttribute()]);

                return;
            }
        }

        $lines = collect();
        foreach ($combo->items as $item) {
            $variantId = $item->product_variant_id ?? $item->product->activeVariants()->first()?->id;
            if ($variantId) {
                $lines->push(new CartLineData(
                    variantId: $variantId,
                    qty: $item->quantity * $this->quantity,
                ));
            }
        }

        if ($lines->isEmpty()) {
            $this->error = __('No valid items in combo');

            return;
        }

        // Get default area for pricing calculation
        $defaultArea = Area::where('district_id', $this->form['district_id'])
            ->where('is_active', true)
            ->first();

        if (! $defaultArea) {
            $this->error = __('No delivery areas configured for this district');

            return;
        }

        try {
            $pricing = app(PricingService::class)->calculate(
                (int) $this->form['district_id'],
                $defaultArea->id,
                $this->form['coupon_code'] ?: null,
                $this->isBkash() ? 2 : 1,
                $lines,
                $this->form['phone'],
            );
        } catch (\Exception $e) {
            $this->error = $e->getMessage();

            return;
        }

        if ($this->isBkash()) {
            $expected = $pricing['total'];
            $bkashAmountMinor = (int) round((float) $this->form['bkash_amount'] * 100);
            if ($bkashAmountMinor < $expected) {
                $this->addError('form.bkash_amount', __('bKash amount must be at least the order total'));

                return;
            }
        }

        $this->processing = true;
        $this->error = null;
        $pixelItems = collect($pricing['breakdown']['items']);

        // Generate a single event ID for the entire checkout flow
        $eventId = (string) Str::uuid();

        // Fire Meta Pixel InitiateCheckout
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

        // Fire Meta Pixel AddPaymentInfo
        $paymentMethod = $this->form['payment_method'] === 'cod' ? 'Cash on Delivery' : 'bKash Send Money';
        $this->dispatch('meta-pixel:add-payment-info', params: [
            'payment_method' => $paymentMethod,
        ], eventId: $eventId);

        try {
            $data = CheckoutData::fromRequest([
                'name' => $this->form['name'],
                'phone' => $this->form['phone'],
                'email' => $this->form['email'],
                'district_id' => (int) $this->form['district_id'],
                'area_id' => (int) $this->form['area_id'],
                'address' => $this->form['address'],
                'note' => $this->form['note'],
                'payment_method' => $this->form['payment_method'],
                'bkash_trxid' => $this->form['bkash_trxid'] ?: null,
                'bkash_sender' => $this->form['bkash_sender'] ?: null,
                'bkash_amount' => $this->isBkash() ? $bkashAmountMinor : 0,
                'coupon_code' => $this->form['coupon_code'] ?: null,
                'idempotency_token' => $this->form['idempotency_token'],
                'total' => $pricing['total'],
                'ip' => request()->ip(),
                'meta_pixel_event_id' => $eventId,
            ], $lines, request()->ip());

            $order = app(PlaceOrderAction::class)->execute($data);

            // The success page is public-facing, so grant access only to the
            // browser session that just completed this checkout.
            session()->put('order_success_id', $order->getKey());

            // Fire Meta Pixel Lead event (order placed)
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

            $this->form['idempotency_token'] = Str::random(8);
            $this->pricing = null;

            $this->redirect(route('order.success', $order), navigate: true);
        } catch (\InvalidArgumentException $e) {
            $this->error = $e->getMessage();
        } catch (\Exception $e) {
            $this->error = __('An error occurred. Please try again.');
            logger()->error('Checkout failed', ['error' => $e->getMessage()]);
        } finally {
            $this->processing = false;
        }
    }

    protected function isBkash(): bool
    {
        return $this->form['payment_method'] === PaymentMethod::BkashSendMoney->value;
    }

    public function getCartItemsProperty()
    {
        return app(CartService::class)->get();
    }

    public function getCartCountProperty(): int
    {
        return app(CartService::class)->count();
    }

    public function render()
    {
        return view('livewire.storefront.offer-detail', [
            'offer' => $this->offer,
            'pricing' => $this->pricing,
            'districts' => $this->districts,
            'cartCount' => $this->cartCount,
        ]);
    }
}
