{{-- Carousel Block --}}

<div class="b-carousel not-prose {{ $block->classes }}">

    <div class="f-carousel js-carousel">
        <div class="f-carousel__viewport">
            @foreach ($images as $image)
                <div class="f-carousel__slide">
                    <x-image class="b-carousel__image f-carousel__slide" :id="$image['id']" :alt="$image['alt']" size="large" loading="eager" />
                </div>
            @endforeach
        </div>
    </div>

</div>
