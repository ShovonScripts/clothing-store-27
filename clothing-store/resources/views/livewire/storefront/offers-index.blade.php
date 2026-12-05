<div class="min-h-screen bg-gray-50">
    @php
        $isProduct = $landing->isProductTarget();
        $isCombo = $landing->isComboTarget();
        $targetName = $landing->getTargetDisplayName();
        $youtubeEmbedUrl = $landing->getYoutubeEmbedUrl();
        $activeImage = $gallery[$activeImageIndex] ?? ($gallery[0] ?? null);
        $ctaLabel = $landing->cta_label ?: __('Buy Now');
        $outOfStock = $this->isOutOfStock();
        $bkashAvailable = $this->bkashAvailable;
        $codEnabled = $this->codEnabled;
    @endphp

    <div class="container mx-auto max-w-6xl px-4 py-6 sm:py-10">
        <!-- Promotional Hero Section -->
        <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 p-4 sm:p-6 lg:p-8">
                <!-- Gallery & Media Column -->
                <div class="lg:col-span-6 space-y-4">
                    <div class="relative aspect-[4/5] w-full overflow-hidden rounded-xl bg-gray-100">
                        @if($activeImage)
                            <img src="{{ $activeImage['large'] }}"
                                 alt="{{ $activeImage['alt'] }}"
                                 class="h-full w-full object-cover"
                                 fetchpriority="high">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-gray-300">
                                <svg class="h-20 w-20" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                            </div>
                        @endif

                        @if($discountPercentage > 0)
                            <span class="absolute top-3 left-3 inline-flex items-center rounded-full bg-red-600 px-3 py-1 text-xs sm:text-sm font-bold text-white shadow">
                                {{ $discountPercentage }}% {{ __('OFF') }}
                            </span>
                        @endif

                        <span class="absolute top-3 right-3 inline-flex items-center rounded-full bg-gray-900/80 px-3 py-1 text-xs font-semibold text-white">
                            {{ $isCombo ? __('Combo Bundle') : __('Special Offer') }}
                        </span>
                    </div>

                    @if(count($gallery) > 1)
                        <div class="flex gap-2 overflow-x-auto pb-1" role="list" aria-label="{{ __('Offer gallery') }}">
                            @foreach($gallery as $index => $image)
                                <button type="button"
                                        wire:click="setActiveImage({{ $index }})"
                                        aria-label="{{ __('View image :num', ['num' => $index + 1]) }}"
                                        aria-pressed="{{ $activeImageIndex === $index ? 'true' : 'false' }}"
                                        class="h-16 w-16 sm:h-20 sm:w-20 flex-shrink-0 overflow-hidden rounded-lg border-2 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $activeImageIndex === $index ? 'border-primary' : 'border-transparent hover:border-gray-300' }}">
                                    <img src="{{ $image['thumb'] }}" alt="{{ $image['alt'] }}" class="h-full w-full object-cover" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    @if($youtubeEmbedUrl)
                        <div class="aspect-video w-full overflow-hidden rounded-xl bg-black">
                            <iframe src="{{ $youtubeEmbedUrl }}"
                                    title="{{ $landing->headline }} - {{ __('Video') }}"
                                    class="h-full w-full border-0"
                                    loading="lazy"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen></iframe>
                        </div>
                    @endif
                </div>

                <!-- Offer Details & CTA Column -->
                <div class="lg:col-span-6 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">
                                {{ $isCombo ? __('Exclusive Combo') : __('Featured Product Offer') }}
                            </span>
                            @if($outOfStock)
                                <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    {{ __('Out of Stock') }}
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    {{ __('In Stock') }} ({{ $maxStock }} {{ __('available') }})
                                </span>
                            @endif
                        </div>

                        <div>
                            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 leading-tight">
                                {{ $landing->headline }}
                            </h1>
                            @if($targetName !== $landing->headline)
                                <p class="mt-1.5 text-base sm:text-lg font-medium text-gray-700">
                                    {{ $targetName }}
                                </p>
                            @endif
                        </div>

                        <!-- Pricing Block -->
                        <div class="rounded-xl bg-gray-50 border border-gray-200 p-4 space-y-2">
                            <div class="flex flex-wrap items-baseline gap-3">
                                <span class="text-2xl sm:text-3xl font-extrabold text-gray-900">
                                    ৳{{ number_format($offerUnitPrice / 100, 2) }}
                                </span>

                                @if($regularUnitPrice && $regularUnitPrice > $offerUnitPrice)
                                    <span class="text-base sm:text-lg text-gray-500 line-through">
                                        ৳{{ number_format($regularUnitPrice / 100, 2) }}
                                    </span>
                                    <span class="inline-flex items-center rounded-md bg-red-100 px-2.5 py-0.5 text-xs sm:text-sm font-bold text-red-700">
                                        {{ __('Save') }} ৳{{ number_format($savingsAmount / 100, 2) }} ({{ $discountPercentage }}%)
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-600">
                                {{ __('Cash on Delivery & Manual bKash available across Bangladesh') }}
                            </p>
                        </div>

                        @if($landing->description)
                            <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                                {{ $landing->description }}
                            </p>
                        @endif

                        @if($isCombo && $landing->combo)
                            <div class="rounded-xl border border-gray-200 p-4 space-y-3">
                                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                    {{ __('What is included in this combo') }}
                                </h2>
                                <ul class="divide-y divide-gray-100">
                                    @foreach($landing->combo->items as $item)
                                        <li class="py-2 flex items-center justify-between gap-3 text-sm">
                                            <div class="min-w-0">
                                                <p class="font-medium text-gray-900 truncate">
                                                    {{ $item->product?->getDisplayNameAttribute() ?? __('Product') }}
                                                </p>
                                                @if($item->variant)
                                                    <p class="text-xs text-gray-500">{{ $item->variant->getVariantLabel() }}</p>
                                                @endif
                                            </div>
                                            <span class="flex-shrink-0 font-semibold text-gray-700">× {{ $item->quantity }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if($landing->promo_content)
                            <div class="prose prose-sm sm:prose max-w-none text-gray-700">
                                {!! \Illuminate\Support\Str::markdown($landing->promo_content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                            </div>
                        @endif
                    </div>

                    <!-- Primary Buy Now CTA -->
                    <div class="pt-4 border-t border-gray-100 space-y-3">
                        <button type="button"
                                wire:click="openCheckout"
                                @disabled($outOfStock)
                                class="w-full min-h-[48px] px-6 py-3.5 rounded-xl bg-primary text-white font-semibold text-base sm:text-lg shadow-sm hover:bg-primary/90 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            {{ $outOfStock ? __('Currently Out of Stock') : $ctaLabel }}
                        </button>
                        <div class="grid grid-cols-3 gap-2 text-center text-xs text-gray-600">
                            <div class="rounded-lg bg-gray-50 py-2 px-1">{{ __('Fast Delivery') }}</div>
                            <div class="rounded-lg bg-gray-50 py-2 px-1">{{ __('COD & bKash') }}</div>
                            <div class="rounded-lg bg-gray-50 py-2 px-1">{{ __('Easy Return') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Inline Order Confirmation (Same Page, No Redirect) -->
        @if($completedOrder)
            <section id="offer-order-confirmation" class="mt-8 bg-white rounded-2xl border-2 border-green-500 shadow-sm p-5 sm:p-8" aria-live="polite">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-gray-100">
                    <div class="flex items-start gap-3">
                        <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">{{ __('Order Confirmed!') }}</h2>
                            <p class="text-sm text-gray-600 mt-0.5">
                                {{ __('Order Number') }}: <span class="font-mono font-semibold text-gray-900">{{ $completedOrder['order_number'] }}</span>
                            </p>
                        </div>
                    </div>
                    <span class="inline-flex items-center self-start rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                        {{ $completedOrder['status_label'] }} · {{ $completedOrder['payment_status_label'] }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-6">
                    <div class="space-y-2 text-sm">
                        <h3 class="font-semibold text-gray-900">{{ __('Delivery Details') }}</h3>
                        <p class="text-gray-700">{{ $completedOrder['shipping_name'] }} ({{ $completedOrder['shipping_phone'] }})</p>
                        <p class="text-gray-600">{{ $completedOrder['shipping_address'] }}@if($completedOrder['district_name']), {{ $completedOrder['district_name'] }}@endif</p>
                        <p class="text-gray-600">{{ __('Payment') }}: {{ $completedOrder['payment_method_label'] }}</p>
                    </div>

                    <div class="space-y-2 text-sm">
                        <h3 class="font-semibold text-gray-900">{{ __('Order Summary') }}</h3>
                        @foreach($completedOrder['items'] as $orderedItem)
                            <div class="flex justify-between gap-2 text-gray-700">
                                <span>{{ $orderedItem['name'] }} ({{ $orderedItem['size'] }} / {{ $orderedItem['color'] }}) × {{ $orderedItem['qty'] }}</span>
                                <span class="font-medium">৳{{ number_format($orderedItem['line_total'] / 100, 2) }}</span>
                            </div>
                        @endforeach
                        <div class="border-t border-gray-100 pt-2 space-y-1">
                            <div class="flex justify-between text-gray-600">
                                <span>{{ __('Subtotal') }}</span>
                                <span>৳{{ number_format($completedOrder['subtotal'] / 100, 2) }}</span>
                            </div>
                            @if($completedOrder['discount'] > 0)
                                <div class="flex justify-between text-green-600">
                                    <span>{{ __('Discount') }}</span>
                                    <span>-৳{{ number_format($completedOrder['discount'] / 100, 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-gray-600">
                                <span>{{ __('Delivery Charge') }}</span>
                                <span>৳{{ number_format($completedOrder['delivery_charge'] / 100, 2) }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-base text-gray-900 pt-1">
                                <span>{{ __('Total') }}</span>
                                <span>৳{{ number_format($completedOrder['total'] / 100, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('track.order') }}" class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        {{ __('Track Order') }}
                    </a>
                    <button type="button" wire:click="startNewOrder" class="px-4 py-2.5 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primary/90">
                        {{ __('Place Another Order') }}
                    </button>
                </div>
            </section>
        @endif

        <!-- Same-Page Checkout Form Section -->
        @if($showCheckout && ! $completedOrder)
            <section id="offer-checkout" class="mt-8" aria-labelledby="offer-checkout-heading">
                <div class="mb-4">
                    <h2 id="offer-checkout-heading" class="text-xl sm:text-2xl font-bold text-gray-900">
                        {{ __('Complete Your Order') }}
                    </h2>
                    <p class="text-sm text-gray-600">
                        {{ __('Select your options and enter your delivery details below.') }}
                    </p>
                </div>

                @if($error)
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                        {{ $error }}
                    </div>
                @endif

                @error('throttle')
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                        {{ $message }}
                    </div>
                @enderror

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Left Form Controls -->
                    <div class="lg:col-span-7 space-y-5">
                        <!-- Variant / Combo Options Card -->
                        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 space-y-5">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">
                                {{ $isCombo ? __('Combo Options & Quantity') : __('Select Size, Color & Quantity') }}
                            </h3>

                            @if($isProduct)
                                @if($availableColors->isNotEmpty())
                                    <div>
                                        <span class="block text-sm font-medium text-gray-700 mb-2">{{ __('Color') }}</span>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($availableColors as $colorOption)
                                                <button type="button"
                                                        wire:click="selectColor({{ $colorOption['id'] }})"
                                                        aria-pressed="{{ $selectedColorId === $colorOption['id'] ? 'true' : 'false' }}"
                                                        class="inline-flex items-center gap-2 min-h-[42px] px-3 py-2 rounded-lg border text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedColorId === $colorOption['id'] ? 'border-primary bg-primary/5 text-gray-900' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' }} {{ ! $colorOption['in_stock'] ? 'opacity-60' : '' }}">
                                                    <span class="h-4 w-4 rounded-full border border-gray-300 flex-shrink-0" style="background-color: {{ $colorOption['hex'] }}"></span>
                                                    <span>{{ $colorOption['name'] }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if($availableSizes->isNotEmpty())
                                    <div>
                                        <span class="block text-sm font-medium text-gray-700 mb-2">{{ __('Size') }}</span>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($availableSizes as $sizeOption)
                                                <button type="button"
                                                        wire:click="selectSize('{{ $sizeOption['size'] }}')"
                                                        @disabled(! $sizeOption['in_stock'])
                                                        aria-pressed="{{ $selectedSize === $sizeOption['size'] ? 'true' : 'false' }}"
                                                        class="min-h-[42px] min-w-[48px] px-3.5 py-2 rounded-lg border text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $selectedSize === $sizeOption['size'] ? 'border-primary bg-primary text-white' : 'border-gray-300 bg-white text-gray-800 hover:bg-gray-50' }} disabled:opacity-40 disabled:line-through disabled:cursor-not-allowed">
                                                    {{ $sizeOption['size'] }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if($isCombo && $landing->combo)
                                <div class="space-y-4">
                                    @foreach($landing->combo->items as $item)
                                        @php
                                            $itemVariants = $item->product
                                                ? $item->product->variants->where('is_active', true)
                                                : collect();
                                        @endphp
                                        <div class="rounded-lg border border-gray-200 p-3.5 space-y-2">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-sm font-semibold text-gray-900">
                                                    {{ $item->product?->getDisplayNameAttribute() ?? __('Product') }}
                                                </span>
                                                <span class="text-xs font-medium text-gray-600">
                                                    {{ __('Qty') }}: {{ $item->quantity }} × {{ $quantity }} = {{ $item->quantity * $quantity }}
                                                </span>
                                            </div>

                                            @if($item->product_variant_id && $item->variant)
                                                <p class="text-xs text-gray-600">
                                                    {{ __('Fixed Variant') }}: <span class="font-medium text-gray-900">{{ $item->variant->getVariantLabel() }}</span>
                                                    ({{ $item->variant->stock }} {{ __('in stock') }})
                                                </p>
                                            @else
                                                <div>
                                                    <label for="combo-item-{{ $item->id }}" class="block text-xs font-medium text-gray-700 mb-1">
                                                        {{ __('Choose Size / Color') }}
                                                    </label>
                                                    <select id="combo-item-{{ $item->id }}"
                                                            wire:model.live="comboVariantSelections.{{ $item->id }}"
                                                            class="w-full min-h-[42px] px-3 py-2 rounded-lg border border-gray-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                                                        @foreach($itemVariants as $variant)
                                                            <option value="{{ $variant->id }}" @disabled($variant->stock < $item->quantity)>
                                                                {{ $variant->getVariantLabel() }} — {{ $variant->stock > 0 ? $variant->stock.' '.__('in stock') : __('Out of stock') }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Quantity -->
                            <div>
                                <label for="offer-quantity" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Quantity') }}</label>
                                <div class="inline-flex items-center rounded-lg border border-gray-300 bg-white">
                                    <button type="button"
                                            wire:click="decrementQuantity"
                                            @disabled($quantity <= 1)
                                            aria-label="{{ __('Decrease quantity') }}"
                                            class="h-11 w-11 flex items-center justify-center text-lg font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-40">
                                        −
                                    </button>
                                    <input id="offer-quantity"
                                           type="number"
                                           min="1"
                                           max="{{ max(1, $maxStock) }}"
                                           wire:model.live="quantity"
                                           class="h-11 w-16 border-x border-gray-300 text-center text-sm font-semibold text-gray-900 focus:outline-none">
                                    <button type="button"
                                            wire:click="incrementQuantity"
                                            @disabled($quantity >= max(1, $maxStock))
                                            aria-label="{{ __('Increase quantity') }}"
                                            class="h-11 w-11 flex items-center justify-center text-lg font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-40">
                                        +
                                    </button>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ __('Max available: :count', ['count' => $maxStock]) }}
                                </p>
                            </div>
                        </div>

                        <!-- Contact & Delivery Details -->
                        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 space-y-4">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">{{ __('Delivery Information') }}</h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="offer-name" class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ __('Full Name') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input id="offer-name" type="text" wire:model.blur="form.name" required
                                           class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                    @error('form.name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="offer-phone" class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ __('Phone Number') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input id="offer-phone" type="tel" wire:model.blur="form.phone" required placeholder="01XXXXXXXXX"
                                           class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                    @error('form.phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <!-- Delivery Zone -->
                            <div>
                                <span class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Delivery Zone') }} <span class="text-red-500">*</span>
                                </span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($zoneCharges as $zoneKey => $zoneInfo)
                                        <label class="flex items-center justify-between p-3.5 border-2 rounded-xl cursor-pointer transition-colors {{ $form['delivery_zone'] === $zoneKey ? 'border-primary bg-primary/5' : 'border-gray-200 hover:bg-gray-50' }}">
                                            <span class="flex items-center gap-2.5">
                                                <input type="radio" wire:model.live="form.delivery_zone" value="{{ $zoneKey }}" class="h-4 w-4 text-primary">
                                                <span>
                                                    <span class="block text-sm font-semibold text-gray-900">{{ $zoneInfo['label'] }}</span>
                                                    <span class="block text-xs text-gray-500">{{ $zoneInfo['days'] }}</span>
                                                </span>
                                            </span>
                                            <span class="text-sm font-bold text-gray-900">৳{{ number_format($zoneInfo['charge'] / 100, 0) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('form.delivery_zone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="offer-district" class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ __('District') }} <span class="text-red-500">*</span>
                                    </label>
                                    <select id="offer-district" wire:model.live="form.district_id" required
                                            class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                                        <option value="">{{ __('Select district') }}</option>
                                        @foreach($districts as $district)
                                            <option value="{{ $district['id'] }}">{{ $district['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('form.district_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="offer-area" class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ __('Area / Thana') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input id="offer-area" type="text" wire:model.blur="form.area" required placeholder="e.g., Dhanmondi, Mirpur..."
                                           class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                    @error('form.area') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="offer-address" class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ __('Full Delivery Address') }} <span class="text-red-500">*</span>
                                </label>
                                <textarea id="offer-address" rows="2" wire:model.blur="form.address" required placeholder="House, Road, Block, Landmark..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                                @error('form.address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="offer-note" class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ __('Order Note (Optional)') }}
                                </label>
                                <input id="offer-note" type="text" wire:model.blur="form.note" placeholder="Any delivery note..."
                                       class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>

                            <!-- Honeypot -->
                            <div class="hidden" aria-hidden="true">
                                <label for="offer-website">Website</label>
                                <input id="offer-website" type="text" wire:model="honeypot" tabindex="-1" autocomplete="off">
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 space-y-4">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">
                                {{ __('Payment Method') }} <span class="text-red-500">*</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @if($codEnabled)
                                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-colors {{ $form['payment_method'] === 'cod' ? 'border-primary bg-primary/5' : 'border-gray-200 hover:bg-gray-50' }}">
                                        <input type="radio" wire:model.live="form.payment_method" value="cod" class="h-4 w-4 text-primary">
                                        <div>
                                            <span class="block text-sm font-semibold text-gray-900">{{ __('Cash on Delivery') }}</span>
                                            <span class="block text-xs text-gray-500">{{ __('Pay cash upon delivery') }}</span>
                                        </div>
                                    </label>
                                @endif

                                @if($bkashAvailable)
                                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-colors {{ $form['payment_method'] === 'bkash_send_money' ? 'border-primary bg-primary/5' : 'border-gray-200 hover:bg-gray-50' }}">
                                        <input type="radio" wire:model.live="form.payment_method" value="bkash_send_money" class="h-4 w-4 text-primary">
                                        <div>
                                            <span class="block text-sm font-semibold text-gray-900">{{ __('bKash Send Money') }}</span>
                                            <span class="block text-xs text-gray-500">{{ __('Manual bKash transfer + TrxID') }}</span>
                                        </div>
                                    </label>
                                @endif
                            </div>
                            @error('form.payment_method') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                            @if($showBkashFields && $bkashAvailable)
                                <div class="rounded-xl border border-pink-200 bg-pink-50 p-4 space-y-4">
                                    <div class="text-sm text-pink-900 space-y-1">
                                        <p class="font-semibold">
                                            {{ __('Store bKash Number') }}: <span class="font-mono">{{ settings('bkash_number') }}</span>
                                        </p>
                                        <p class="text-xs text-pink-800">
                                            {{ app()->getLocale() === 'bn' ? settings('bkash_instructions_bn') : settings('bkash_instructions_en') }}
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <div>
                                            <label for="offer-bkash-sender" class="block text-xs font-medium text-pink-900 mb-1">
                                                {{ __('Sender Number') }} <span class="text-red-500">*</span>
                                            </label>
                                            <input id="offer-bkash-sender" type="tel" wire:model.blur="form.bkash_sender" placeholder="01XXXXXXXXX" required
                                                   class="w-full min-h-[42px] px-3 py-2 border border-pink-200 bg-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                                            @error('form.bkash_sender') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                        </div>

                                        <div>
                                            <label for="offer-bkash-trxid" class="block text-xs font-medium text-pink-900 mb-1">
                                                {{ __('TrxID') }} <span class="text-red-500">*</span>
                                            </label>
                                            <input id="offer-bkash-trxid" type="text" wire:model.blur="form.bkash_trxid" placeholder="C12AB34D" required
                                                   class="w-full min-h-[42px] px-3 py-2 border border-pink-200 bg-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                                            @error('form.bkash_trxid') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                        </div>

                                        <div>
                                            <label for="offer-bkash-amount" class="block text-xs font-medium text-pink-900 mb-1">
                                                {{ __('Amount Sent (BDT)') }} <span class="text-red-500">*</span>
                                            </label>
                                            <input id="offer-bkash-amount" type="number" step="0.01" min="0.01" wire:model.blur="form.bkash_amount"
                                                   placeholder="{{ $pricing ? number_format($pricing['total'] / 100, 2, '.', '') : '' }}" required
                                                   class="w-full min-h-[42px] px-3 py-2 border border-pink-200 bg-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                                            @error('form.bkash_amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Right Sticky Order Summary & Submit -->
                    <div class="lg:col-span-5">
                        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 space-y-5 lg:sticky lg:top-24" aria-live="polite">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">{{ __('Order Summary') }}</h3>

                            <div class="flex items-start justify-between gap-3 pb-4 border-b border-gray-100 text-sm">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $targetName }}</p>
                                    @if($isProduct && $selectedVariant)
                                        <p class="text-xs text-gray-500">{{ $selectedVariant->getVariantLabel() }} × {{ $quantity }}</p>
                                    @elseif($isCombo)
                                        <p class="text-xs text-gray-500">{{ __('Combo Bundle') }} × {{ $quantity }}</p>
                                    @endif
                                </div>
                                <span class="font-semibold text-gray-900">
                                    ৳{{ number_format(($offerUnitPrice * $quantity) / 100, 2) }}
                                </span>
                            </div>

                            <!-- Optional Coupon -->
                            <div>
                                @if($pricing && $pricing['coupon'])
                                    <div class="flex items-center justify-between rounded-lg bg-green-50 border border-green-200 p-3 text-sm">
                                        <div>
                                            <p class="font-medium text-green-800">{{ $pricing['coupon']['code'] }}</p>
                                            <p class="text-xs text-green-700">-৳{{ number_format($pricing['coupon']['discount'] / 100, 2) }}</p>
                                        </div>
                                        <button type="button" wire:click="removeCoupon" class="text-xs font-medium text-red-600 hover:underline">{{ __('Remove') }}</button>
                                    </div>
                                @else
                                    <label for="offer-coupon" class="sr-only">{{ __('Coupon Code') }}</label>
                                    <div class="flex gap-2">
                                        <input id="offer-coupon" type="text" wire:model.blur="form.coupon_code" placeholder="{{ __('Coupon code (optional)') }}"
                                               class="flex-1 min-h-[42px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                        <button type="button" wire:click="applyCoupon" class="min-h-[42px] px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            {{ __('Apply') }}
                                        </button>
                                    </div>
                                    @error('form.coupon_code')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                @endif
                            </div>

                            @if($pricing)
                                <dl class="space-y-2 text-sm border-t border-gray-100 pt-4">
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600">{{ __('Subtotal') }}</dt>
                                        <dd class="font-medium text-gray-900">৳{{ number_format($pricing['subtotal'] / 100, 2) }}</dd>
                                    </div>
                                    @if($pricing['discount'] > 0)
                                        <div class="flex justify-between text-green-600">
                                            <dt>{{ __('Coupon Discount') }}</dt>
                                            <dd class="font-medium">-৳{{ number_format($pricing['discount'] / 100, 2) }}</dd>
                                        </div>
                                    @endif
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600">{{ __('Delivery Charge') }}</dt>
                                        <dd class="font-medium text-gray-900">৳{{ number_format($pricing['delivery_charge'] / 100, 2) }}</dd>
                                    </div>
                                    <div class="flex justify-between border-t border-gray-100 pt-3 text-base font-bold text-gray-900">
                                        <dt>{{ __('Order Total') }}</dt>
                                        <dd>৳{{ number_format($pricing['total'] / 100, 2) }}</dd>
                                    </div>
                                </dl>
                            @else
                                <p class="text-sm text-gray-500">{{ __('Select district and options to calculate total.') }}</p>
                            @endif

                            <button type="button"
                                    wire:click="submit"
                                    wire:loading.attr="disabled"
                                    wire:target="submit"
                                    @disabled($outOfStock)
                                    class="w-full min-h-[48px] px-6 py-3.5 rounded-xl bg-primary text-white font-semibold text-base shadow-sm hover:bg-primary/90 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                                <span wire:loading.remove wire:target="submit">{{ __('Confirm Order') }}</span>
                                <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    {{ __('Placing Order...') }}
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('offers:scroll-to-checkout', function () {
        requestAnimationFrame(function () {
            var el = document.getElementById('offer-checkout');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    document.addEventListener('offers:scroll-to-confirmation', function () {
        requestAnimationFrame(function () {
            var el = document.getElementById('offer-order-confirmation');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>
@endpush
