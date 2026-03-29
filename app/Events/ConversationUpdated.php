<?php

namespace App\Events;

use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConversationUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $recipientId,
        public Chat $chat,
        public Message $message,
        public User $sender,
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
        return 'conversation.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'chat_id' => $this->chat->id,
            'message_id' => $this->message->id,
            'message' => $this->message->content,
            'message_type' => $this->message->type,
            'sender_id' => $this->sender->id,
            'sender_name' => $this->sender->name,
            'sent_at' => $this->message->created_at?->toIso8601String(),
            'chat_unread_count' => $this->recipientUnreadCount(),
            'unread_total' => $this->recipientUnreadTotal(),
        ];
    }

    private function recipientUnreadCount(): int
    {
        $recipient = User::query()->find($this->recipientId);

        return $recipient?->unreadMessagesInChat($this->chat) ?? 0;
    }

    private function recipientUnreadTotal(): int
    {
        $recipient = User::query()->find($this->recipientId);

        return $recipient?->unreadMessagesCount() ?? 0;
    }
}
