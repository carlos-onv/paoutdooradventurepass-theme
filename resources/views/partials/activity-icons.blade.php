{{-- Activity Icons Partial --}}

<div class="p-activities">
    @foreach ($activities ?? [] as $icon)
        <span title="{{ $icon['title'] }}">
            @svg($icon['path'], 'p-activities__icon p-activities__icon--' . $icon['slug'])
        </span>
    @endforeach
</div>
