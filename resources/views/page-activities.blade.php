{{-- All Activities View --}}

@extends('layouts.app')

@section('masthead')
    <x-page-header modifier="small" />
@endsection

@section('content')

    @notempty($activities)
        <div class="c-category-cards alignwide not-prose">
            <div class="c-category-card__grid o-grid">
                @foreach ($activities as $activity)
                    <div class="c-category-card js-card">
                        @notempty($activity['iconPath'])
                            @svg($activity['iconPath'], 'c-category-card__icon')
                        @endnotempty
                        <x-link class="c-category-card__name js-card__link" :href="$activity['url']">
                            {!! wp_kses_post($activity['name']) !!}
                        </x-link>
                        @notempty($activity['description'])
                            <div class="c-category-card__description">
                                {!! wp_kses_post($activity['description']) !!}
                            </div>
                        @endnotempty
                    </div>
                @endforeach
            </div>
        </div>
    @endnotempty

@endsection
