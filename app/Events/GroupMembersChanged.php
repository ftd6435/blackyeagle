<?php

namespace App\Events;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GroupMembersChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Chat $chat,
        public User $actor,
        public string $action,
        public User $member,
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->chat->id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'group.members.changed';
    }

    public function broadcastWith(): array
    {
        return [
            'chat_id' => $this->chat->id,
            'action' => $this->action,
            'actor_id' => $this->actor->id,
            'actor_name' => $this->actor->name,
            'member_id' => $this->member->id,
            'member_name' => $this->member->name,
            'members_count' => $this->chat->participants()->count(),
        ];
    }
}

