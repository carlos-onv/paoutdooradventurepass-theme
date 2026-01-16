{{-- Layout > Footer > Brand & Tagline --}}

<div class="l-brand l-brand--footer">
    <a class="l-brand__link" href="{{ home_url('/') }}" rel="home" aria-label="{{ $siteName }}">
        <img class="l-brand__logo" src="{{ Vite::asset('resources/images/logo.png') }}" alt="{{ $siteName }}">
    </a>
    @svg('resources.images.tagline', 'l-brand__tagline')
</div>