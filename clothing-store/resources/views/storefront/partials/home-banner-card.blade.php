@php($isPrimary = $variant === 'primary')
@php($headingTag = $isPrimary ? 'h1' : 'h2')
@php($imageUrl = $banner->image_path ? asset('storage/' . $banner->image_path) : null)

@if($banner->button_link)
    <a class="home-banner-card home-banner-card--{{ $variant }}" href="{{ $banner->button_link }}" aria-label="{{ $banner->button_text ? $banner->title . ': ' . $banner->button_text : $banner->title }}">
@else
    <article class="home-banner-card home-banner-card--{{ $variant }}">
@endif
    @if($imageUrl)
        <img class="home-banner-card__image" src="{{ $imageUrl }}" alt="" @if($isPrimary) fetchpriority="high" @else loading="lazy" @endif>
    @else
        <span class="home-banner-card__artwork home-banner-card__artwork--{{ $banner->getAttribute('fallback_style') ?? $variant }}" aria-hidden="true"></span>
    @endif
    <span class="home-banner-card__shade" aria-hidden="true"></span>
    <div class="home-banner-card__content">
        <span class="home-banner-card__eyebrow">{{ $isPrimary ? __('The new collection') : __('Discover the edit') }}</span>
        <{{ $headingTag }} class="home-banner-card__title">{{ $banner->title ?: settings('store_name', config('store.name')) }}</{{ $headingTag }}>
        @if($banner->subtitle)
            <span class="home-banner-card__subtitle">{{ $banner->subtitle }}</span>
        @endif
        @if($banner->button_text && $banner->button_link)
            <span class="home-banner-card__cta">
                {{ $banner->button_text }}
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
        @endif
    </div>
@if($banner->button_link)
    </a>
@else
    </article>
@endif
