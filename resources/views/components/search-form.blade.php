{{-- Search Form Component --}}

<form
    {{ $attributes->merge(['class' => 'c-search-form js-search-form']) }}
    method="get"
    action="{{ esc_url(config('url.home')) }}"
    role="search"
>
    <div class="c-search-form__wrap">
        <label class="c-search-form__label sr-only" for="s">
            {{ _x('Search for:', 'label', 'paoa') }}
        </label>
        <input
            class="c-search-form__field" id="s"
            type="text" name="s" value="{{ get_search_query() }}"
            placeholder="{!! $placeholder ?? esc_attr_x('Search our site&hellip;', 'placeholder', 'paoa') !!}"
        >
        <button class="c-search-form__button" type="submit">
            @svg('resources.images.icons.search', 'c-search-form__icon')
            <span class="c-search-form__button-text">
                {{ esc_attr_x('Search', 'submit button', 'paoa') }}
            </span>
        </button>
    </div>
</form>
