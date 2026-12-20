<div class="shop-filters">
    <div class="shop-filters__heading">
        <h2>{{ __('Filters') }}</h2>
        @if($this->hasActiveFilters())
            <button type="button" wire:click="clearFilters" class="shop-filters__clear">{{ __('Clear all') }}</button>
        @endif
    </div>

    <div class="shop-filter-group">
        <label for="{{ $filterPrefix }}-category" class="shop-filter-group__label">{{ __('Category') }}</label>
        <select id="{{ $filterPrefix }}-category" wire:model.live="categorySlug" class="shop-select">
            <option value="">{{ __('All categories') }}</option>
            @foreach($this->filterCategories as $category)
                <option value="{{ $category->slug }}">{{ $category->displayName() }}</option>
                @foreach($category->activeChildren as $child)
                    <option value="{{ $child->slug }}">— {{ $child->displayName() }}</option>
                @endforeach
            @endforeach
        </select>
    </div>

    @if($this->filterColors->isNotEmpty())
        <fieldset class="shop-filter-group">
            <legend class="shop-filter-group__label">{{ __('Color') }}</legend>
            <div class="shop-filter-colors">
                @foreach($this->filterColors as $color)
                    <label class="shop-color-option" title="{{ $color->display_name }}">
                        <input class="peer sr-only" type="checkbox" wire:model.live="colors" value="{{ $color->id }}" aria-label="{{ $color->display_name }}">
                        <span class="shop-color-option__swatch" style="--shop-swatch: {{ $color->hex }}" aria-hidden="true"></span>
                        <span class="shop-color-option__name">{{ $color->display_name }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    <fieldset class="shop-filter-group">
        <legend class="shop-filter-group__label">{{ __('Size') }}</legend>
        <p class="shop-filter-group__hint">{{ __('Waist (Denim & Chinos)') }}</p>
        <div class="shop-filter-sizes mb-3">
            @foreach(['30', '32', '34', '36', '38', '40'] as $size)
                <label class="shop-size-option">
                    <input class="peer sr-only" type="checkbox" wire:model.live="sizes" value="{{ $size }}">
                    <span>{{ $size }}</span>
                </label>
            @endforeach
        </div>
        <p class="shop-filter-group__hint">{{ __('Tops & Joggers') }}</p>
        <div class="shop-filter-sizes">
            @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $size)
                <label class="shop-size-option">
                    <input class="peer sr-only" type="checkbox" wire:model.live="sizes" value="{{ $size }}">
                    <span>{{ $size }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <fieldset class="shop-filter-group">
        <legend class="shop-filter-group__label">{{ __('Price range') }}</legend>
        <p class="shop-filter-group__hint">{{ __('Enter prices in BDT.') }}</p>
        <div class="shop-price-fields">
            <label for="{{ $filterPrefix }}-price-min">
                <span>{{ __('Min') }}</span>
                <span class="shop-price-input"><span>{{ config('store.currency_symbol') }}</span><input id="{{ $filterPrefix }}-price-min" type="number" inputmode="numeric" min="0" step="1" wire:model.live.debounce.500ms="priceMin" placeholder="0"></span>
            </label>
            <label for="{{ $filterPrefix }}-price-max">
                <span>{{ __('Max') }}</span>
                <span class="shop-price-input"><span>{{ config('store.currency_symbol') }}</span><input id="{{ $filterPrefix }}-price-max" type="number" inputmode="numeric" min="0" step="1" wire:model.live.debounce.500ms="priceMax" placeholder="{{ __('Any') }}"></span>
            </label>
        </div>
    </fieldset>
</div>
