{{-- $status: App\IdeaStatus dell'idea. --}}
@props([
    'status',
])
<span {{ $attributes->class($status->uiBadgeClasses()) }}>{{ $status->label() }}</span>
