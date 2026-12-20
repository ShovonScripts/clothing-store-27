@extends('errors::layout')

@section('code', '404')
@section('badge', 'Page Not Found')
@section('title', 'We could not find that page')
@section('message', 'The page, product, or link you followed may have moved or is no longer available. Explore our current collection or special offers below.')

@section('actions')
    <a href="/" class="btn btn-primary">Back to Home</a>
    <a href="/shop" class="btn btn-outline">Browse Shop</a>
    @if((bool) settings('offers_landing_enabled', false))
        <a href="/offers" class="btn btn-accent">Products &amp; Combos</a>
    @endif
@endsection

@section('links')
    <a href="/categories">Categories</a>
    <a href="/track">Track Order</a>
    <a href="/cart">View Cart</a>
@endsection
