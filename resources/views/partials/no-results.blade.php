{{-- No Results Partial --}}

<div class="o-prose text-center">

    <h2 class="font-text! font-bold! text-h3! tracking-normal! text-neutral-600!">
        {{ __('Nothing Found', 'paoa') }}
    </h2>

    <p>
        {{ __('Sorry, no results were found for this criteria. Let\'s try a new journey:', 'paoa') }}
    </p>

    <p class="inline-flex gap-4">
        <a class="c-button bg-purple hover:bg-blue" href="{{ home_url('/choose/') }}">
            {{ __('Nearby Locations', 'paoa') }}
        </a>
        <a class="c-button bg-forest hover:bg-blue" href="{{ home_url('/activities/') }}">
            {{ __('All Activities', 'paoa') }}
        </a>
    </p>

</div>