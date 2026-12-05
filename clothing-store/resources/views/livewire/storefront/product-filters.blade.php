<div class="space-y-6" wire:ignore>
    <div class="border-b border-gray-200 pb-4">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">{{ __('Filters') }}</h2>
            @if($this->hasActiveFilters())
                <button wire:click="clearFilters" class="text-sm text-primary hover:underline">{{ __('Clear all') }}</button>
            @endif
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">{{ __('Category') }}</label>
                <select wire:model="categorySlug" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach($this->categories as $category)
                        <option value="{{ $category->slug }}">{{ $category->display_name }}</option>
                        @foreach($category->activeChildren as $child)
                            <option value="{{ $child->slug }}">&nbsp;&nbsp;{{ $child->display_name }}</option>
                        @endforeach
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">{{ __('Colors') }}</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($this->getColorsProperty() as $color)
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="colors" value="{{ $color->id }}" class="rounded border-gray-300 text-primary focus:ring-primary">
                            <span class="w-5 h-5 rounded-full border" style="background-color: {{ $color->hex }}"></span>
                            <span class="text-sm">{{ $color->display_name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">{{ __('Sizes') }}</label>
                <div class="flex flex-wrap gap-2">
                    @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'] as $size)
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="sizes" value="{{ $size }}" class="rounded border-gray-300 text-primary focus:ring-primary">
                            <span class="text-sm">{{ $size }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">{{ __('Price Range') }}</label>
                <div class="flex items-center gap-2">
                    <input type="number" wire:model.debounce.300ms="priceMin" placeholder="Min" min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    <span class="text-gray-400">-</span>
                    <input type="number" wire:model.debounce.300ms="priceMax" placeholder="Max" min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                <div class="mt-2">
                    <input type="range" wire:model.debounce.300ms="priceMin" min="{{ $this->priceRange['min'] }}" max="{{ $this->priceRange['max'] }}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary">
                    <input type="range" wire:model.debounce.300ms="priceMax" min="{{ $this->priceRange['min'] }}" max="{{ $this->priceRange['max'] }}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">{{ __('Sort By') }}</label>
                <select wire:model="sort" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="newest">{{ __('Newest') }}</option>
                    <option value="oldest">{{ __('Oldest') }}</option>
                    <option value="price_asc">{{ __('Price: Low to High') }}</option>
                    <option value="price_desc">{{ __('Price: High to Low') }}</option>
                    <option value="popular">{{ __('Most Popular') }}</option>
                </select>
            </div>
        </div>
    </div>

    <div class="hidden lg:block sticky top-24">
        <div class="bg-gray-50 rounded-xl p-6 text-center">
            <p class="text-sm text-gray-600 mb-3">{{ __('Need help?') }}</p>
            <a href="https://wa.me/{{ settings('whatsapp_api_number') }}?text={{ urlencode(__('Hi, I need help with my order.')) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                {{ __('Chat on WhatsApp') }}
            </a>
        </div>
    </div>
</div>