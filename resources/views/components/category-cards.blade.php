{{-- Category Cards Component --}}

<div {{ $attributes->merge(['class' => 'c-category-cards not-prose']) }}>
    <div class="c-category-card__grid o-grid">
        @foreach ($categories as $category)
            <div class="c-category-card js-card">
                <x-link class="c-category-card__name js-card__link" :href="$category['url']">
                    {!! wp_kses_post($category['name']) !!}
                </x-link>
                @notempty($category['description'])
                    <div class="c-category-card__description">
                        {!! wp_kses_post($category['description']) !!}
                    </div>
                @endnotempty
            </div>
        @endforeach
    </div>
</div>
