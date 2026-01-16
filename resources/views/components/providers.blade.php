{{-- Providers Component --}}

<div {{ $attributes->merge(['class' => 'c-providers alignwide']) }}>
    <div class="c-providers__grid o-grid">
        {!! $slot !!}
    </div>
</div>
