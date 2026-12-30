@props([
    'id',
    'title',
])

<div id="{{ $id }}" uk-modal>
    <div {{ $attributes->class(['uk-modal-dialog', 'modal-surface']) }}>
        <button class="uk-modal-close-default" type="button" uk-close></button>

        <div class="uk-modal-header">
            <h2 class="uk-modal-title">{{ $title }}</h2>
        </div>

        <div class="uk-modal-body">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="uk-modal-footer uk-text-right">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
