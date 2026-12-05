@extends('layouts.app')

@push('styles')
<style>
    .product-gallery {
        position: relative;
    }

    .gallery-main {
        aspect-ratio: 4/5;
        border-radius: 1rem;
        overflow: hidden;
        background: #f3f4f6;
    }

    .gallery-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .gallery-thumbs {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }

    .gallery-thumb {
        flex-shrink: 0;
        width: 80px;
        aspect-ratio: 4/5;
        border-radius: 0.5rem;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
        transition: border-color 0.2s;
    }

    .gallery-thumb.active {
        border-color: #2563eb;
    }

    .gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-wrapper {
        aspect-ratio: 16/9;
        border-radius: 1rem;
        overflow: hidden;
        background: #000;
        margin-top: 1rem;
    }

    .video-wrapper iframe {
        width: 100%;
        height: 100%;
        border: none;
    }

    .price-display {
        display: flex;
        align-items: baseline;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .current-price {
        font-size: 2rem;
        font-weight: 700;
        color: #111827;
    }

    .original-price {
        font-size: 1.25rem;
        color: #9ca3af;
        text-decoration: line-through;
    }

    .discount-badge {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 1.125rem;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 9999px;
    }

    .badge-combo {
        background: linear-gradient(135deg, #8b5cf6, #a855f7);
        color: white;
    }

    .badge-featured {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .badge-promo {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }

    .variant-option {
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
        min-width: 60px;
    }

    .variant-option:hover {
        border-color: #2563eb;
        background: #eff6ff;
    }

    .variant-option.selected {
        border-color: #2563eb;
        background: #2563eb;
        color: white;
    }

    .variant-option.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .stock-in {
        background: #dcfce7;
        color: #166534;
    }

    .stock-low {
        background: #fef3c7;
        color: #92400e;
    }

    .stock-out {
        background: #fee2e2;
        color: #991b1b;
    }

    .qty-selector {
        display: flex;
        align-items: center;
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        overflow: hidden;
    }

    .qty-btn {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f9fafb;
        color: #374151;
        font-size: 1.25rem;
        transition: all 0.2s;
    }

    .qty-btn:hover:not(:disabled) {
        background: #e5e7eb;
    }

    .qty-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .qty-input {
        width: 60px;
        text-align: center;
        border: none;
        outline: none;
        font-size: 1rem;
        font-weight: 600;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        font-weight: 600;
        padding: 1rem 2rem;
        border-radius: 0.75rem;
        font-size: 1.125rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        width: 100%;
    }

    .btn-primary:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4);
    }

    .btn-primary:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .specs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .spec-item {
        background: #f9fafb;
        border-radius: 0.75rem;
        padding: 1.5rem;
    }

    .spec-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.25rem;
    }

    .spec-value {
        font-size: 1rem;
        font-weight: 600;
        color: #111827;
    }

    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
    }

    .accordion-content.open {
        max-height: 500px;
        transition: max-height 0.3s ease-in;
    }

    .accordion-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 1rem;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        font-weight: 500;
        color: #111827;
        cursor: pointer;
        text-align: left;
    }

    .accordion-trigger:hover {
        background: #f3f4f6;
    }

    .accordion-icon {
        transition: transform 0.2s;
    }

    .accordion-trigger[aria-expanded="true"] .accordion-icon {
        transform: rotate(180deg);
    }

    .combo-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        transition: all 0.2s;
    }

    .combo-item:hover {
        background: #f3f4f6;
    }

    .combo-item-image {
        width: 80px;
        aspect-ratio: 4/5;
        border-radius: 0.5rem;
        overflow: hidden;
        flex-shrink: 0;
    }

    .combo-item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .combo-item-info {
        flex: 1;
        min-width: 0;
    }

    .combo-item-name {
        font-weight: 600;
        color: #111827;
        margin-bottom: 0.25rem;
    }

    .combo-item-variant {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .combo-item-qty {
        color: #6b7280;
        font-size: 0.875rem;
    }

    .combo-item-price {
        font-weight: 600;
        color: #111827;
    }

    .savings-highlight {
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border: 1px solid #86efac;
        border-radius: 1rem;
        padding: 1.5rem;
        margin: 1.5rem 0;
    }

    .savings-amount {
        font-size: 2rem;
        font-weight: 700;
        color: #166534;
    }

    .savings-label {
        color: #166534;
        font-weight: 500;
    }

    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
    }

    .accordion-content.open {
        max-height: 500px;
        transition: max-height 0.3s ease-in;
    }

    .accordion-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 1rem;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        font-weight: 500;
        color: #111827;
        cursor: pointer;
        text-align: left;
    }

    .accordion-trigger:hover {
        background: #f3f4f6;
    }

    .accordion-icon {
        transition: transform 0.2s;
    }

    .accordion-trigger[aria-expanded="true"] .accordion-icon {
        transform: rotate(180deg);
    }

    @media (max-width: 768px) {
        .product-gallery {
            margin: 0 -1rem;
        }

        .gallery-main {
            border-radius: 0;
        }
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-white">
    @if($errors->any())
        <div class="fixed top-4 right-4 z-50 max-w-md">
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 shadow-lg" role="alert">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="min-h-screen bg-gray-50">
        <!-- Breadcrumb -->
        <nav class="bg-white border-b border-gray-100" aria-label="Breadcrumb">
            <div class="container mx-auto px-4 py-3">
                <ol class="flex items-center gap-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-primary">{{ __('Home') }}</a></li>
                    <li aria-hidden="true"><svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></li>
                    <li><a href="{{ route('offers.index') }}" class="text-gray-500 hover:text-primary">{{ __('Products & Combos') }}</a></li>
                    <li aria-hidden="true"><svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></li>
                    <li aria-current="page" class="text-gray-900 font-medium truncate max-w-xs">{{ $combo->getDisplayNameAttribute() }}</li>
                </ol>
            </div>
        </nav>

        <main class="container mx-auto px-4 py-8">
            @if($error)
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg" role="alert">
                    {{ $error }}
                </div>
            @endif

            <div class="grid lg:grid-cols-12 gap-8">
                <!-- Product Gallery -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Image Gallery -->
                    <div class="product-gallery">
                        <div class="gallery-main">
                            @if($combo->getFirstImageUrl('large'))
                                <img src="{{ $combo->getFirstImageUrl('large') }}" alt="{{ $combo->getDisplayNameAttribute() }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                    <svg class="w-24 h-24 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        @if($combo->getMedia('gallery')->count() > 1)
                            <div class="gallery-thumbs" role="list">
                                @foreach($combo->getMedia('gallery') as $index => $media)
                                    <button type="button"
                                            class="gallery-thumb {{ $loop->first ? 'active' : '' }}"
                                            wire:click="setCurrentImage({{ $loop->index }})"
                                            aria-label="{{ $media->getCustomProperty('alt') ?? $combo->getDisplayNameAttribute() }} - {{ __('Image') }} {{ $loop->iteration }}"
                                            role="listitem">
                                        <img src="{{ $media->getUrl('thumb') }}" alt="" class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- YouTube Video -->
                    @if($combo->offer && $combo->offer->getYoutubeEmbedUrl())
                        <div class="video-wrapper">
                            <iframe src="{{ $combo->offer->getYoutubeEmbedUrl() }}"
                                    title="{{ $combo->getDisplayNameAttribute() }} - {{ __('Video') }}"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen>
                            </iframe>
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="space-y-6">
                    <!-- Badges -->
                    <div class="flex flex-wrap gap-2">
                        <span class="badge badge-combo">{{ __('Combo') }}</span>

                        @if($combo->is_featured)
                            <span class="badge badge-featured">{{ __('Featured') }}</span>
                        @endif

                        @if($combo->promo_ends_at && $combo->promo_ends_at > now())
                            <span class="badge badge-promo">{{ __('Limited Time Offer') }}</span>
                        @endif
                    </div>

                    <!-- Title & Price -->
                    <div class="space-y-2">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $combo->getDisplayNameAttribute() }}</h1>

                        <div class="price-display">
                            <span class="current-price">{{ number_format($combo->getEffectivePrice() / 100, 2) }} {{ config('store.currency', 'BDT') }}</span>

                            @if($combo->individual_total_price > 0 && $combo->combo_price < $combo->individual_total_price)
                                <span class="original-price">{{ number_format($combo->individual_total_price / 100, 2) }} {{ config('store.currency', 'BDT') }}</span>
                                <span class="discount-badge">{{ $combo->getSavingsPercentage() }}% {{ __('OFF') }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Short Description -->
                    @if($combo->short_description)
                        <div class="prose prose-gray max-w-none text-gray-600">
                            {{ $combo->short_description }}
                        </div>
                    @endif
                </div>

                <!-- Combo Items -->
                <div class="space-y-4 mt-6">
                    <h2 class="text-xl font-bold text-gray-900">{{ __('Combo Includes') }}</h2>
                    <div class="space-y-3">
                        @foreach($combo->items as $index => $item)
                            <div class="combo-item">
                                <div class="combo-item-image">
                                    @if($item->product->getFirstImageUrl('thumb'))
                                        <img src="{{ $item->product->getFirstImageUrl('thumb') }}" alt="{{ $item->getDisplayNameAttribute() }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                            <svg class="w-12 h-12 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="combo-item-info">
                                    <h3 class="combo-item-name">{{ $item->getDisplayNameAttribute() }}</h3>
                                    <p class="combo-item-variant">{{ $item->variant?->getVariantLabel() ?? $item->product->getDisplayNameAttribute() }}</p>
                                    <p class="combo-item-qty">Qty: {{ $item->quantity }}</p>
                                </div>

                                <span class="combo-item-price">
                                    {{ number_format($item->getLineTotal() / 100, 2) }} {{ config('store.currency', 'BDT') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Savings Highlight -->
                @if($combo->getSavingsPercentage() > 0)
                    <div class="savings-highlight">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="savings-label">{{ __('You Save') }}</div>
                                <div class="savings-amount">{{ number_format($combo->savings_amount / 100, 2) }} {{ config('store.currency', 'BDT') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="savings-amount text-3xl">{{ $combo->getSavingsPercentage() }}%</div>
                                <div class="savings-label">{{ __('OFF') }}</div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Variants & Purchase -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-6 sticky top-24 space-y-6">
                <!-- Price Summary -->
                <div class="space-y-4">
                    <div class="flex items-baseline justify-between">
                        <span class="text-gray-600">{{ __('Combo Price') }}</span>
                        <span class="text-2xl font-bold text-gray-900">
                            {{ number_format($combo->getEffectivePrice() / 100, 2) }} {{ config('store.currency', 'BDT') }}
                        </span>
                    </div>

                    @if($combo->individual_total_price > 0 && $combo->combo_price < $combo->individual_total_price)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500 line-through">{{ number_format($combo->individual_total_price / 100, 2) }} {{ config('store.currency', 'BDT') }}</span>
                            <span class="text-green-600 font-semibold">{{ $combo->getSavingsPercentage() }}% {{ __('OFF') }}</span>
                        </div>
                    @endif
                </div>

                <!-- Savings Highlight -->
                @if($combo->getSavingsPercentage() > 0)
                    <div class="savings-highlight">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="savings-label">{{ __('You Save') }}</div>
                                <div class="savings-amount">{{ number_format($combo->savings_amount / 100, 2) }} {{ config('store.currency', 'BDT') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="savings-amount text-3xl">{{ $combo->getSavingsPercentage() }}%</div>
                                <div class="savings-label">{{ __('OFF') }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Stock Status -->
                <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-green-800">{{ __('In Stock') }}</span>
                        <span class="stock-badge stock-in">{{ __('Available') }}</span>
                    </div>
                </div>

                <!-- Combo Items Summary -->
                <div class="space-y-2 border-t border-gray-100 pt-4">
                    <h3 class="font-semibold text-gray-900">{{ __('Combo Contents') }}</h3>
                    <div class="space-y-2">
                        @foreach($combo->items as $item)
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">{{ $item->getDisplayNameAttribute() }} <span class="text-gray-400">× {{ $item->quantity }}</span></span>
                                <span class="text-gray-900 font-medium">{{ number_format($item->getLineTotal() / 100, 2) }} {{ config('store.currency', 'BDT') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex justify-between font-semibold text-gray-900 pt-2 border-t border-gray-100">
                        <span>{{ __('Individual Total') }}</span>
                        <span>{{ number_format($combo->individual_total_price / 100, 2) }} {{ config('store.currency', 'BDT') }}</span>
                    </div>
                </div>

                <!-- Quantity Selector -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">{{ __('Quantity') }}</label>
                    <div class="qty-selector">
                        <button type="button" wire:click="decrementQuantity" class="qty-btn" :disabled="quantity <= 1" aria-label="{{ __('Decrease quantity') }}">−</button>
                        <input type="number" wire:model="quantity" min="1" max="{{ $getMaxStock() }}" class="qty-input" aria-label="{{ __('Quantity') }}">
                        <button type="button" wire:click="incrementQuantity" class="qty-btn" :disabled="quantity >= getMaxStock()" aria-label="{{ __('Increase quantity') }}">+</button>
                    </div>
                    <p class="text-xs text-gray-500">{{ __('Max available: :count', ['count' => $getMaxStock()]) }}</p>
                </div>

                <!-- Order Now -->
                <div class="space-y-3 pt-4 border-t border-gray-100">
                    <button type="button" wire:click="submit" class="btn-primary" :disabled="processing">
                        @if($processing)
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            {{ __('Placing Order...') }}
                        @else
                            {{ __('Order Now') }}
                        @endif
                    </button>
                </div>

                <!-- Security Badges -->
                <div class="pt-4 border-t border-gray-100 space-y-2">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ __('Secure Payment') }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.178 1.336 9 6.094 9 11.622 0-1.182-.234-2.322-.683-3.374"/></svg>
                        <span>{{ __('7-Day Return Policy') }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ __('Cash on Delivery Available') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@push('scripts')
@php
    $metaPixel = app(\App\Services\MetaPixelService::class);
    $eventId = \Illuminate\Support\Str::uuid()->toString();
    View::share('metaPixelEventId', $eventId);
@endphp
@if($metaPixel->isEnabled())
    {!! $metaPixel->getViewContentScript([
        'id' => $combo->id,
        'name' => $combo->getDisplayNameAttribute(),
        'category' => 'Combo',
        'price' => $combo->getEffectivePrice(),
    ], $eventId) !!}
@endif
@endpush