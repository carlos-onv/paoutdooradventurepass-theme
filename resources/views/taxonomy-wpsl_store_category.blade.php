{{-- Provider Category (Loop) View --}}

@extends('layouts.app')

@section('masthead')
    <x-page-header modifier="small" />
@endsection

@section('content')

    @notempty($description)
        <div class="v-tax__description">
            {!! $description !!}
        </div>
    @endnotempty

    @hasposts

        <x-pagination position="above" />

        <x-providers>
            @posts
                <x-provider />
            @endposts
        </x-providers>

        <x-pagination position="below" />

        <h2 class="h3 text-center mt-s1! mb-6! text-balance">
            {{ __('There\'s more to explore!', 'paoa') }}
        </h2>

        <x-category-cards class="alignwide" />

    @else

        @include('partials.no-results')

    @endhasposts

@endsection
