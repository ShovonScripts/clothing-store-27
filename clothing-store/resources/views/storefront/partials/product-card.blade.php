@php
    $activeVariants = $product->getActiveVariantsWithStock();
    $firstVariantId = $activeVariants->first()?->id ?? 0;
    $defaultImage = $product->getFirstImageUrl('card');
    $galleryMedia = $product->getMedia('gallery');

    $normalizeCardImage = function (?string $url): ?string {
        if (! $url) {
            return null;
        }
        $path = parse_url($url, PHP_URL_PATH);
        $host = parse_url($url, PHP_URL_HOST);
        if ($path && $host && in_array($host, ['localhost', '127.0.0.1'], true) && str_starts_with($path, '/storage/')) {
            return $path;
        }

        return $url;
    };

    $colorGroups = $activeVariants
        ->groupBy(fn ($v) => (int) ($v->color_id ?? 0))
        ->map(function ($variants, $cId) use ($galleryMedia, $defaultImage, $normalizeCardImage) {
            $color = $variants->first()?->color;
            $matchedMedia = $cId > 0
                ? $galleryMedia->first(fn ($m) => (int) $m->getCustomProperty('color_id') === (int) $cId)
                : null;
            $imageUrl = $matchedMedia
                ? $normalizeCardImage($matchedMedia->getUrl('card'))
                : $defaultImage;

            return [
                'id' => (int) $cId,
                'name' => $color?->getDisplayNameAttribute() ?? '',
                'hex' => $color?->hex ?? '#d1d5db',
                'image' => $imageUrl,
                'sizes' => $variants->unique('size')->map(fn ($v) => [
                    'size' => (string) $v->size,
                    'variant_id' => (int) $v->id,
                    'stock' => (int) $v->stock,
                ])->values()->all(),
            ];
        })
        ->values();

    $forcedColorId = isset($cardColorId) ? (int) $cardColorId : null;
    $initialColorGroup = $forcedColorId !== null
        ? ($colorGroups->firstWhere('id', $forcedColorId) ?? $colorGroups->first())
        : $colorGroups->first();

    $initialColorId = $initialColorGroup['id'] ?? 0;
    $initialImage = $initialColorGroup['image'] ?? $defaultImage;
    $baseProductUrl = route('product.show', $product->slug);
    $productUrl = $initialColorId > 0 ? $baseProductUrl.'?color='.$initialColorId : $baseProductUrl;
    $displayTitle = $product->getDisplayNameAttribute();
    if ($forcedColorId !== null && ! empty($initialColorGroup['name'])) {
        $displayTitle = $product->getDisplayNameAttribute().' — '.$initialColorGroup['name'];
    }

    $currencySymbol = config('store.currency_symbol', '৳');
    $discountPct = ($product->compare_at_price && $product->price < $product->compare_at_price)
        ? (int) round(($product->compare_at_price - $product->price) / $product->compare_at_price * 100)
        : 0;
    $initials = collect(explode(' ', trim($product->getDisplayNameAttribute())))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');
