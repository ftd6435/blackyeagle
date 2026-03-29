<?php

namespace App\Notifications;

use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class NewMessageNotification extends Notification
{
    use Queueable;

    public function __construct(
        public User $sender,
        public Chat $chat,
        public Message $message,
    ) {
    }

    public function via($notifiable): array
    {
        return [WebPushChannel::class];
    }

    public function toWebPush($notifiable, $notification): WebPushMessage
    {
        $body = 'Nouveau message';

        // Keep push payload small and stable across browsers/providers.
        // Some push services have tight payload limits (~4KB), and long text bodies can cause delivery failure.
        if ($this->message->type === 'text' && filled($this->message->content)) {
            $normalized = preg_replace('/\\s+/u', ' ', trim((string) $this->message->content));
            $body = Str::limit($normalized ?? 'Nouveau message', 180);
        } elseif ($this->message->type === 'image') {
            $body = 'Image';
        } elseif ($this->message->type === 'file') {
            $body = 'Fichier';
        } elseif ($this->message->type === 'voice') {
            $body = 'Note vocale';
        }

        return (new WebPushMessage)
            ->title($this->sender->name)
            ->body($body)
            ->icon('/images/avatar.png')
            ->badge('/images/favicon.png')
            ->tag('chat-' . $this->chat->id)
            ->data([
                'url' => route('chat.view', ['chat' => $this->chat->id]),
                'chat_id' => $this->chat->id,
                'message_id' => $this->message->id,
                'sender_id' => $this->sender->id,
                'message_type' => $this->message->type,
            ])
            ->action('Ouvrir', 'open_chat');
    }
}
