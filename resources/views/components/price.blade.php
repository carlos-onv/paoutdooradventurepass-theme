{{-- Price Component --}}

@props([
    'only' => false,
])

@set($price, '69')

<div {{ $attributes->merge(['class' => 'c-price']) }}>
    @if ($only)
        <span class="c-price__only">
            {{ __('only', 'paoa') }}
        </span>
    @endif
    <span class="c-price__currency">$</span><!--
    --><span class="c-price__amount">{{ $price }}</span>
</div>
