{{-- Hero Block --}}

<div class="b-hero alignfull {{ $block->classes }}">
    <div class="b-hero__wrap">

        <div class="b-hero__text">

            <h1 class="b-hero__title">
                <span class="b-hero__line">
                    {{ __('Choose Adventure.', 'paoa') }}
                </span>
                <span class="b-hero__line">
                    {{ __('Own The Year.', 'paoa') }}
                </span>
            </h1>

            <p class="b-hero__summary">
                {!! wp_kses_post($summary) !!}
            </p>

            <x-price class="b-hero__price" only />

            @notempty($link)
                <p class="b-hero__action">
                    <a class="b-hero__button c-button" href="{{ $link['url'] }}">
                        {!! wp_kses_post($link['title']) !!}
                    </a>
                </p>
            @endnotempty

        </div>

        <div class="b-hero__media">
            @notempty($image)
                <x-image class="b-hero__image" :id="$image['id']" :alt="$image['alt']" size="large" loading="eager" />
            @endnotempty
        </div>

    </div>
</div>
