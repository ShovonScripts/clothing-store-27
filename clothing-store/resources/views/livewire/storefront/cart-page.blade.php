<div class="min-h-screen bg-[#f8f8f7]">
    @livewire('storefront.cart-drawer')

    @php
        $currencySymbol = config('store.currency_symbol', '৳');
        $dhakaFee = app(\App\Services\SettingsService::class)->deliveryInsideDhaka();
        $khulnaFee = app(\App\Services\SettingsService::class)->deliveryInsideKhulna();
        $outsideFee = app(\App\Services\SettingsService::class)->deliveryOutsideDhaka();
        $freeOver = app(\App\Services\SettingsService::class)->freeDeliveryOver();
    @endphp

    <main class="container mx-auto max-w-6xl px-4 py-8 md:py-10">
        {{-- Step Progress Bar --}}
        <nav class="mb-6 flex items-center justify-center gap-2 sm:gap-4 text-xs sm:text-sm" aria-label="{{ __('Checkout progress') }}">
            <span class="inline-flex items-center gap-2 font-semibold text-primary">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">1</span>
                <span>{{ __('global.cart') }}</span>
            </span>
            <span class="h-px w-8 sm:w-14 bg-gray-300" aria-hidden="true"></span>
            <a href="{{ route('checkout') }}" class="inline-flex items-center gap-2 font-medium text-gray-500 hover:text-primary transition">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-gray-300 bg-white text-xs font-semibold text-gray-500">2</span>
                <span>{{ __('global.checkout') }}</span>
            </a>
            <span class="h-px w-8 sm:w-14 bg-gray-300" aria-hidden="true"></span>
            <span class="inline-flex items-center gap-2 font-medium text-gray-400">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-gray-200 bg-white text-xs font-semibold text-gray-400">3</span>
                <span>{{ __('Confirmed') }}</span>
            </span>
        </nav>

        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-gray-900">
                    {{ __('Shopping Cart') }}
                    <span class="text-lg font-medium text-gray-400 tabular-nums">({{ $count }})</span>
                </h1>
                <p class="mt-1 text-sm text-gray-500">{{ __('Review your items before proceeding to checkout.') }}</p>
            </div>
            @if ($items->isNotEmpty())
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-gray-700 hover:text-primary transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    {{ __('Continue Shopping') }}
                </a>
            @endif
        </div>

        @if ($items->isEmpty())
            <section class="mx-auto max-w-lg rounded-2xl border border-gray-200 bg-white px-6 py-14 text-center shadow-xs">
                <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-[#f3f2ee] text-gray-500" aria-hidden="true">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 3h2l2.2 11a2 2 0 002 1.6h8.5a2 2 0 001.9-1.4L21 8H6M10 20h.01M18 20h.01"/>
                    </svg>
                </div>
                <h2 class="mt-5 text-xl font-semibold text-gray-900">{{ __('Your cart is empty') }}</h2>
                <p class="mt-2 text-sm text-gray-500">{{ __('Explore our denim & winter collection to add items you love.') }}</p>
                <a href="{{ route('shop') }}" class="mt-6 inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-6 text-sm font-semibold text-white hover:bg-primary/90 transition">
                    {{ __('Browse Shop') }}
                </a>
            </section>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-start">
                {{-- Left: Cart Items --}}
                <div class="lg:col-span-2 space-y-4">
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
                        <div class="divide-y divide-gray-100">
                            @foreach ($items as $item)
                                @php
                                    $itemImage = filled($item['image'] ?? null) ? $item['image'] : null;
                                    $itemInitials = collect(explode(' ', trim((string) ($item['product_name'] ?? 'RM'))))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                        ->implode('');
                                    $lineTotal = ((int) $item['price'] * (int) $item['qty']) / 100;
                                    $unitPrice = ((int) $item['price']) / 100;
                                @endphp
                                <div wire:key="cart-item-{{ $item['variant_id'] }}" class="flex gap-4 p-4 sm:p-5">
                                    {{-- Thumbnail --}}
                                    <div class="h-24 w-20 sm:h-28 sm:w-22 shrink-0 overflow-hidden rounded-xl border border-gray-100 bg-[#f3f2ee]">
                                        @if ($itemImage)
                                            <img src="{{ $itemImage }}" alt="{{ $item['product_name'] }}" class="h-full w-full object-cover" loading="lazy">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-sm font-bold tracking-wider text-gray-500">
                                                {{ $itemInitials }}
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Details --}}
                                    <div class="flex flex-1 min-w-0 flex-col justify-between">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 line-clamp-2">
                                                    {{ $item['product_name'] }}
                                                </h3>
                                                <div class="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-gray-500">
                                                    @if(! empty($item['variant_size']))
                                                        <span class="rounded bg-gray-100 px-2 py-0.5 font-medium text-gray-700">{{ __('Size') }}: {{ $item['variant_size'] }}</span>
                                                    @endif
                                                    @if(! empty($item['variant_color']))
                                                        <span class="rounded bg-gray-100 px-2 py-0.5 font-medium text-gray-700">{{ $item['variant_color'] }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <button
                                                type="button"
                                                wire:click="remove({{ $item['variant_id'] }})"
                                                class="rounded-lg p-1.5 text-gray-400 hover:bg-red-50 hover:text-red-600 transition cursor-pointer"
                                                aria-label="{{ __('Remove item') }}: {{ $item['product_name'] }}"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>

                                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                            {{-- Qty Stepper --}}
                                            <div class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-50">
                                                <button
                                                    type="button"
                                                    wire:click="updateQty({{ $item['variant_id'] }}, {{ $item['qty'] - 1 }})"
                                                    wire:loading.attr="disabled"
                                                    class="inline-flex h-8 w-8 items-center justify-center text-gray-600 hover:bg-gray-100 rounded-l-lg transition cursor-pointer"
                                                    aria-label="{{ __('Decrease quantity') }}"
                                                >
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                                </button>
                                                <span class="w-9 text-center text-sm font-semibold text-gray-900 tabular-nums">{{ $item['qty'] }}</span>
                                                <button
                                                    type="button"
                                                    wire:click="updateQty({{ $item['variant_id'] }}, {{ $item['qty'] + 1 }})"
                                                    wire:loading.attr="disabled"
                                                    class="inline-flex h-8 w-8 items-center justify-center text-gray-600 hover:bg-gray-100 rounded-r-lg transition cursor-pointer"
                                                    aria-label="{{ __('Increase quantity') }}"
                                                >
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                </button>
                                            </div>

                                            {{-- Price --}}
                                            <div class="text-right tabular-nums">
                                                <p class="text-sm sm:text-base font-bold text-gray-900">{{ $currencySymbol }}{{ number_format($lineTotal) }}</p>
                                                @if ($item['qty'] > 1)
                                                    <p class="text-[11px] text-gray-500">{{ $currencySymbol }}{{ number_format($unitPrice) }} {{ __('each') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between border-t border-gray-100 bg-gray-50 px-5 py-3">
                            <span class="text-xs text-gray-500 tabular-nums">{{ $count }} {{ $count === 1 ? __('item in cart') : __('items in cart') }}</span>
                            <button
                                type="button"
                                wire:click="clear"
                                wire:confirm="{{ __('Remove all items from your cart?') }}"
                                class="text-xs font-semibold text-red-600 hover:text-red-800 transition cursor-pointer"
                            >
                                {{ __('Clear Cart') }}
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Right: Sticky Order Summary --}}
                <aside class="lg:col-span-1">
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 lg:sticky lg:top-24">
                        <h2 class="text-lg font-bold text-gray-900">{{ __('Order Summary') }}</h2>

                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-500">{{ __('Subtotal') }} ({{ $count }})</dt>
                                <dd class="font-semibold text-gray-900 tabular-nums">{{ $currencySymbol }}{{ number_format($subtotal / 100) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500">{{ __('Delivery') }}</dt>
                                <dd class="text-right text-xs font-medium text-gray-600">
                                    @if ($freeOver > 0 && $subtotal >= $freeOver)
                                        <span class="rounded bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">{{ __('FREE') }}</span>
                                    @else
                                        {{ __('Calculated at checkout') }}
                                    @endif
                                </dd>
                            </div>
                            <div class="border-t border-gray-100 pt-3 flex items-baseline justify-between">
                                <dt class="font-semibold text-gray-900">{{ __('Estimated Total') }}</dt>
                                <dd class="text-xl font-bold text-gray-900 tabular-nums">{{ $currencySymbol }}{{ number_format($subtotal / 100) }}</dd>
                            </div>
                        </dl>

                        <a
                            href="{{ route('checkout') }}"
                            class="mt-5 inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-xl bg-primary px-6 text-sm font-bold text-white hover:bg-primary/90 active:scale-[0.99] transition"
                        >
                            <span>{{ __('Proceed to Checkout') }}</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>

                        {{-- Delivery Rates Quick Reference --}}
                        <div class="mt-5 rounded-xl border border-gray-100 bg-gray-50 p-3.5 text-xs text-gray-600">
                            <p class="font-semibold text-gray-800 mb-2">{{ __('Delivery Charges') }}</p>
                            <ul class="space-y-1 tabular-nums">
                                <li class="flex justify-between"><span>{{ __('Inside Dhaka') }}</span><span class="font-semibold text-gray-900">{{ $currencySymbol }}{{ $dhakaFee }}</span></li>
                                <li class="flex justify-between"><span>{{ __('Inside Khulna') }}</span><span class="font-semibold text-gray-900">{{ $currencySymbol }}{{ $khulnaFee }}</span></li>
                                <li class="flex justify-between"><span>{{ __('Outside Dhaka') }}</span><span class="font-semibold text-gray-900">{{ $currencySymbol }}{{ $outsideFee }}</span></li>
                            </ul>
                        </div>

                        <div class="mt-4 flex items-center justify-center gap-4 text-[11px] font-medium text-gray-500">
                            <span class="inline-flex items-center gap-1">
                                <svg class="h-3.5 w-3.5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                {{ __('COD & bKash') }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="h-3.5 w-3.5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l7 4v6c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-4z"/></svg>
                                {{ __('Secure Checkout') }}
                            </span>
                        </div>
                    </div>
                </aside>
            </div>
        @endif
    </main>
</div>