@endphp
<article
    wire:key="{{ $cardKey ?? 'product-card-'.$product->id }}"
    x-data="{
        colors: @js($colorGroups->all()),
        activeColorId: {{ (int) $initialColorId }},
        baseUrl: @js($baseProductUrl),
        defaultImg: @js($defaultImage),
        addingId: null,
        addedId: null,
        get activeGroup() {
            return this.colors.find(c => c.id === this.activeColorId) || this.colors[0] || null;
        },
        get currentImage() {
            return this.activeGroup?.image || this.defaultImg;
        },
        get currentUrl() {
            return this.activeColorId > 0 ? `${this.baseUrl}?color=${this.activeColorId}` : this.baseUrl;
        },
        async quickAdd(variantId) {
            if (this.addingId) return;
            this.addingId = variantId;
            try {
                const res = await fetch('{{ route('cart.add') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                    },
                    body: JSON.stringify({ variant_id: variantId, quantity: 1 })
                });
                const data = await res.json();
                if (res.ok && data.ok) {
                    this.addedId = variantId;
                    setTimeout(() => { if (this.addedId === variantId) this.addedId = null; }, 1600);
                    if (typeof data.count !== 'undefined') {
                        document.dispatchEvent(new CustomEvent('cart-count-changed', { detail: { count: data.count } }));
                    }
                    document.dispatchEvent(new CustomEvent('notify', { detail: { message: data.message || '{{ __('messages.added_to_cart') }}', type: 'success' } }));
                    if (window.Livewire) { window.Livewire.dispatch('cart-updated'); }
                } else {
                    document.dispatchEvent(new CustomEvent('notify', { detail: { message: data.message || 'Could not add to cart', type: 'error' } }));
                }
            } catch (e) {
                document.dispatchEvent(new CustomEvent('notify', { detail: { message: 'Could not add to cart', type: 'error' } }));
            } finally {
                this.addingId = null;
            }
        }
    }"
    class="store-product-card group flex h-full flex-col bg-white rounded-xl border border-gray-200/80 overflow-hidden hover:shadow-lg hover:border-gray-300 transition-all duration-300"
