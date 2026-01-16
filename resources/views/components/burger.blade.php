{{-- Burger Component --}}

<span {{ $attributes->merge(['class' => 'c-burger']) }} aria-hidden="true">
    <span class="c-burger__label hidden">&hellip;</span>
    <span class="c-burger__wrapper">
        <span class="c-burger__ingredient c-burger__top-bun"></span>
        <span class="c-burger__ingredient c-burger__patty"></span>
        <span class="c-burger__ingredient c-burger__bottom-bun"></span>
    </span>
</span>
