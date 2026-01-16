{{-- Eyebrow Block --}}

<div class="b-eyebrow">

    @notempty($iconPath)
        @svg($iconPath, 'b-eyebrow__icon')
    @endnotempty

    <h1 class="b-eyebrow__title">
        {!! wp_kses_post($pageTitle) !!}
    </h1>

</div>
