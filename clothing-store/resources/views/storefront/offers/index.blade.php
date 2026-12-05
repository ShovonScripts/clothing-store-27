@extends('layouts.app')

@section('content')
<div class="offers-landing-page">
    @livewire('storefront.offers-index', ['landing' => $landing])
</div>
@endsection
