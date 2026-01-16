<form
    class="b-mailchimp not-prose {{ $block->classes }}"
    action="https://paoutdoors.us1.list-manage.com/subscribe/post?u=07e0b500deddec4861b910606&amp;id={{ $audienceId }}&amp;f_id=004cc2e1f0"
    method="post"
    name="mc-embedded-subscribe-form"
    novalidate=""
>
    <div class="b-mailchimp__fields">

        <label class="b-mailchimp__label sr-only" for="mce-EMAIL-{{ $uniqid }}">
            {{ __('Email Address', 'paoa') }}
        </label>

        <input class="b-mailchimp__field" type="email" name="EMAIL" id="mce-EMAIL-{{ $uniqid }}" placeholder="{{ __('Enter email...', 'paoa') }}">

        <button class="b-mailchimp__button c-button" type="submit">
            {{ __('Sign Up', 'paoa') }}
        </button>
    </div>

    <input type="hidden" name="tags" value="13805">

    <div aria-hidden="true" style="position: absolute; left: -5000px;">
        <input type="text" name="b_07e0b500deddec4861b910606_{{ $audienceId }}" tabindex="-1" value="">
    </div>

    <p class="b-mailchimp__terms">
        {{ __('By signing up, I agree to the Terms and Privacy Policy.', 'paoa') }}
    </p>
</form>
