<x-layout>
    <div class="uk-flex uk-flex-between uk-flex-middle">
        <x-back-link :fallback="route('ideas.index')" />

        <div class="uk-flex uk-flex-middle">
            <a href="{{ route('ideas.edit', $idea) }}" class="uk-icon-button" uk-icon="pencil" uk-tooltip="Edit" aria-label="Edit idea"></a>

            <form method="POST" action="{{ route('ideas.destroy', $idea) }}" class="uk-margin-small-left" onsubmit="return confirm('Delete this idea?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="uk-icon-button" uk-icon="trash" uk-tooltip="Delete" aria-label="Delete idea"></button>
            </form>
        </div>
    </div>
    <div class="idea-meta uk-flex uk-flex-middle">
        <x-idea.status-badge :status="$idea->status" />
        <span class="uk-text-meta uk-margin-small-left uk-margin-small-right">·</span>
        <time class="uk-text-meta" datetime="{{ $idea->created_at->toIso8601String() }}" title="{{ $idea->created_at->format('d/m/Y H:i') }}">
            Created {{ $idea->created_at->diffForHumans() }}
        </time>
    </div>

    <x-page-header title="{{ $idea->title }}" description="{{ $idea->description }}" />

    @if ($idea->links->count())
        <section class="uk-width-xlarge uk-margin-auto">
            <h2 class="uk-heading-line uk-text-center uk-h5 uk-text-muted"><span>Links</span></h2>

            <ul class="uk-list uk-list-divider">
                @foreach ($idea->links as $link)
                    <li>
                        <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="uk-link-muted uk-flex uk-flex-middle">
                            <span uk-icon="icon: link" class="uk-margin-small-right"></span>
                            <span class="uk-text-truncate">{{ $link }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layout>
