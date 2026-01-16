{{-- Tagline Component --}}

@props([
    'tag' => 'div',
])

@set($phrases, [
    'One Pass.',
    'One State.',
    'Big Adventure.',
])

<{{ $tag }} {{ $attributes->merge(['class' => 'c-tagline']) }}>
    @foreach ($phrases as $phrase)
        <span class="c-tagline__phrase c-tagline__phrase--{{ $loop->iteration }}">{{
            $phrase
        }}</span>
    @endforeach
</{{ $tag }}>
