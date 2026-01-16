{{-- Layout > Body > Content --}}

<hr class="hidden">

<main class="l-content o-prose" id="content" tabindex="-1">

    @action('before_content')
    @yield('content')
    @action('after_content')

</main>
