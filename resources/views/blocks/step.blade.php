{{-- Step Block --}}

<div class="b-step b-step--{{ $num }} alignfull not-prose {{ $block->classes }}">
    <div class="b-step__wrap o-wrap">

        <div class="b-step__content">

            @if ($num >= 1 && $num <= 3)
                @svg('resources.images.icons.step-' . $num, 'b-step__number', ['aria-label' => 'Step ' . $num])
            @endif

            <InnerBlocks
                allowedBlocks="{{ wp_json_encode($allowedBlocks) }}"
                template="{{ wp_json_encode($template) }}"
            />

        </div>

        @if ($num == 1)
            @svg('resources.images.icons.click', 'b-step__icon')
        @endif

        @if ($num == 2)
            @svg('resources.images.icons.select', 'b-step__icon')
        @endif

    </div>
</div>
