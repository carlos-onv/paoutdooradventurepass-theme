{{-- Adventures Block --}}

<div class="b-adventures {{ $block->classes }}">
    @svg('resources.images.mountains', 'b-adventures__mountains')
    <div class="b-adventures__land">
        <div class="b-adventures__content o-wrap">

            <h2 class="b-adventures__heading">
                <em>
                    {{ __('Pennsylvania is a big state with', 'paoa') }}
                </em>
                <x-fit-text>
                    {{ __('Big Adventures', 'paoa') }}
                </x-fit-text>
            </h2>

            <div class="b-adventures__state">
                @svg('resources.images.pa', 'b-adventures__pa')
                <a class="b-adventures__button c-button" href="{{ home_url('/choose/') }}">
                    {{ __('Choose Your Adventure Now', 'paoa') }}
                </a>
            </div>

        </div>
    </div>
</div>