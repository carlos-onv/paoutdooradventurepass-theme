{{-- Sidebar > Contact Info Partial --}}

<aside class="p-contact">

    <h2 class="p-contact__title sr-only">
        {{ __('Contact Info', 'paoa') }}
    </h2>

    @notempty($logo)
        <x-image class="p-contact__logo" :id="$logo['id']" :alt="$logo['alt']" size="medium" />
    @endnotempty

    <div class="p-contact__group">
        <h3 class="p-contact__heading h4">
            {{ __('Address', 'paoa') }}
        </h3>
        @shortcode('[wpsl_address name=false country=false phone=false fax=false email=false url=false directions=true]')
    </div>

    <div class="p-contact__group">
        <h3 class="p-contact__heading h4">
            {{ __('Contact', 'paoa') }}
        </h3>
        <div class="p-contact__details">

            @notempty($phone)
                <div class="p-contact__phone">
                    {{ $phone }}
                </div>
            @endnotempty

            @notempty($email)
                <a class="p-contact__email p-contact__link" href="mailto:{{ $email }}">
                    {{ __('Email', 'paoa') }}</a>
            @endnotempty

            @notempty($email . $url)
                <span class="p-contact__sep"> | </span>
            @endnotempty

            @notempty($url)
                <a class="p-contact__url p-contact__link" href="{{ $url }}">
                    {{ __('Website', 'paoa') }}</a>
            @endnotempty

        </div>
    </div>

</aside>
