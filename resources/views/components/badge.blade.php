{{-- $value: App\HasBadge opzionale; se assente si usa lo slot come testo. --}}
@props([
    'value' => null,
])

@php
    $variant = $value?->variant();
@endphp

<span {{ $attributes->class([
    'uk-label',
    "uk-label-{$variant}" => $variant !== null,
]) }}>{{ $value?->label() ?? $slot }}</span>
