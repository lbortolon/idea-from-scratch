<x-layout>
    <x-page-header title="Ideas" description="Your ideas">
        <x-slot:actions>
            <a href="#create-idea" class="uk-button uk-button-primary" uk-toggle>Create New Idea</a>
            <x-modal id="create-idea" name="Create Idea">
                <div class="uk-width-large uk-margin-auto">
                <form id="create-idea-form" action="{{ route('ideas.store') }}" method="POST" class="uk-form-stacked">
                    @csrf
                    <x-form.field name="title" type="text" label="Title" placeholder="Give your idea a short name" required />

                    <x-form.field name="description" type="textarea" label="Description" placeholder="Describe your idea in a few lines" required />

                    <x-form.radio-group name="status" label="Status" :options="App\IdeaStatus::options()" :selected="App\IdeaStatus::PENDING->value" />
                </form>
                </div>
                <x-slot:footer>
                    <button type="button" class="uk-button uk-button-primary uk-modal-close">
                        Cancel
                    </button>
                    <button type="submit" form="create-idea-form" class="uk-button uk-button-primary button-solid" data-test="create-idea-button">
                        Create
                    </button>                    
                </x-slot:footer>
            </x-modal>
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
