{{-- Gallery Partial --}}

@empty($photos)
    @php return; @endphp
@endempty

<div class="p-gallery">
    @foreach ($photos as $image)
        <a class="p-gallery__frame" href="{{ $image['url'] }}" data-fancybox="gallery">
            <x-image class="p-gallery__image" :id="$image['id']" :alt="$image['alt']" size="large" loading="eager" />
        </a>
    @endforeach

    {{-- Fill remaining squares: --}}
    @for ($i = count($photos); $i < 3; $i++)
        <span class="p-gallery__frame"></span>
    @endfor
</div>
