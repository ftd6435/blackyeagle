@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="text-2xl font-bold mb-4">Chat: {{ $chat->name ?? 'Chat #' . $chat->id }}</h2>
        <div class="bg-white rounded shadow p-4 mb-4">
            <!-- Messages and chat UI here -->
            <p>Chat messages will appear here.</p>
        </div>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
    </div>
@endsection
