{{-- Layout > Footer > Nav --}}

<nav class="l-nav l-nav--footer">
    <ul class="l-nav__list">
        @foreach ($menu ?? [] as $item)
            <li class="l-nav__item">
                <a class="l-nav__link" href="{{ $item->url }}">
                    {!! wp_kses_post($item->label) !!}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
