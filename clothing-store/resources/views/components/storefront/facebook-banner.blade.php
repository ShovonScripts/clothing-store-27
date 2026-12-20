@php
    $facebookBanner = \App\Models\Banner::activeForPlacement('facebook_cta');
    $fbImg = $facebookBanner?->getImageUrl();
    $fbLink = $facebookBanner?->button_link ?: (settings('facebook_url') ?: 'https://www.facebook.com/');
@endphp

@if ($facebookBanner)
    <section class="border-t border-gray-200 bg-white" aria-label="{{ $facebookBanner->title }}">
        <div class="container mx-auto max-w-[1480px] px-4 py-8">
            <div class="relative overflow-hidden rounded-2xl bg-black text-white shadow-lg">
                @if ($fbImg)
                    <img src="{{ $fbImg }}" alt="{{ $facebookBanner->title }}" class="h-44 sm:h-52 w-full object-cover" loading="lazy">
                @endif
                <div class="{{ $fbImg ? 'absolute inset-0 bg-black/55 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-6 sm:px-10 py-6' : 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 p-6 sm:p-10' }}">
                    <div class="flex items-center gap-4 max-w-2xl">
                        <span class="hidden sm:inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-xs" aria-hidden="true">
                            <svg class="h-7 w-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </span>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold tracking-tight leading-snug">
                                {{ $facebookBanner->title }}
                            </h2>
                            @if ($facebookBanner->subtitle)
                                <p class="mt-1 text-sm text-gray-200 leading-relaxed">
                                    {{ $facebookBanner->subtitle }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <a
                        href="{{ $fbLink }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[46px] shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-6 text-sm font-bold text-gray-900 shadow-sm hover:bg-gray-100 transition"
                    >
                        <svg class="h-4 w-4 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        <span>{{ $facebookBanner->button_text ?: __('Visit Our Facebook Page') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endif
