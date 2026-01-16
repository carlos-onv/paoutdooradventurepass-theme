{{-- Page Links (Next/Prev) Component --}}

@if ($prevPost || $nextPost)
    <nav class="c-page-links" aria-label="{{ __('Page Links', 'paoa') }}">
        <p class="c-page-links__go c-page-links__go--prev">
            @if ($prevPost)
                <span class="c-page-links__label">
                    {!! __('Prev', 'paoa') !!}
                </span>
                <a class="c-page-links__link" href="{{ $prevPost->url }}">
                    {!! wp_kses_post($prevPost->title) !!}
                </a>
            @endif
        </p>
        <p class="c-page-links__go c-page-links__go--next">
            @if ($nextPost)
                <span class="c-page-links__label">
                    {!! __('Next', 'paoa') !!}
                </span>
                <a class="c-page-links__link" href="{{ $nextPost->url }}">
                    {!! wp_kses_post($nextPost->title) !!}
                </a>
            @endif
        </p>
    </nav>
@endif
