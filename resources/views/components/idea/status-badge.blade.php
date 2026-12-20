{{-- $status: App\IdeaStatus dell'idea. --}}
@props([
    'status',
])
<span {{ $attributes->class($status->uiKitBadgeClasses()) }}>{{ $status->label() }}</span>
