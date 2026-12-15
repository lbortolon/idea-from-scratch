{{-- $value: App\HasBadge opzionale; se assente si usa lo slot come testo. --}}
@props([
    'value' => null,
])

@php
    $variant = $value?->variant();
@endphp

<span {{ $attributes->class([
    'uk-label',
    "uk-label-{$variant}" => in_array($variant, ['success', 'warning', 'danger'], true),
]) }}>{{ $value?->label() ?? $slot }}</span>
