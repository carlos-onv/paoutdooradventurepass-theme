{{-- Layout > Footer > Start --}}

@set($phrases, [
    'One Pass.',
    'Unlimited Adventures.',
    'All Year Long.',
])

<div class="l-start o-wrap">

    <div class="l-start__deal">
        <x-price class="l-start__price" />
    </div>

    <div class="l-start__phrases">
        @foreach ($phrases as $phrase)
            <span class="l-start__phrase l-start__phrase--{{ $loop->iteration }}">{{
                $phrase
            }}</span>
        @endforeach
    </div>

    <div class="l-start__appeal">
        {!! wp_kses_post(
            __('Join families statewide who\'ve already started their adventure year!', 'paoa'))
        !!}
    </div>

    <div class="l-start__action">

        <a class="l-start__link c-button" href="{{ home_url('/buy-now/') }}">
            {{ __('Start Here', 'paoa') }}
        </a>

        @svg('resources.images.pin', 'l-start__pin')

    </div>

</div>
