{{-- Tagline Block --}}

<div class="b-tagline not-prose {{ $block->classes }}">
    <div class="b-tagline__small" aria-hidden="true">
        <x-tagline />
    </div>
    <div class="b-tagline__large">
        @include('layouts.app.footer.banner')
    </div>
</div>
