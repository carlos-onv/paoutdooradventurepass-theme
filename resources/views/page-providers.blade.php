{{-- All Activities View --}}

@extends('layouts.app')

@section('masthead')
    <x-page-header modifier="small" />
@endsection

@section('content')

    <x-providers>
        @foreach ($providers ?? [] as $id => $provider)
            <x-provider
                :id="$id"
                :name="$provider['name']"
                :summary="$provider['summary']"
                :url="$provider['url']"
                :imageId="$provider['imageId']"
            />
        @endforeach
    </x-providers>

@endsection
