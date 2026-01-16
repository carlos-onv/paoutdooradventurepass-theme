{{-- Conditional HTML Anchor Component --}}

@props([
    'href',
    'tag' => 'span',
])

@set($a, (!empty($href)) ? 'a' : $tag)
@set($href, (!empty($href)) ? ' href="' . esc_attr($href) . '"' : '')

<{{ $a }} {{ $attributes }} {!! $href !!}>{!! $slot !!}</{{ $a }}>
