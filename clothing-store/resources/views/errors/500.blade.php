@extends('errors::layout')

@section('code', '500')
@section('badge', 'Server Error')
@section('title', 'Something went wrong on our side')
@section('message', 'We encountered an unexpected error while loading this page. Please refresh or return to the storefront while we resolve it.')

@section('actions')
    <a href="/" class="btn btn-primary">Back to Home</a>
    <button type="button" onclick="window.location.reload()" class="btn btn-outline">Refresh Page</button>
@endsection
