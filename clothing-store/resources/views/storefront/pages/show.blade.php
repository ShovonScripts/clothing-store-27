@extends('layouts.app')

@section('title', $page->getDisplayNameAttribute() . ' - ' . settings('store_name', config('store.name')))

@section('content')
<div class="static-page">
    <div class="static-page__inner">
        <nav class="shop-breadcrumbs static-page__breadcrumbs" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('home') }}">{{ __('Home') }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $page->getDisplayNameAttribute() }}</span>
        </nav>

        <article class="static-page__article">
            <header class="static-page__header">
                <p class="static-page__eyebrow">{{ __('Helpful information') }}</p>
                <h1>{{ $page->getDisplayNameAttribute() }}</h1>
            </header>

            <div class="static-page__content">
                {!! $page->getDisplayContentAttribute() !!}
            </div>
        </article>
    </div>

    @livewire('storefront.cart-drawer')
</div>
@endsection
