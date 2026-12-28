@props([
    'title',
    'description' => null,
])

<div class="uk-text-center uk-padding uk-padding-remove-horizontal uk-padding-remove-top">
    <h1 class="uk-margin-remove-bottom">{{ $title }}</h1>

    @if ($description)
        <p class="uk-text-muted uk-margin-small-top">{{ $description }}</p>
    @endif

    @isset($actions)
        <div class="uk-margin">
            {{ $actions }}
        </div>
    @endisset
</div>
