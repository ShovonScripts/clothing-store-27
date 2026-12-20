<div class="min-h-screen bg-[#f8f8f7]">
    @livewire('storefront.cart-drawer')

    @php
        $currencySymbol = config('store.currency_symbol', '৳');
    @endphp

    <div class="container mx-auto max-w-6xl px-4 py-8 md:py-10">
        {{-- Step Progress Bar --}}
        <nav class="mb-6 flex items-center justify-center gap-2 sm:gap-4 text-xs sm:text-sm" aria-label="{{ __('Checkout progress') }}">
            <a href="{{ route('cart.page') }}" class="inline-flex items-center gap-2 font-medium text-emerald-700 hover:underline">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">✓</span>
                <span>{{ __('global.cart') }}</span>
            </a>
            <span class="h-px w-8 sm:w-14 bg-primary" aria-hidden="true"></span>
            <span class="inline-flex items-center gap-2 font-semibold text-primary">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">2</span>
                <span>{{ __('global.checkout') }}</span>
            </span>
            <span class="h-px w-8 sm:w-14 bg-gray-300" aria-hidden="true"></span>
            <span class="inline-flex items-center gap-2 font-medium text-gray-400">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-gray-200 bg-white text-xs font-semibold text-gray-400">3</span>
                <span>{{ __('Confirmed') }}</span>
            </span>
        </nav>

        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-gray-900">{{ __('global.checkout') }}</h1>
                <p class="mt-1 text-sm text-gray-500">{{ __('Enter your delivery details to complete your order.') }}</p>
            </div>
            <a href="{{ route('cart.page') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-gray-700 hover:text-primary transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                {{ __('Back to Cart') }}
            </a>
        </div>

        @if ($items->isEmpty())
            <section class="mx-auto max-w-lg rounded-2xl border border-gray-200 bg-white px-6 py-14 text-center shadow-xs">
                <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-[#f3f2ee] text-gray-500" aria-hidden="true">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 3h2l2.2 11a2 2 0 002 1.6h8.5a2 2 0 001.9-1.4L21 8H6M10 20h.01M18 20h.01"/></svg>
                </div>
                <h2 class="mt-5 text-xl font-semibold text-gray-900">{{ __('Your cart is empty') }}</h2>
                <p class="mt-2 text-sm text-gray-500">{{ __('Add something you love before continuing to checkout.') }}</p>
                <a href="{{ route('shop') }}" class="mt-6 inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-6 text-sm font-semibold text-white hover:bg-primary/90 transition">{{ __('Continue shopping') }}</a>
            </section>
        @else
            @if ($error)
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700" role="alert">{{ $error }}</div>
            @endif
            @error('throttle')
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700" role="alert">{{ $message }}</div>
            @enderror

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-start">
            {{-- Left: Checkout Form --}}
            <div class="lg:col-span-2 space-y-5">
                {{-- 1. Contact Information --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
                    <div class="mb-4 flex items-center gap-2.5">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary">1</span>
                        <h2 class="text-base sm:text-lg font-bold text-gray-900">{{ __('Contact Information') }}</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">{{ __('Full Name') }} <span class="text-red-500">*</span></label>
                            <input type="text" wire:model.defer="form.name" id="name" placeholder="{{ __('e.g., Tanvir Ahmed') }}" class="block w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" required>
                            @error('form.name') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">{{ __('Phone Number') }} <span class="text-red-500">*</span></label>
                            <input type="tel" wire:model.defer="form.phone" id="phone" placeholder="01XXXXXXXXX" class="block w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" required>
                            @error('form.phone') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">{{ __('Email (optional)') }}</label>
                            <input type="email" wire:model.defer="form.email" id="email" placeholder="you@example.com" class="block w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <p class="mt-1 text-xs text-gray-500">{{ __('Enter your email address to automatically receive your PDF invoice.') }}</p>
                            @error('form.email') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                {{-- 2. Delivery Address --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary">2</span>
                            <h2 class="text-base sm:text-lg font-bold text-gray-900">{{ __('Delivery Address') }}</h2>
                        </div>
                        @if ($deliveryZoneLabel)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 border border-blue-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                                {{ $deliveryZoneLabel }}
                                @if ($pricing)
                                    · {{ $pricing['delivery_charge'] === 0 ? __('FREE') : $currencySymbol.number_format($pricing['delivery_charge'] / 100) }}
                                @endif
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="district_id" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">{{ __('District') }} <span class="text-red-500">*</span></label>
                            <select wire:model.live="form.district_id" id="district_id" class="block w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" required>
                                <option value="">{{ __('Select district') }}</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district['id'] }}">{{ $district['name'] }}</option>
                                @endforeach
                            </select>
                            @error('form.district_id') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="area" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">{{ __('Area / Thana / Upazila') }} <span class="text-red-500">*</span></label>
                            <input type="text" wire:model.defer="form.area" id="area" placeholder="{{ __('e.g., Dighalia, Dhanmondi, Mirpur...') }}" class="block w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" required>
                            @error('form.area') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="address" class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">{{ __('Detailed Address (House / Road / Block)') }} <span class="text-red-500">*</span></label>
                        <textarea wire:model.defer="form.address" id="address" rows="3" placeholder="{{ __('House / Road / Landmark / Post office...') }}" class="block w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" required></textarea>
                        @error('form.address') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                </section>

                {{-- Honeypot (hidden from humans) --}}
                <div class="hidden" aria-hidden="true">
                    <label for="website_url">Website</label>
                    <input type="text" wire:model="honeypot" id="website_url" tabindex="-1" autocomplete="off">
                </div>

                {{-- 3. Payment Method --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
                    <div class="mb-4 flex items-center gap-2.5">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary">3</span>
                        <h2 class="text-base sm:text-lg font-bold text-gray-900">{{ __('Payment Method') }}</h2>
                    </div>

                    @php
                        $bkashAvailable = $this->bkashAvailable;
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-colors {{ $form['payment_method'] === 'cod' ? 'border-primary bg-primary/5' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                            <input type="radio" wire:model.live="form.payment_method" value="cod" class="sr-only peer">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                </div>
                                <div>
                                    <span class="text-sm font-semibold text-gray-900">{{ __('Cash on Delivery') }}</span>
                                    <p class="text-xs text-gray-500">{{ __('Pay when you receive your order') }}</p>
                                </div>
                            </div>
                            <span class="h-4 w-4 rounded-full border-2 flex items-center justify-center {{ $form['payment_method'] === 'cod' ? 'border-primary bg-primary' : 'border-gray-300' }}">
                                @if ($form['payment_method'] === 'cod')
                                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                @endif
                            </span>
                        </label>

                        @if ($bkashAvailable)
                            <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-colors {{ $form['payment_method'] === 'bkash_send_money' ? 'border-pink-600 bg-pink-50/70' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                                <input type="radio" wire:model.live="form.payment_method" value="bkash_send_money" class="sr-only peer">
                                <div class="flex items-center gap-3 flex-1">
                                    <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-pink-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18h3" /></svg>
                                    </div>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-900">{{ __('bKash Send Money') }}</span>
                                        <p class="text-xs text-gray-500">{{ __('Pay via bKash, then enter TrxID') }}</p>
                                    </div>
                                </div>
                                <span class="h-4 w-4 rounded-full border-2 flex items-center justify-center {{ $form['payment_method'] === 'bkash_send_money' ? 'border-pink-600 bg-pink-600' : 'border-gray-300' }}">
                                    @if ($form['payment_method'] === 'bkash_send_money')
                                        <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    @endif
                                </span>
                            </label>
                        @endif
                    </div>

                    @if ($showBkashFields)
                        <div class="mt-5 rounded-xl border border-pink-200 bg-pink-50 p-4 sm:p-5" wire:transition>
                            <h3 class="text-sm font-bold text-pink-900 mb-3">{{ __('bKash Payment Details') }}</h3>
                            <x-storefront.bkash-instructions :total="$pricing['total'] ?? null" />

                            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="bkash_trxid" class="block text-xs font-semibold uppercase tracking-wide text-gray-700 mb-1.5">{{ __('TrxID') }} <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model.defer="form.bkash_trxid" id="bkash_trxid" placeholder="C12AB34D" class="block w-full rounded-xl border border-pink-200 bg-white px-3.5 py-2.5 text-sm font-mono uppercase focus:border-pink-600 focus:outline-none focus:ring-2 focus:ring-pink-200" required>
                                    @error('form.bkash_trxid') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="bkash_sender" class="block text-xs font-semibold uppercase tracking-wide text-gray-700 mb-1.5">{{ __('Sender Number') }} <span class="text-red-500">*</span></label>
                                    <input type="tel" wire:model.defer="form.bkash_sender" id="bkash_sender" placeholder="01XXXXXXXXX" class="block w-full rounded-xl border border-pink-200 bg-white px-3.5 py-2.5 text-sm focus:border-pink-600 focus:outline-none focus:ring-2 focus:ring-pink-200" required>
                                    @error('form.bkash_sender') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label for="bkash_amount" class="block text-xs font-semibold uppercase tracking-wide text-gray-700">{{ __('Amount (BDT)') }} <span class="text-red-500">*</span></label>
                                        @if ($pricing)
                                            <button type="button" wire:click="fillBkashAmount" class="text-[11px] font-semibold text-pink-700 underline hover:text-pink-900 cursor-pointer">{{ __('Use exact') }}</button>
                                        @endif
                                    </div>
                                    <input type="number" step="0.01" min="0.01" wire:model.defer="form.bkash_amount" id="bkash_amount" placeholder="{{ $pricing ? number_format($pricing['total'] / 100, 2, '.', '') : '' }}" class="block w-full rounded-xl border border-pink-200 bg-white px-3.5 py-2.5 text-sm tabular-nums focus:border-pink-600 focus:outline-none focus:ring-2 focus:ring-pink-200" required>
                                    @error('form.bkash_amount') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    @endif
                </section>

                {{-- 4. Coupon & Order Notes --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 space-y-5">
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-800 mb-2.5">{{ __('Coupon Code (Optional)') }}</h2>
                        @if ($pricing && $pricing['coupon'])
                            <div class="flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                                <div>
                                    <p class="text-sm font-bold text-emerald-900">{{ $pricing['coupon']['name'] }}</p>
                                    <p class="text-xs text-emerald-700 tabular-nums">{{ __('Discount') }}: −{{ $currencySymbol }}{{ number_format($pricing['coupon']['discount'] / 100) }}</p>
                                </div>
                                <button type="button" wire:click="removeCoupon" class="text-xs font-semibold text-red-600 hover:text-red-800 cursor-pointer">{{ __('Remove') }}</button>
                            </div>
                        @else
                            <div class="flex gap-2">
                                <input type="text" wire:model.defer="form.coupon_code" placeholder="{{ __('Enter coupon code') }}" class="flex-1 rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm uppercase focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                <button type="button" wire:click="applyCoupon" class="rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition cursor-pointer">{{ __('Apply') }}</button>
                            </div>
                            @error('form.coupon_code') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div class="border-t border-gray-100 pt-5">
                        <label for="note" class="block text-sm font-bold uppercase tracking-wide text-gray-800 mb-2">{{ __('Order Notes (Optional)') }}</label>
                        <textarea wire:model.defer="form.note" id="note" rows="2" placeholder="{{ __('Any special instructions for delivery...') }}" class="block w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
                    </div>
                </section>

                {{-- Mobile Submit (mirrors sticky summary button) --}}
                <div class="lg:hidden">
                    <button type="button" wire:click="submit" wire:loading.attr="disabled" wire:target="submit" class="w-full min-h-[52px] rounded-xl bg-primary px-6 text-base font-bold text-white hover:bg-primary/90 active:scale-[0.99] transition disabled:opacity-50 flex items-center justify-center gap-2 cursor-pointer">
                        <span wire:loading.remove wire:target="submit">
                            {{ __('Place Order') }}
                            @if ($pricing)
                                · {{ $currencySymbol }}{{ number_format($pricing['total'] / 100) }}
                            @endif
                        </span>
                        <span wire:loading wire:target="submit" class="inline-flex items-center gap-2"><svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>{{ __('Processing...') }}</span>
                    </button>
                </div>
            </div>

            {{-- Right: Sticky Order Summary --}}
            <aside class="lg:col-span-1">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 lg:sticky lg:top-24">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('Order Summary') }} <span class="text-sm font-medium text-gray-400 tabular-nums">({{ $cartCount }})</span></h2>

                    <div class="space-y-3 mb-5 max-h-72 overflow-y-auto pr-1">
                        @foreach ($items as $item)
                            @php
                                $itemImage = filled($item['image'] ?? null) ? $item['image'] : null;
                                $itemInitials = collect(explode(' ', trim((string) ($item['product_name'] ?? 'RM'))))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                    ->implode('');
                            @endphp
                            <div class="flex gap-3">
                                <div class="h-14 w-12 shrink-0 overflow-hidden rounded-lg border border-gray-100 bg-[#f3f2ee]">
                                    @if ($itemImage)
                                        <img src="{{ $itemImage }}" alt="{{ $item['product_name'] }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-[11px] font-bold text-gray-500">{{ $itemInitials }}</div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $item['product_name'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $item['variant_size'] }} / {{ $item['variant_color'] }} × {{ $item['qty'] }}</p>
                                    <p class="text-sm font-bold text-gray-900 tabular-nums">{{ $currencySymbol }}{{ number_format(($item['price'] * $item['qty']) / 100) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <dl class="space-y-2.5 text-sm border-t border-gray-100 pt-4">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">{{ __('Subtotal') }}</dt>
                            <dd class="font-semibold text-gray-900 tabular-nums">{{ $currencySymbol }}{{ number_format(($pricing['subtotal'] ?? $cartSubtotal) / 100) }}</dd>
                        </div>

                        @if ($pricing && $pricing['discount'] > 0)
                            <div class="flex justify-between text-emerald-700">
                                <dt>{{ __('Discount') }}</dt>
                                <dd class="font-semibold tabular-nums">−{{ $currencySymbol }}{{ number_format($pricing['discount'] / 100) }}</dd>
                            </div>
                        @endif

                        <div class="flex justify-between">
                            <dt class="text-gray-500">
                                {{ __('Delivery') }}
                                @if ($deliveryZoneLabel)
                                    <span class="text-xs text-gray-400">({{ $deliveryZoneLabel }})</span>
                                @endif
                            </dt>
                            <dd class="font-semibold text-gray-900 tabular-nums">
                                @if ($pricing)
                                    @if ($pricing['delivery_charge'] === 0)
                                        <span class="text-emerald-700">{{ __('FREE') }}</span>
                                    @else
                                        {{ $currencySymbol }}{{ number_format($pricing['delivery_charge'] / 100) }}
                                    @endif
                                @else
                                    <span class="text-xs font-medium text-amber-700">{{ __('Select district') }}</span>
                                @endif
                            </dd>
                        </div>

                        <div class="border-t border-gray-100 pt-3 flex items-baseline justify-between">
                            <dt class="font-bold text-gray-900">{{ __('Total') }}</dt>
                            <dd class="text-xl font-bold text-gray-900 tabular-nums">
                                {{ $currencySymbol }}{{ number_format(($pricing['total'] ?? $cartSubtotal) / 100) }}
                            </dd>
                        </div>
                    </dl>

                    <button
                        type="button"
                        wire:click="submit"
                        wire:loading.attr="disabled"
                        wire:target="submit"
                        class="mt-5 w-full min-h-[50px] rounded-xl bg-primary px-6 text-sm font-bold text-white hover:bg-primary/90 active:scale-[0.99] transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <span wire:loading.remove wire:target="submit">{{ __('Place Order') }}</span>
                        <span wire:loading wire:target="submit" class="inline-flex items-center gap-2"><svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>{{ __('Processing...') }}</span>
                    </button>

                    <p class="mt-3 text-center text-[11px] leading-relaxed text-gray-500">
                        {{ __('By placing this order, you agree to our') }}
                        <a href="{{ route('pages.show', 'terms') }}" class="font-medium text-gray-800 underline hover:text-primary">{{ __('Terms of Service') }}</a>
                        {{ __('and') }}
                        <a href="{{ route('pages.show', 'privacy-policy') }}" class="font-medium text-gray-800 underline hover:text-primary">{{ __('Privacy Policy') }}</a>.
                    </p>
                </div>
            </aside>
        </div>
        @endif
    </div>
</div>
