@props([
    'title',
    'href' => null,
])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<div>
    <{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class(['uk-card', 'card-surface', 'uk-flex', 'uk-flex-column', 'uk-link-reset' => $href]) }}>
        <div class="uk-card-body uk-flex-1">
            <h3 class="uk-card-title">{{ $title }}</h3>
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="uk-card-footer">
                {{ $footer }}
            </div>
        @endisset
    </{{ $tag }}>
</div>
