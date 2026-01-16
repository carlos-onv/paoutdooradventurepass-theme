{{-- Teaser Component --}}

<article {{ $attributes->merge(['class' => 'c-teaser']) }}>

    @notempty($imageId)
        <div class="c-teaser__media">
            <x-image class="c-teaser__image" :id="$imageId" />
        </div>
    @endnotempty

    <div class="c-teaser__content o-prose">

        <h3 class="c-teaser__title">
            <x-link class="c-teaser__link" :href="$url">
                {!! wp_kses_post($title) !!}
            </x-link>
        </h3>

        <p class="c-teaser__excerpt">
            {!! force_balance_tags(wp_kses_post(
                !$slot->isEmpty() ? $slot : $excerpt
            )) !!}
        </p>

    </div>

</article>
