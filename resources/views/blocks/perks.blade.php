{{-- Perks Block --}}

<div class="b-perks {{ $block->classes }}">

    @foreach ($perks as $perk)
        <div class="b-perk">
            @notempty($perk['image'])
            <div class="b-perk__media">
                <x-image class="b-perk__image" :id="$perk['image']['id']" :alt="$perk['image']['alt']" size="medium" />
            </div>
            @endnotempty
            <div class="b-perk__text">
                <h2 class="b-perk__title">
                    {!! wp_kses_post($perk['title']) !!}
                </h2>
                <div class="b-perk__summary">
                    {!! wp_kses_post($perk['summary']) !!}
                </div>
            </div>
        </div>
    @endforeach

    <div class="b-perks__footer js-sun__container">
        <div class="b-perks__sun js-sun"></div>
        <a class="b-perks__button c-button" href="{{ home_url('/about/') }}">
            {{ __('Learn All About The Pass', 'paoa') }}
        </a>
        <div class="b-perks__spacer"></div>
    </div>

    <div class="b-perks__slogan"></div>

</div>