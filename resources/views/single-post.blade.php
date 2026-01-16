{{-- Singule Post View --}}

@extends('layouts.app')

@section('masthead')
    <x-page-header />
@endsection

@section('content')

    @posts

        @content

        @link_pages

        <x-supplement :title="__('More from the Blog', 'paoa')" :url="config('url.blog')">
            <x-page-links />
        </x-supplement>

    @endposts

@endsection
