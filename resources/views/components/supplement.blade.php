{{-- Supplement Component --}}

@props([
    'title',
    'content',
    'url' => null,
])

<div {{ $attributes->merge(['class' => 'c-supplement']) }}>
    @notempty($title)
        <h3 class="c-supplement__title">
            <x-link :href="$url">
                {!! wp_kses_post($title) !!}
            </x-link>
        </h3>
    @endnotempty
    <div class="c-supplement__content">
        {!! wp_kses_post($content ?? $slot) !!}
    </div>
</div>
