{{-- Layout > Header > Brand / Logo --}}

<div class="l-brand l-brand--header">
    <a class="l-brand__link" href="{{ home_url('/') }}" rel="home" aria-label="{{ $siteName }}">
        <img class="l-brand__logo" src="{{ Vite::asset('resources/images/logo.png') }}" width="215"
            alt="{{ $siteName }}">
    </a>
</div>