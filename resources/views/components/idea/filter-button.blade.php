{{-- $status: App\IdeaStatus da filtrare, null per "All Ideas". $active: true se è il filtro corrente. $count: numero di idee per quel filtro. --}}
@props([
    'status' => null,
    'active' => false,
    'count' => 0,
])

<li @class(['uk-active' => $active])>
    <a href="{{ $status ? route('ideas.index', ['status' => $status->value]) : route('ideas.index') }}"
       @if ($active) aria-current="page" @endif>
        {{ $status?->label() ?? 'All Ideas' }}
        <span class="uk-badge uk-margin-small-left">{{ $count }}</span>
    </a>
</li>
