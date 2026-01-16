{{-- Page Header Component --}}

@props([
    'title',
    'modifier' => '',
])

@if (!empty($title))
@elseif (!empty($slot->toHtml()))
    @set($title, $slot)
@else
    @set($title, App\View\Composers\App::getPageTitle())
@endif

@set($heading_class, strlen($title) > 48 ? 'h2' : '')

<h1 class="c-page-header c-page-header--{{ $modifier }} {{ $heading_class }}">
    {!! wp_kses_post($title) !!}
</h1>
