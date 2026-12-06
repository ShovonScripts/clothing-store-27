@extends('layouts.app')

@section('title', $product->getDisplayNameAttribute() . ' - ' . settings('store_name', config('store.name')))

@section('content')
<div class="product-page">

    @php
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->getDisplayNameAttribute(),
            'description' => strip_tags((string) ($product->short_description ?: ($product->description ?? ''))),
            'sku' => $product->sku,
            'brand' => [
                '@type' => 'Brand',
                'name' => settings('store_name', config('store.name')),
            ],
            'offers' => [
                '@type' => 'Offer',
                'url' => route('product.show', $product->slug),
                'priceCurrency' => config('store.currency', 'BDT'),
                'price' => number_format($product->price / 100, 2, '.', ''),
                'availability' => $product->variants->where('is_active', true)->where('stock', '>', 0)->isNotEmpty() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'seller' => [
                    '@type' => 'Organization',
                    'name' => settings('store_name', config('store.name')),
                ],
            ],
        ];

        if ($product->getFirstImageUrl('large')) {
            $jsonLd['image'] = $product->getFirstImageUrl('large');
        }

        if ($product->compare_at_price && $product->price < $product->compare_at_price) {
            $jsonLd['offers']['priceValidUntil'] = now()->addMonth()->format('Y-m-d');
        }
    @endphp

    <script type="application/ld+json">
        {{ json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}
    </script>

    <div class="product-page__inner">
        <nav class="shop-breadcrumbs product-page__breadcrumbs" aria-label="{{ __('Breadcrumb') }}">
            <ol class="flex items-center gap-2 text-sm text-gray-600">
                <li><a href="{{ route('home') }}" class="hover:text-primary">{{ __('Home') }}</a></li>
                <li class="flex items-center gap-2"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg></li>
                <li><a href="{{ route('shop') }}" class="hover:text-primary">{{ __('Shop') }}</a></li>
                <li class="flex items-center gap-2"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg></li>
                @if($product->category)
                    <li><a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="hover:text-primary">{{ $product->category->getDisplayNameAttribute() }}</a></li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg></li>
                @endif
                <li class="text-gray-900 font-medium truncate max-w-xs" aria-current="page">{{ $product->getDisplayNameAttribute() }}</li>
            </ol>
        </nav>

        <div class="product-page__hero">
            <div class="product-page__gallery">
                @livewire('storefront.product-gallery', ['product' => $product], key('product-gallery-' . $product->id))
            </div>

            <div class="product-page__summary">
                @if($product->category)
                    <a class="product-page__category" href="{{ route('shop', ['category' => $product->category->slug]) }}">{{ $product->category->displayName() }}</a>
                @endif
                <h1>{{ $product->getDisplayNameAttribute() }}</h1>

                <div class="flex items-center gap-4 mb-4">
                    <span class="product-page__price">{{ number_format($product->price / 100, 2) }} {{ config('store.currency', 'BDT') }}</span>
                    @if($product->compare_at_price && $product->price < $product->compare_at_price)
                        <span class="text-xl text-gray-500 line-through">{{ number_format($product->compare_at_price / 100, 2) }} {{ config('store.currency', 'BDT') }}</span>
                        <span class="bg-red-50 text-red-600 text-sm font-medium px-2 py-1 rounded">
                            -{{ round(($product->compare_at_price - $product->price) / $product->compare_at_price * 100) }}%
                        </span>
                    @endif
                </div>

                @if($product->short_description)
                    <div class="product-page__short-description prose prose-sm prose-gray max-w-none">{!! clean($product->short_description) !!}</div>
                @endif

                @livewire('storefront.variant-picker', ['product' => $product], key('variant-picker-' . $product->id))

                <div class="product-page__help-links" aria-label="{{ __('Helpful information') }}">
                    <a href="{{ route('pages.show', 'delivery-info') }}"><span aria-hidden="true">↗</span>{{ __('Delivery information') }}</a>
                    <a href="{{ route('pages.show', 'size-guide') }}"><span aria-hidden="true">↗</span>{{ __('Size guide') }}</a>
                </div>

                <div class="mt-6">
                    <a href="https://wa.me/{{ settings('whatsapp_api_number') }}?text={{ urlencode(__('Hi, I have a question about ') . $product->getDisplayNameAttribute()) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        {{ __('Ask a Question') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-12" x-data="{ tab: 'description' }">
            <div class="border-b border-gray-200 mb-8">
                <nav class="flex gap-8" aria-label="Product tabs">
                    <button type="button"
                            @click="tab = 'description'"
                            :class="tab === 'description' ? 'pb-4 border-b-2 border-primary text-primary font-medium' : 'pb-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                            :aria-selected="tab === 'description'"
                            class="transition-colors">{{ __('Description') }}</button>
                    @if($product->sizeChart)
                    <button type="button"
                            @click="tab = 'size-guide'"
                            :class="tab === 'size-guide' ? 'pb-4 border-b-2 border-primary text-primary font-medium' : 'pb-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                            :aria-selected="tab === 'size-guide'"
                            class="transition-colors">{{ __('Size Guide') }}</button>
                    @endif
                    @if($product->care || $product->fabric || $product->fit)
                    <button type="button"
                            @click="tab = 'care'"
                            :class="tab === 'care' ? 'pb-4 border-b-2 border-primary text-primary font-medium' : 'pb-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                            :aria-selected="tab === 'care'"
                            class="transition-colors">{{ __('Care Instructions') }}</button>
                    @endif
                </nav>
            </div>

            <div class="prose prose-gray max-w-none">
                <div x-show="tab === 'description'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                    @if($product->description)
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('Description') }}</h2>
                            <div>{!! clean($product->description) !!}</div>
                        </div>
                    @endif

                    @if($product->fabric)
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('Fabric & Material') }}</h2>
                            <div>{!! clean($product->fabric) !!}</div>
                        </div>
                    @endif

                    @if($product->fit)
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('Fit') }}</h2>
                            <div>{!! clean($product->fit) !!}</div>
                        </div>
                    @endif
                </div>

                <div x-show="tab === 'size-guide'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                    @if($product->sizeChart)
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('Size Chart') }}</h2>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            @foreach($product->sizeChart->headers ?? [] as $header)
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $header }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($product->sizeChart->rows ?? [] as $row)
                                            <tr>
                                                @foreach($row as $cell)
                                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $cell }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <p class="text-gray-600">{{ __('Size guide not available for this product.') }}</p>
                    @endif
                </div>

                <div x-show="tab === 'care'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                    @if($product->care)
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('Care Instructions') }}</h2>
                            <div>{!! clean($product->care) !!}</div>
                        </div>
                    @endif

                    @if($product->fabric)
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('Fabric & Material') }}</h2>
                            <div>{!! clean($product->fabric) !!}</div>
                        </div>
                    @endif

                    @if($product->fit)
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('Fit') }}</h2>
                            <div>{!! clean($product->fit) !!}</div>
                        </div>
                    @endif

                    @if(!$product->care && !$product->fabric && !$product->fit)
                        <p class="text-gray-600">{{ __('Care information not available for this product.') }}</p>
                    @endif
                </div>
            </div>
        </div>

        @if($relatedProducts->isNotEmpty())
            <div class="mt-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('You May Also Like') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                        @include('storefront.partials.product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    @livewire('storefront.cart-drawer')
</div>
@endsection

@push('scripts')
@php
    $metaPixel = app(\App\Services\MetaPixelService::class);
    $eventId = \Illuminate\Support\Str::uuid()->toString();
    View::share('metaPixelEventId', $eventId);
@endphp
@if($metaPixel->isEnabled())
    {!! $metaPixel->getViewContentScript([
        'id' => $product->id,
        'name' => $product->getDisplayNameAttribute(),
        'category' => $product->category?->getDisplayNameAttribute() ?? '',
        'price' => $product->price,
    ], $eventId) !!}
@endif
@endpush
