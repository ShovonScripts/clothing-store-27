@php
    $popupBanner = \App\Models\Banner::activeForPlacement('popup');
    $popupImg = $popupBanner?->getImageUrl();
@endphp

@if ($popupBanner)
    <div
        x-data="{
            open: false,
            key: 'rm_popup_dismissed_{{ $popupBanner->id }}_{{ $popupBanner->updated_at?->timestamp ?? 0 }}',
            init() {
                try {
                    if (!sessionStorage.getItem(this.key)) {
                        setTimeout(() => { this.open = true; }, 700);
                    }
                } catch (e) {
                    setTimeout(() => { this.open = true; }, 700);
                }
            },
            close() {
                this.open = false;
                try { sessionStorage.setItem(this.key, '1'); } catch (e) {}
            }
        }"
        x-show="open"
        x-cloak
        x-transition.opacity.duration.200ms
        @keydown.escape.window="close()"
        class="fixed inset-0 z-[90] flex items-center justify-center bg-black/60 p-4 backdrop-blur-[2px]"
        role="dialog"
        aria-modal="true"
        aria-labelledby="popup-banner-title"
        @click.self="close()"
    >
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl"
        >
            <button
                type="button"
                @click="close()"
                class="absolute right-3 top-3 z-10 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-800 shadow hover:bg-white cursor-pointer"
                aria-label="{{ __('Close offer popup') }}"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            @if ($popupImg)
                <div class="aspect-[4/3] w-full overflow-hidden bg-gray-100">
                    <img src="{{ $popupImg }}" alt="{{ $popupBanner->title }}" class="h-full w-full object-cover">
                </div>
            @endif

            <div class="p-6 text-center">
                <h2 id="popup-banner-title" class="text-xl font-bold text-gray-900 leading-snug">
                    {{ $popupBanner->title }}
                </h2>
                @if ($popupBanner->subtitle)
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                        {{ $popupBanner->subtitle }}
                    </p>
                @endif
                <div class="mt-5 flex flex-col gap-2">
                    @if ($popupBanner->button_link)
                        <a
                            href="{{ $popupBanner->button_link }}"
                            @click="close()"
                            class="inline-flex min-h-[46px] w-full items-center justify-center rounded-xl bg-primary px-5 text-sm font-bold text-white hover:bg-primary/90 transition"
                        >
                            {{ $popupBanner->button_text ?: __('Shop Now') }}
                        </a>
                    @endif
                    <button
                        type="button"
                        @click="close()"
                        class="text-xs font-medium text-gray-500 hover:text-gray-800 py-1 cursor-pointer"
                    >
                        {{ __('Maybe later') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