>
    <div class="aspect-[4/5] relative bg-[#f3f2ee] overflow-hidden shrink-0">
        <a :href="currentUrl" href="{{ $productUrl }}" class="block w-full h-full" aria-label="{{ $displayTitle }}">
            @if($initialImage)
                <img :src="currentImage"
                     src="{{ $initialImage }}"
                     alt="{{ $displayTitle }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                     loading="lazy">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center select-none">
                    <span
                        class="mb-3 inline-flex h-16 w-16 items-center justify-center rounded-full border border-black/10 text-lg font-bold tracking-wider shadow-sm"
                        style="background-color: {{ $initialColorGroup['hex'] ?? '#1a1a2e' }}; color: {{ in_array(strtolower($initialColorGroup['hex'] ?? ''), ['#ffffff', '#fffdd0', '#f5f5dc', '#c9a982'], true) ? '#1a1a2e' : '#ffffff' }}"
                    >
                        {{ $initials }}
                    </span>
                    <span class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-500">
                        {{ $product->category?->getDisplayNameAttribute() }}
                    </span>
                    @if(! empty($initialColorGroup['name']))
                        <span class="mt-1 text-xs font-medium text-gray-600">
                            {{ $initialColorGroup['name'] }}
                        </span>
                    @endif
                </div>
            @endif
        </a>

        <div class="absolute top-2.5 left-2.5 flex flex-col items-start gap-1.5 pointer-events-none">
            @if($product->is_new)
                <span class="bg-primary text-white text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded">{{ __('New') }}</span>
            @endif
            @if($activeVariants->isNotEmpty() && $activeVariants->where('stock', '<=', 5)->isNotEmpty() && $activeVariants->where('stock', '>', 5)->isEmpty())
                <span class="bg-amber-600 text-white text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded">{{ __('Low stock') }}</span>
            @endif
        </div>

        @if($discountPct > 0)
            <span class="absolute top-2.5 right-2.5 bg-red-600 text-white text-[11px] font-bold px-2 py-0.5 rounded pointer-events-none tabular-nums">
                -{{ $discountPct }}%
            </span>
        @endif

        <div class="hidden lg:flex absolute bottom-2.5 left-2.5 right-2.5 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-200 gap-2 justify-center">
            @if($activeVariants->count() === 1)
                <form method="POST" action="{{ route('cart.add') }}" class="inline">
                    @csrf
                    <input type="hidden" name="variant_id" value="{{ $firstVariantId }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="store-product-card__action bg-white text-gray-900 px-4 py-2 rounded-lg text-xs font-semibold shadow-lg hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary" aria-label="{{ __('Add to cart') }}: {{ $displayTitle }}">
                        {{ __('Add to Cart') }}
                    </button>
                </form>
            @elseif($activeVariants->isNotEmpty())
                <a :href="currentUrl" href="{{ $productUrl }}" class="store-product-card__action inline-flex items-center bg-white text-gray-900 px-4 py-2 rounded-lg text-xs font-semibold shadow-lg hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    {{ __('View Details') }}
                </a>
            @else
                <button type="button" disabled class="store-product-card__action bg-white/90 text-gray-500 px-4 py-2 rounded-lg text-xs font-semibold shadow-lg cursor-not-allowed">
                    {{ __('Out of stock') }}
                </button>
            @endif
        </div>
    </div>

    <div class="p-3.5 flex flex-1 flex-col">
        <div class="flex items-center justify-between gap-2 mb-1">
            <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wide truncate">{{ $product->category?->getDisplayNameAttribute() }}</p>
            @if($forcedColorId !== null && ! empty($initialColorGroup['name']))
                <span class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-600 shrink-0">
                    <span class="w-2.5 h-2.5 rounded-full border border-black/15" style="background-color: {{ $initialColorGroup['hex'] }}"></span>
                    {{ $initialColorGroup['name'] }}
                </span>
            @endif
        </div>

        <a :href="currentUrl" href="{{ $productUrl }}" class="block" aria-label="{{ $displayTitle }}">
            <h3 class="text-sm font-semibold text-gray-900 leading-snug line-clamp-2 min-h-[2.5rem] hover:text-amber-700 transition-colors">{{ $displayTitle }}</h3>
        </a>

        <div class="mt-auto pt-2">
            <a :href="currentUrl" href="{{ $productUrl }}" class="store-product-card__price flex items-baseline gap-2 tabular-nums">
                <span class="text-base font-bold text-gray-900">{{ $currencySymbol }}{{ number_format($product->price / 100) }}</span>
                @if($product->compare_at_price && $product->price < $product->compare_at_price)
                    <span class="text-xs text-gray-400 line-through">{{ $currencySymbol }}{{ number_format($product->compare_at_price / 100) }}</span>
                @endif
            </a>

            @if($forcedColorId === null && $colorGroups->count() > 1)
                <div class="flex flex-wrap items-center gap-1.5 mt-2" role="group" aria-label="{{ __('Colors') }}">
                    @foreach($colorGroups as $group)
                        @if($group['id'] > 0)
                            <button
                                type="button"
                                @click.prevent="activeColorId = {{ $group['id'] }}"
                                :class="activeColorId === {{ $group['id'] }} ? 'ring-2 ring-gray-900 ring-offset-1' : 'ring-1 ring-gray-200 hover:ring-gray-400'"
                                class="w-4 h-4 rounded-full transition cursor-pointer"
                                style="background-color: {{ $group['hex'] }}"
                                title="{{ $group['name'] }}"
                                aria-label="{{ $group['name'] }}"
                            ></button>
                        @endif
                    @endforeach
                </div>
            @endif

            @if($activeVariants->isNotEmpty())
                <div class="mt-2.5 flex flex-wrap items-center gap-1" aria-label="{{ __('Available sizes') }}">
                    <template x-for="sz in (activeGroup?.sizes || [])" :key="sz.variant_id">
                        <button
                            type="button"
                            @click.prevent="quickAdd(sz.variant_id)"
                            :disabled="addingId === sz.variant_id"
                            :class="addedId === sz.variant_id
                                ? 'bg-primary text-white border-primary'
                                : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-primary hover:bg-white'"
                            class="min-w-[1.85rem] px-1.5 py-0.5 text-[11px] font-semibold rounded border transition cursor-pointer tabular-nums"
                            :title="`{{ __('Add to cart') }}: ${sz.size}`"
                        >
                            <span x-text="addedId === sz.variant_id ? '✓' : sz.size"></span>
                        </button>
                    </template>
                </div>
            @else
                <p class="text-xs font-medium text-red-600 mt-2">{{ __('product.out_of_stock') }}</p>
            @endif
        </div>
    </div>
</article>
