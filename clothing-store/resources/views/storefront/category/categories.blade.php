@extends('layouts.app')

@section('title', __('All Categories') . ' - ' . settings('store_name', config('store.name')))

@section('content')
<div class="category-index">
    <div class="category-index__inner">
        <nav class="shop-breadcrumbs" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('home') }}">{{ __('Home') }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ __('Categories') }}</span>
        </nav>

        <header class="category-index__header">
            <p class="category-index__eyebrow">{{ __('Find your fit') }}</p>
            <h1>{{ __('Shop by category') }}</h1>
            <p>{{ __('Explore the collections and find something made for you.') }}</p>
        </header>

        @if($categories->isNotEmpty())
            <div class="category-index__grid">
                @foreach($categories as $category)
                    <article class="category-index__card">
                        <a class="category-index__image-link" href="{{ route('shop', ['category' => $category->slug]) }}" aria-label="{{ __('Shop') }} {{ $category->displayName() }}">
                            <div class="category-index__image">
                                @if($category->image_path)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($category->image_path, ['http://', 'https://', '/']) ? $category->image_path : '/storage/' . ltrim($category->image_path, '/') }}" alt="{{ $category->displayName() }}" loading="lazy">
                                @else
                                    <div class="category-index__placeholder" aria-hidden="true"></div>
                                @endif
                                <span class="category-index__image-cta">{{ __('Explore collection') }} <span aria-hidden="true">→</span></span>
                            </div>
                        </a>
                        <div class="category-index__content">
                            <div class="category-index__title-row">
                                <h2>{{ $category->displayName() }}</h2>
                                <a href="{{ route('shop', ['category' => $category->slug]) }}" aria-label="{{ __('View all') }} {{ $category->displayName() }}" class="category-index__arrow">→</a>
                            </div>
                            @if($category->activeChildren->isNotEmpty())
                                <p class="category-index__subheading">{{ __('Explore') }}</p>
                                <div class="category-index__children">
                                    @foreach($category->activeChildren as $child)
                                        <a href="{{ route('shop', ['category' => $child->slug]) }}">{{ $child->displayName() }}</a>
                                    @endforeach
                                </div>
                            @else
                                <p class="category-index__subheading">{{ __('Discover the collection') }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="category-index__empty">
                <div class="category-index__empty-icon" aria-hidden="true">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                </div>
                <h2>{{ __('No categories available') }}</h2>
                <p>{{ __('Check back soon for new collections.') }}</p>
                <a href="{{ route('shop') }}">{{ __('Browse all products') }} <span aria-hidden="true">→</span></a>
            </div>
        @endif
    </div>
</div>

@livewire('storefront.cart-drawer')
@endsection
