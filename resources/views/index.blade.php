{{-- Index (Loop) View --}}

@extends('layouts.app')

@section('masthead')
    <x-page-header />
@endsection

@section('content')

    @hasposts

        <x-pagination position="above" />

        @posts
            <x-teaser />
        @endposts

        <x-pagination position="below" />

    @else

        @include('partials.no-results')

    @endhasposts

@endsection
