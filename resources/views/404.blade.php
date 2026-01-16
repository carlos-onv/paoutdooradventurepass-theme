{{-- 404 View --}}

@extends('layouts.app')

@section('masthead')
    <x-page-header>
        {{ __('Not Found', 'paoa') }}
    </x-page-header>
@endsection

@section('content')

    <p>
        {{ __('Sorry, the requested page does not exist.', 'paoa') }}
    </p>

    <p>
        <a class="c-button" href="{{ home_url('/') }}">
            {{ __('Return to the homepage', 'paoa') }} &raquo;
        </a>
    </p>

@endsection