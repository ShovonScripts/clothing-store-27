@extends('errors::layout')

@section('code', '429')
@section('badge', 'Too Many Requests')
@section('title', 'Please slow down for a moment')
@section('message', 'We received too many requests from your connection in a short time. Wait a few seconds and try again.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="btn btn-primary">Try Again</button>
    <a href="/" class="btn btn-outline">Back to Home</a>
@endsection
