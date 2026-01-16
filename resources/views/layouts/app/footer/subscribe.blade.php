{{-- Layout > Footer > Subscribe --}}

@set($userId, '07e0b500deddec4861b910606')
@set($formId, '0077c2e1f0')
@set($audienceId, 'a5be7f6a0d')
@set($tagId, '13809')

<div class="l-subscribe">

    <h2 class="l-subscribe__title">
        {{ __('Want more? Get adventure updates!', 'paoa') }}
    </h2>

    <form class="l-subscribe__form"
        action="https://paoutdoors.us1.list-manage.com/subscribe/post?u={{ $userId }}&amp;id={{ $audienceId }}&amp;f_id={{ $formId }}"
        method="post" name="mc-embedded-subscribe-form" novalidate="">
        <label class="b-subscribe__label sr-only" for="mce-EMAIL-field">
            {{ __('Email Address', 'paoa') }}
        </label>

        <input class="l-subscribe__field" type="email" name="EMAIL" id="mce-EMAIL-field"
            placeholder="{{ __('Enter your email address...', 'paoa') }}" />
        <button class="l-subscribe__button c-button c-button--outline" type="submit">
            {{ __('Subscribe', 'paoa') }}
        </button>

        <input type="hidden" name="tags" value="{{ $tagId }}">

        <div aria-hidden="true" style="position: absolute; left: -5000px;">
            <input type="text" name="b_{{ $userId }}_{{ $audienceId }}" tabindex="-1" value="">
        </div>

    </form>

    <p class="l-subscribe__help">
        {!! sprintf(
    __('Have questions? Please %1$scontact us%2$s.', 'paoa'),
    '<a class="l-subscribe__link" href="' . home_url('/contact/') . '">',
    '</a>'
) !!}
    </p>

</div>