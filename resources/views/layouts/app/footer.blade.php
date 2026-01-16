<div class="l-footer">
    <hr class="hidden">

    @if(!is_front_page())
        <div class="l-footer__banner">
            @include('layouts.app.footer.banner')
        </div>
    @endif

    <div class="l-footer__primary">
        <div class="l-footer__start">
            @include('layouts.app.footer.start')
        </div>
    </div>

    <div class="l-footer__trees"></div>

    <div class="l-footer__secondary">
        <div class="l-footer__secondary-wrap o-wrap">

            <div class="l-footer__subscribe">
                @include('layouts.app.footer.subscribe')
            </div>

            <div class="l-footer__nav">
                @include('layouts.app.footer.organizer')
                @include('layouts.app.footer.nav')
            </div>

            <div class="l-footer__brand">
                @include('layouts.app.footer.brand')
            </div>

        </div>
    </div>

    <div class="l-footer__conclusion">
        <div class="l-footer__conclusion-wrap o-wrap">

            <div class="l-footer__social">
                @include('layouts.app.footer.social')
            </div>

            <div class="l-footer__legal">
                @include('layouts.app.footer.legal')
            </div>

        </div>
    </div>

</div>
