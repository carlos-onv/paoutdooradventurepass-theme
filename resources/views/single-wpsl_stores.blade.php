{{-- Single Provider View --}}

@extends('layouts.app')

@section('masthead')

    <x-page-header />

    @include('partials.gallery')

@endsection

@section('content')

    @posts

        @include('partials.activity-icons')

        @content

        @shortcode('[wpsl_map zoom="15"]')

    @endposts

@endsection

@section('sidebar')

    @include('partials.contact-info')

@endsection
