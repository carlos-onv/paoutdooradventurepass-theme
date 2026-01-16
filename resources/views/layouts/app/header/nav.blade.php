{{-- Layout > Header > Nav --}}

<nav class="l-nav l-nav--header js-expand" data-bp="md">

    <button class="l-nav__actuator js-expand__trigger"
            aria-haspopup="true"
            aria-expanded="false"
            aria-controls="main-menu"
            aria-label="{{ __('Expand Main Navigation', 'paoa') }}"
    >
        <x-burger class="l-nav__burger" />
    </button>

    <div class="l-nav__panel js-expand__panel" id="main-menu">
        <ul class="l-nav__list">
            @foreach ($menu ?? [] as $item)
                <li class="l-nav__item">
                    <a class="l-nav__link" href="{{ $item->url }}">
                        @notempty($item->iconPath)
                            @svg($item->iconPath, 'l-nav__icon')
                        @endnotempty
                        <span class="l-nav__text">
                            {!! str_replace('/', '<br> ', $item->label) !!}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>
