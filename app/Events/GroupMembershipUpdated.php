<?php

namespace App\Events;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GroupMembershipUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $recipientId,
        public Chat $chat,
        public User $actor,
        public string $action,
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.chat.' . $this->recipientId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'group.membership.updated';
    }

    public function broadcastWith(): array
    {
        $recipient = User::query()->find($this->recipientId);

        return [
            'chat_id' => $this->chat->id,
            'action' => $this->action,
            'group_name' => $this->chat->name,
            'group_logo' => $this->chat->logo_path,
            'actor_id' => $this->actor->id,
            'actor_name' => $this->actor->name,
            'unread_total' => $recipient?->unreadMessagesCount() ?? 0,
        ];
    }
}

