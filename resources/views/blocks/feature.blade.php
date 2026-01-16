{{-- Feature Block --}}

<aside class="b-feature o-sidebar js-card not-prose {{ $block->classes }}">

    @notempty($iconPath)
        @svg($iconPath, 'b-feature__icon')
    @endnotempty

    <div class="b-feature__text">

        <h2 class="b-feature__title h3">
            <x-link class="b-feature__link js-card__link" :href="$url">
                {!! wp_kses_post($title) !!}
            </x-link>
        </h2>

        <p class="b-feature__summary">
            {!! wp_kses_post($summary) !!}
        </p>

        @notempty($url)
            <div class="b-feature__action">
                {{ __('Learn More', 'paoa') }}
            </div>
        @endnotempty

    </div>

</aside>
