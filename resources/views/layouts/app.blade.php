<!doctype html>
<html @php(language_attributes())>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        @php(wp_head())
        @vite(['resources/css/vendor.css', 'resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body @php(body_class())>
        @php(wp_body_open())
        @php(do_action('get_header'))

        <div class="l-app" id="app">
            @include('layouts.app.header.skip')

            <header class="l-app__header">
                @include('layouts.app.header')
            </header>

            <div class="l-app__body" role="document">
                @include('layouts.app.body')
            </div>

            <footer class="l-app__footer">
                @include('layouts.app.footer')
            </footer>
        </div>

        @php(do_action('get_footer'))
        @php(wp_footer())
    </body>
</html>
