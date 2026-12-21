{{--
    Link alla pagina precedente. Usa il fallback se il referer manca, punta a un altro
    host o coincide con la pagina corrente (es. dopo un reload).
--}}
@props([
    'fallback' => url('/'),
])

@php
    $previousUrl = url()->previous($fallback);
    $isUsablePreviousUrl = parse_url($previousUrl, PHP_URL_HOST) === request()->getHost()
        && $previousUrl !== url()->full();
@endphp

<a href="{{ $isUsablePreviousUrl ? $previousUrl : $fallback }}" {{ $attributes->class(['uk-link-muted', 'uk-flex-inline', 'uk-flex-middle', 'uk-text-small']) }}>
    <span uk-icon="icon: arrow-left" class="uk-margin-small-right"></span>
    Back
</a>
