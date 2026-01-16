{{-- Layout > Body > Sidebar --}}

<aside class="l-sidebar">

    @yield('sidebar')

    @if (is_page())
        @sidebar('sidebar')
    @endif

</aside>
