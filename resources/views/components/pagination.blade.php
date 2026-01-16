{{-- Pagination Component --}}

@if (!$pagi->hasPages())
    @php return; @endphp
@endif

<nav class="c-pagination c-pagination--{{ $position }} not-prose" aria-label="pagination">
    <ul class="c-pagination__list">

        @if (!$pagi->onFirstPage())
            <li class="c-pagination__item">
                <a
                    class="c-pagination__link c-pagination__link--prev"
                    href="{{ $pagi->previousPageUrl() }}"
                    rel="prev"
                    aria-label="{{ __('Previous Page', 'paoa') }}"
                >
                    <span aria-hidden="true">
                        {!! __('&larr; Prev', 'paoa') !!}
                    </span>
                </a>
            </li>
        @endif

        @foreach ($pagi->elements() as $element)

            @if (is_string($element))
                <li class="c-pagination__item">
                    <span class="c-pagination__gap disabled">
                        &hellip;
                    </span>
                </li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    <li class="c-pagination__item">
                        @if ($page == $pagi->currentPage())
                            <span
                                class="c-pagination__link c-pagination__link--page is-current"
                                aria-current="page"
                            >{{ $page }}</span>
                        @else
                            <a
                                class="c-pagination__link c-pagination__link--page"
                                href="{{ $url }}"
                            >{{ $page }}</a>
                        @endif
                    </li>
                @endforeach
            @endif

        @endforeach

        @if ($pagi->hasMorePages())
            <li class="c-pagination__item">
                <a
                    class="c-pagination__link c-pagination__link--next"
                    href="{{ $pagi->nextPageUrl() }}"
                    rel="next"
                    aria-label="{{ __('Next Page', 'paoa') }}"
                >
                    <span aria-hidden="true">
                        {!! __('Next &rarr;', 'paoa') !!}
                    </span>
                </a>
            </li>
        @endif

    </ul>
</nav>
