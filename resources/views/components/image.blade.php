{{-- Image Component --}}

@notempty($src)
    <img {{ $attributes->merge(['class' => 'c-image']) }}
        src="{{ $src }}"
        {!! $width ? "width=\"$width\"" : '' !!}
        {!! $height ? "height=\"$height\"" : '' !!}
        {!! $srcset ? "srcset=\"$srcset\"" : '' !!}
        {!! $sizes ? "sizes=\"$sizes\"" : '' !!}
        loading="{{ $loading }}"
        alt="{{ $alt }}"
        {!! $focusPointY ? "style=\"object-position: 50% $focusPointY%\"" : '' !!}
    >
@else
    <!-- image src not set -->
@endnotempty
