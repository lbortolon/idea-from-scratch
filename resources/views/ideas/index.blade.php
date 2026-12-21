<x-layout>
    <x-page-header title="Ideas" description="Your ideas">
        <x-slot:actions>
            <a href="{{ route('ideas.create') }}" class="uk-button uk-button-primary">Create New Idea</a>
            <ul class="uk-subnav uk-subnav-pill uk-flex-center uk-margin-medium-top">
                <x-idea.filter-button :active="$currentStatus === null" :count="$statusCounts['all']" />
                @foreach ($statusPossibleValues as $status)
                    <x-idea.filter-button :status="$status" :active="$currentStatus === $status" :count="$statusCounts[$status->value]" />
                @endforeach
            </ul>
        </x-slot:actions>
    </x-page-header>

    @if ($ideas->isEmpty())
        <p class="uk-text-lead uk-text-muted uk-text-center">No ideas found.</p>
    @else
        <x-card.grid>
            @foreach ($ideas as $idea)
                <x-card :title="$idea->title" :href="route('ideas.show', $idea)">
                    <p>{{ $idea->description }}</p>

                    <x-slot:footer>
                        <div class="uk-flex uk-flex-between uk-flex-middle">
                            <time class="uk-text-meta" datetime="{{ $idea->created_at->toIso8601String() }}">
                                {{ $idea->created_at->diffForHumans() }}
                            </time>

                            <x-idea.status-badge :status="$idea->status" />
                        </div>
                    </x-slot:footer>
                </x-card>
            @endforeach
        </x-card.grid>
    @endif
</x-layout>
