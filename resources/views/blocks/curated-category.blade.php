{{-- Curadivted Category Block --}}

<div class="b-curated js-card not-prose {{ $block->classes }}">

    @notempty($iconPath)
        @svg($iconPath, 'b-curated__icon')
    @endnotempty

    <h2 class="b-curated__title h3">
        <x-link class="b-curated__link js-card__link" :href="$url">
            {!! wp_kses_post($title) !!}
        </x-link>
    </h2>

    @notempty($subtitle)
        <p class="b-curated__subtitle">
            {!! wp_kses_post($subtitle) !!}
        </p>
    @endnotempty

    @notempty($summary)
        <p class="b-curated__summary">
            {!! wp_kses_post($summary) !!}
        </p>
    @endnotempty

    @notempty($activities)
        <ul class="b-curated__activities">
            @foreach ($activities as $activity)
                <li class="b-curated__activity">
                    {{ $activity->name }}
                </li>
            @endforeach
        </ul>
    @endnotempty

</div>
