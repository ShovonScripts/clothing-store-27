@extends('errors::layout')

@section('code', '403')
@section('badge', 'Access Restricted')
@section('title', 'You do not have permission to view this page')
@section('message', 'If you believe you should have access, please sign in with an authorized account or return to the storefront.')

@section('actions')
    <a href="/" class="btn btn-primary">Back to Home</a>
    <a href="/shop" class="btn btn-outline">Browse Shop</a>
@endsection
