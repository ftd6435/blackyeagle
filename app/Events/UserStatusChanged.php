<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserStatusChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $recipientId,
        public User $user,
        public bool $isOnline,
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.chat.' . $this->recipientId),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'user_id' => $this->user->id,
            'status' => $this->isOnline,
            'last_seen_at' => $this->user->last_seen_at?->toIso8601String(),
        ];
    }

    public function broadcastAs(): string
    {
        return 'chat.user.status.changed';
    }
}
