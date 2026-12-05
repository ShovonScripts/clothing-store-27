@extends('errors::layout')

@section('code', '503')
@section('badge', 'Maintenance')
@section('title', 'We will be right back')
@section('message', 'The store is undergoing a quick update to serve you better. Please check back in a few moments.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="btn btn-primary">Check Again</button>
@endsection
