<div class="l-body o-wrap">
    <div class="l-body__wrap">
        <hr class="hidden">

        @if (App\display('masthead'))
            @hasSection('masthead')
                <div class="l-body__masthead">
                    @include('layouts.app.body.masthead')
                </div>
            @endif
        @endif

        <div class="l-body__content">
            @include('layouts.app.body.content')
        </div>

        @if (App\display('sidebar'))
            <div class="l-body__sidebar">
                @include('layouts.app.body.sidebar')
            </div>
        @endif

    </div>

    <div class="l-body__slogan"></div>
</div>
