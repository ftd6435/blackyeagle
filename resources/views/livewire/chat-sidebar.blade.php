<div class="p-4 bg-white rounded-4 border">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Chats</h5>
        <a href="{{ route('chat.view') }}" class="btn btn-sm btn-dark">Open</a>
    </div>

    <div class="list-group">
        @forelse ($chats as $chat)
            <a href="{{ route('chat.view', ['chat' => $chat->id]) }}" class="list-group-item list-group-item-action">
                {{ $chat->displayNameFor(auth()->user()) }}
            </a>
        @empty
            <div class="text-muted small">No conversations yet.</div>
        @endforelse
    </div>
</div>
