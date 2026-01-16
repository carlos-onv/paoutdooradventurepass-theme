{{-- Provider [Card] Component --}}

<article {{ $attributes->merge(['class' => 'c-provider js-card not-prose']) }}>

    <div class="c-provider__media">
        @notempty($imageId)
            <x-image class="c-provider__image" :id="$imageId" size="medium" />
        @endnotempty
    </div>

    <div class="c-provider__text">

        <h3 class="c-provider__name">
            <x-link class="c-provider__link js-card__link" :href="$url">
                {!! wp_kses_post($name) !!}
            </x-link>
        </h3>

        <p class="c-provider__summary">
            {!! wp_kses_post($summary) !!}
        </p>

        @include('partials.activity-icons')

    </div>

</article>
