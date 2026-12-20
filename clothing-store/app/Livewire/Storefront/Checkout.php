<?php

declare(strict_types=1);

namespace App\Livewire\Storefront;

use App\Actions\PlaceOrderAction;
use App\Data\CartLineData;
use App\Data\CheckoutData;
use App\Enums\PaymentMethod;
use App\Models\Area;
use App\Models\District;
use App\Services\CartService;
use App\Services\PricingService;
use App\Services\SettingsService;
use App\Support\PhoneNormalizer;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class Checkout extends Component
{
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

    public function getBkashAvailableProperty(): bool
    {
        return app(SettingsService::class)->isBkashConfigured();
    }

    protected $listeners = ['refresh-pricing' => 'calculatePricing'];

    public function mount(): void
    {
        $this->districts = District::where('is_active', true)->orderBy('name')->get(['id', 'name', 'name_bn', 'zone'])->toArray();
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
        $this->resetErrorBag('form.coupon_code');
        $this->form['coupon_code'] = strtoupper(trim((string) $this->form['coupon_code']));

        if ($this->form['coupon_code'] === '') {
            $this->calculatePricing();

            return;
        }

        if (! $this->form['district_id']) {
            $this->addError('form.coupon_code', __('Please select a district first to validate your coupon code.'));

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
            $this->error = null;

            return;
        }

        // Use a default area_id (first active area of the district, or auto-created Sadar) for pricing calculation
        // The actual area text is stored separately for shipping
        $defaultArea = Area::resolveDefaultForDistrict((int) $this->form['district_id']);

        if (! $defaultArea) {
            $this->pricing = null;
            $this->error = __('No delivery areas configured for this district');

            return;
        }

        try {
            $this->pricing = app(PricingService::class)->calculate(
                (int) $this->form['district_id'],
                $defaultArea->id,
                $this->form['coupon_code'] ?: null,
                $this->isBkash() ? 2 : 1,
                null,
                $this->form['phone'] ? PhoneNormalizer::normalize($this->form['phone']) : null,
            );
            $this->error = null;
        } catch (\Exception $e) {
            $this->pricing = null;
            $this->error = $e->getMessage();
        }
    }

    public function submit(): void
    {
        if (app(CartService::class)->get()->isEmpty()) {
            $this->error = __('Your cart is empty');

            return;
        }

        $rateLimitKey = 'checkout:'.sha1((string) request()->ip());
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $this->addError('throttle', __('Too many checkout attempts. Please try again later.'));

            return;
        }

        RateLimiter::hit($rateLimitKey);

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

        $lines = app(CartService::class)->get()->map(fn ($item) => new CartLineData(
            variantId: (int) $item['variant_id'],
            qty: (int) $item['qty'],
        ));

        if ($lines->isEmpty()) {
            $this->error = __('Your cart is empty');

            return;
        }

        // Get default area for pricing calculation
        $defaultArea = Area::resolveDefaultForDistrict((int) $this->form['district_id']);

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
        // This will be used for all client-side events and passed to the server
        // to ensure the server-side Purchase event uses the same event ID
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
                'area_id' => $defaultArea->id,
                'area' => $this->form['area'],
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

    public function fillBkashAmount(): void
    {
        if ($this->pricing && isset($this->pricing['total'])) {
            $this->form['bkash_amount'] = number_format($this->pricing['total'] / 100, 2, '.', '');
        }
    }

    public function getDeliveryZoneLabelProperty(): ?string
    {
        if (! $this->form['district_id']) {
            return null;
        }

        $district = collect($this->districts)->firstWhere('id', (int) $this->form['district_id']);
        if (! $district) {
            return null;
        }

        return match ($district['zone'] ?? 'outside_dhaka') {
            'inside_dhaka' => __('Inside Dhaka'),
            'inside_khulna' => __('Inside Khulna'),
            default => __('Outside Dhaka'),
        };
    }

    public function getCartItemsProperty()
    {
        return app(CartService::class)->get();
    }

    public function getCartCountProperty(): int
    {
        return app(CartService::class)->count();
    }

    public function getCartSubtotalProperty(): int
    {
        return app(CartService::class)->subtotal();
    }

    public function render()
    {
        $items = $this->cartItems;

        return view('livewire.storefront.checkout', [
            'items' => $items,
            'pricing' => $this->pricing,
            'districts' => $this->districts,
            'cartCount' => $items->sum('qty'),
            'cartSubtotal' => (int) $items->sum(fn (array $item): int => ((int) $item['price']) * ((int) $item['qty'])),
            'deliveryZoneLabel' => $this->deliveryZoneLabel,
        ]);
    }
}
