{{-- Singular (Generic) Post View --}}

@extends('layouts.app')

@section('masthead')
    <x-page-header />
@endsection

@section('content')

    @posts
        @content
    @endposts

@endsection
