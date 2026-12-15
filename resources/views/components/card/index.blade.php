@props([
    'title',
])

<div>
    <div {{ $attributes->class(['uk-card', 'uk-card-default', 'uk-flex', 'uk-flex-column']) }}>
        <div class="uk-card-body uk-flex-1">
            <h3 class="uk-card-title">{{ $title }}</h3>
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="uk-card-footer">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
