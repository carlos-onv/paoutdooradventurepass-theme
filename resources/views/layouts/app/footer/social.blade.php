{{-- Layout > Footer > Social --}}

<ul class="l-social">
    @foreach ($socialNetworks as $network => $profile)
        <li class="l-social__network">
            <a class="l-social__link" href="{{ $profile['url'] }}">
                @svg("resources.images.social.$network", 'l-social__icon', ['aria-label' => ucwords($network)])
            </a>
        </li>
    @endforeach
</ul>
