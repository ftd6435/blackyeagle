<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ChatSidebar extends Component
{
    public function render()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $chats = Auth::check()
            ? $user->chats()->with('participants')->orderByDesc('chats.last_message_at')->get()
            : collect();

        return view('livewire.chat-sidebar', [
            'chats' => $chats,
        ]);
    }
}
