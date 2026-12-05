@extends('errors::layout')

@section('code', '419')
@section('badge', 'Session Expired')
@section('title', 'Your session has expired')
@section('message', 'For your security, the form token timed out while the page stayed open. Reload the page and submit again.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="btn btn-primary">Reload Page</button>
    <a href="/" class="btn btn-outline">Back to Home</a>
@endsection
