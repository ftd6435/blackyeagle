<?php

namespace App\Livewire;

use App\Events\ChatReadUpdated;
use App\Events\ChatMessageSent;
use App\Events\ConversationUpdated;
use App\Events\GroupMembersChanged;
use App\Events\GroupMembershipUpdated;
use App\Events\UserRecording;
use App\Events\UserTyping;
use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class ChatPage extends Component
{
    use WithFileUploads;

    public ?int $chatId = null;

    public string $message = '';

    public string $search = '';

    public array $typingUsers = [];

    public array $recordingUsers = [];

    public bool $isRecordingVoice = false;

    public string $groupName = '';

    public array $groupMembers = [];

    public bool $showGroupCreator = false;

    public bool $showGroupSettings = false;

    public string $groupEditName = '';

    public string $memberSearch = '';

    public array $groupAddMembers = [];

    public ?TemporaryUploadedFile $groupLogo = null;

    public ?TemporaryUploadedFile $attachment = null;

    public ?TemporaryUploadedFile $voiceNote = null;

    public function mount(?Chat $chat = null): void
    {
        if ($chat !== null) {
            $this->assertParticipant($chat);
            $this->chatId = $chat->id;
            $this->markChatAsRead($chat);
        } else {
            /** @var User $user */
            $user = Auth::user();

            $this->chatId = $user
                ->chats()
                ->orderByDesc('chats.last_message_at')
                ->orderByDesc('chats.updated_at')
                ->value('chats.id');

            if ($this->chatId !== null) {
                $this->markChatAsRead($this->currentChat());
            }
        }
    }

    public function getListeners(): array
    {
        $listeners = [
            'chat-typing-expired' => 'expireTypingUser',
        ];

        $userId = Auth::id();

        if ($userId !== null) {
            $listeners["echo-private:user.chat.{$userId},.conversation.updated"] = 'handleConversationUpdated';
            $listeners["echo-private:user.chat.{$userId},.chat.read.updated"] = 'handleReadUpdated';
            $listeners["echo-private:user.chat.{$userId},.chat.user.status.changed"] = 'handleStatusChanged';
            $listeners["echo-private:user.chat.{$userId},.group.membership.updated"] = 'handleGroupMembershipUpdated';
        }

        if ($this->chatId !== null) {
            $listeners["echo-private:chat.{$this->chatId},.chat.message.sent"] = 'handleIncomingMessage';
            $listeners["echo-private:chat.{$this->chatId},.user.typing"] = 'handleUserTyping';
            $listeners["echo-private:chat.{$this->chatId},.user.recording"] = 'handleUserRecording';
            $listeners["echo-private:chat.{$this->chatId},.group.members.changed"] = 'handleGroupMembersChanged';
        }

        return $listeners;
    }

    public function updatedAttachment(): void
    {
        $this->validate([
            'attachment' => ['nullable', 'file', 'max:20480'],
        ]);

        if ($this->attachment !== null) {
            $this->voiceNote = null;
        }
    }

    public function updatedVoiceNote(): void
    {
        $this->validate([
            'voiceNote' => ['nullable', 'file', 'max:15360', 'mimes:mp3,wav,webm,ogg,mp4,m4a,aac,mpeg'],
        ]);

        if ($this->voiceNote !== null) {
            $this->attachment = null;
            $this->message = '';
        }
    }

    public function broadcastRecordingState(bool $isRecording): void
    {
        $this->isRecordingVoice = $isRecording;

        $chat = $this->currentChat();

        if ($chat === null) {
            return;
        }

        /** @var User $user */
        $user = Auth::user();

        broadcast(new UserRecording($user, $chat, $isRecording))->toOthers();
    }

    public function toggleGroupCreator(): void
    {
        $this->showGroupCreator = !$this->showGroupCreator;

        if (!$this->showGroupCreator) {
            $this->resetGroupForm();
        }
    }

    public function updatedGroupLogo(): void
    {
        $this->validate([
            'groupLogo' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    public function toggleGroupSettings(): void
    {
        $chat = $this->currentChat();

        if ($chat === null || $chat->type !== 'group') {
            return;
        }

        $this->assertGroupCreator($chat);

        $this->showGroupSettings = !$this->showGroupSettings;

        if ($this->showGroupSettings) {
            $this->groupEditName = (string) ($chat->name ?? '');
            $this->memberSearch = '';
            $this->groupAddMembers = [];
            $this->groupLogo = null;
        }
    }

    public function updateGroupDetails(): void
    {
        $chat = $this->currentChat();
        abort_if($chat === null || $chat->type !== 'group', 422);
        $this->assertGroupCreator($chat);

        $this->validate([
            'groupEditName' => ['required', 'string', 'min:3', 'max:80'],
            'groupLogo' => ['nullable', 'image', 'max:4096'],
        ]);

        $payload = [
            'name' => trim($this->groupEditName),
        ];

        if ($this->groupLogo !== null) {
            $payload['logo_path'] = $this->groupLogo->store('chat/group-logos', 'public');
        }

        $chat->update($payload);

        $chat->participants
            ->each(function (User $recipient) use ($chat): void {
                broadcast(new GroupMembershipUpdated($recipient->id, $chat, Auth::user(), 'updated'));
            });

        $this->groupLogo = null;
        $this->dispatchUnreadBadgeUpdate();
    }

    public function addGroupMembers(): void
    {
        $chat = $this->currentChat();
        abort_if($chat === null || $chat->type !== 'group', 422);
        $this->assertGroupCreator($chat);

        $this->validate([
            'groupAddMembers' => ['required', 'array', 'min:1'],
            'groupAddMembers.*' => ['integer', 'exists:users,id'],
        ]);

        $chat->loadMissing('participants');
        $existingIds = $chat->participants->pluck('id')->all();

        $memberIds = collect($this->groupAddMembers)
            ->unique()
            ->reject(fn(int $userId) => in_array($userId, $existingIds, true))
            ->values();

        if ($memberIds->isEmpty()) {
            $this->groupAddMembers = [];
            return;
        }

        $timestamp = now();
        $payload = $memberIds->mapWithKeys(function (int $userId) use ($timestamp): array {
            return [
                $userId => [
                    // Consider messages prior to joining as read.
                    'last_read_at' => $timestamp,
                    'is_muted' => false,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            ];
        })->all();

        $chat->participants()->attach($payload);
        $actor = Auth::user();

        $memberIds
            ->map(fn(int $id) => User::query()->find($id))
            ->filter()
            ->each(function (User $member) use ($chat, $actor): void {
                broadcast(new GroupMembersChanged($chat, $actor, 'added', $member))->toOthers();
                broadcast(new GroupMembershipUpdated($member->id, $chat, $actor, 'added'));
            });

        $chat->participants
            ->where('id', '!=', $actor->id)
            ->each(function (User $recipient) use ($chat, $actor): void {
                broadcast(new GroupMembershipUpdated($recipient->id, $chat, $actor, 'updated'));
            });

        $this->groupAddMembers = [];
        $this->dispatchUnreadBadgeUpdate();
    }

    public function removeGroupMember(int $userId): void
    {
        $chat = $this->currentChat();
        abort_if($chat === null || $chat->type !== 'group', 422);
        $this->assertGroupCreator($chat);

        if ((int) $chat->created_by === $userId) {
            abort(422, 'Impossible de retirer le createur du groupe.');
        }

        $member = User::query()->findOrFail($userId);
        $chat->participants()->detach($member->id);

        $actor = Auth::user();
        broadcast(new GroupMembersChanged($chat, $actor, 'removed', $member))->toOthers();
        broadcast(new GroupMembershipUpdated($member->id, $chat, $actor, 'removed'));

        $chat->participants()->pluck('id')->each(function (int $recipientId) use ($chat, $actor): void {
            broadcast(new GroupMembershipUpdated($recipientId, $chat, $actor, 'updated'));
        });

        $this->dispatchUnreadBadgeUpdate();
    }

    public function createGroup()
    {
        $this->validate([
            'groupName' => ['required', 'string', 'min:3', 'max:80'],
            'groupMembers' => ['required', 'array', 'min:1'],
            'groupMembers.*' => ['integer', 'exists:users,id'],
        ]);

        /** @var User $currentUser */
        $currentUser = Auth::user();
        $memberIds = collect($this->groupMembers)
            ->push($currentUser->id)
            ->unique()
            ->values();

        $chat = DB::transaction(function () use ($currentUser, $memberIds): Chat {
            $chat = Chat::query()->create([
                'type' => 'group',
                'name' => trim($this->groupName),
                'created_by' => $currentUser->id,
            ]);

            $timestamp = now();
            $payload = $memberIds->mapWithKeys(function (int $userId) use ($currentUser, $timestamp): array {
                return [
                    $userId => [
                        'last_read_at' => $userId === $currentUser->id ? $timestamp : null,
                        'is_muted' => false,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ],
                ];
            })->all();

            $chat->participants()->attach($payload);

            return $chat;
        });

        $this->resetGroupForm();
        $this->openChat($chat->fresh('participants'));
    }

    public function selectChat(int $chatId)
    {
        $chat = Chat::query()->with('participants')->findOrFail($chatId);
        $this->assertParticipant($chat);
        $this->openChat($chat);
    }

    public function startConversation(int $userId)
    {
        abort_if($userId === Auth::id(), 422);

        $otherUser = User::query()->findOrFail($userId);
        $chat = $this->findOrCreatePrivateChat($otherUser);
        $this->openChat($chat);
    }

    public function removeAttachment(): void
    {
        $this->attachment = null;
    }

    public function removeVoiceNote(): void
    {
        $this->voiceNote = null;
        $this->isRecordingVoice = false;
    }

    public function markAsRead(?int $chatId = null): void
    {
        $chat = $chatId !== null
            ? Chat::query()->forUser(Auth::user())->find($chatId)
            : $this->currentChat();

        if ($chat === null) {
            return;
        }

        $this->markChatAsRead($chat);
    }

    public function sendMessage(): void
    {
        $this->validate([
            'message' => ['nullable', 'string', 'max:4000'],
            'attachment' => ['nullable', 'file', 'max:20480'],
            'voiceNote' => ['nullable', 'file', 'max:15360', 'mimes:mp3,wav,webm,ogg,mp4,m4a,aac,mpeg'],
        ]);

        $chat = $this->currentChat();
        abort_if($chat === null, 422, 'Aucune conversation active.');

        /** @var User $sender */
        $sender = Auth::user();
        $content = $this->voiceNote !== null ? '' : trim($this->message);

        if ($content === '' && $this->attachment === null && $this->voiceNote === null) {
            return;
        }

        $attachment = $this->attachment;
        $voiceNote = $this->voiceNote;

        $message = DB::transaction(function () use ($chat, $sender, $content, $attachment, $voiceNote): Message {
            $payload = [
                'chat_id' => $chat->id,
                'sender_id' => $sender->id,
                'type' => 'text',
                'content' => $content !== '' ? $content : null,
            ];

            if ($voiceNote !== null) {
                $payload['type'] = 'voice';
                $payload['audio_path'] = $voiceNote->store('chat/voice-notes', 'public');
                $payload['attachment_name'] = $voiceNote->getClientOriginalName();
                $payload['attachment_mime'] = $voiceNote->getMimeType();
            } elseif ($attachment !== null) {
                $storedPath = $attachment->store('chat/attachments', 'public');
                $mimeType = $attachment->getMimeType();
                $extension = strtolower($attachment->getClientOriginalExtension());
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];

                $payload['type'] = str_starts_with((string) $mimeType, 'image/') || in_array($extension, $imageExtensions, true)
                    ? 'image'
                    : 'file';
                $payload['attachment_path'] = $storedPath;
                $payload['attachment_name'] = $attachment->getClientOriginalName();
                $payload['attachment_mime'] = $mimeType;
            }

            $message = Message::query()->create($payload);

            $chat->update([
                'last_message_id' => $message->id,
                'last_message_at' => $message->created_at,
            ]);

            $chat->participants()->updateExistingPivot($sender->id, [
                'last_read_at' => now(),
                'updated_at' => now(),
            ]);

            return $message;
        });

        $chat = $chat->fresh(['participants', 'lastMessage.sender']);
        $message = $message->fresh('sender');
        $this->message = '';
        $this->typingUsers = [];
        $this->recordingUsers = [];
        $this->attachment = null;
        $this->voiceNote = null;
        $this->isRecordingVoice = false;
        $this->dispatchUnreadBadgeUpdate();

        broadcast(new ChatMessageSent($chat, $message, $sender))->toOthers();

        $chat->participants
            ->where('id', '!=', $sender->id)
            ->each(function (User $recipient) use ($chat, $message, $sender): void {
                broadcast(new ConversationUpdated($recipient->id, $chat, $message, $sender));

                if ($recipient->pushSubscriptions()->exists()) {
                    $recipient->notify(new NewMessageNotification($sender, $chat, $message));
                }
            });

        $this->dispatch('chat-scroll-bottom');
    }

    public function notifyTyping(string $value = ''): void
    {
        $chat = $this->currentChat();

        if ($chat === null || trim($value) === '') {
            return;
        }

        /** @var User $user */
        $user = Auth::user();

        broadcast(new UserTyping($user, $chat))->toOthers();
    }

    public function handleIncomingMessage(array $payload): void
    {
        if (($payload['chat_id'] ?? null) !== $this->chatId) {
            return;
        }

        $chat = $this->currentChat();

        if ($chat !== null) {
            $this->markAsRead($chat->id);
        }

        $this->typingUsers = [];
        $this->recordingUsers = [];
        $this->dispatch('chat-scroll-bottom');
    }

    public function handleConversationUpdated(array $payload): void
    {
        if (($payload['chat_id'] ?? null) === $this->chatId) {
            $this->markAsRead($this->chatId);
        }
    }

    public function handleGroupMembershipUpdated(array $payload): void
    {
        $action = (string) ($payload['action'] ?? '');
        $chatId = (int) ($payload['chat_id'] ?? 0);

        if ($action === 'removed' && $chatId > 0 && $chatId === (int) $this->chatId) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $this->chatId = $user->chats()
                ->orderByDesc('chats.last_message_at')
                ->orderByDesc('chats.updated_at')
                ->value('chats.id');
        }

        $this->dispatchUnreadBadgeUpdate();
    }

    public function handleGroupMembersChanged(array $payload): void
    {
        if ((int) ($payload['chat_id'] ?? 0) !== (int) $this->chatId) {
            return;
        }

        $this->dispatchUnreadBadgeUpdate();
    }

    public function handleStatusChanged(): void
    {
        //
    }

    public function handleReadUpdated(array $payload): void
    {
        if (($payload['chat_id'] ?? null) !== $this->chatId) {
            return;
        }

        $this->dispatchUnreadBadgeUpdate();
    }

    public function handleUserTyping(array $payload): void
    {
        if (($payload['chat_id'] ?? null) !== $this->chatId) {
            return;
        }

        $userId = (int) ($payload['user_id'] ?? 0);

        if ($userId === Auth::id()) {
            return;
        }

        $this->typingUsers[$userId] = $payload['user_name'] ?? 'Utilisateur';

        $this->dispatch(
            'chat-typing-received',
            chatId: $this->chatId,
            userId: $userId,
        );
    }

    public function handleUserRecording(array $payload): void
    {
        if (($payload['chat_id'] ?? null) !== $this->chatId) {
            return;
        }

        $userId = (int) ($payload['user_id'] ?? 0);

        if ($userId === Auth::id()) {
            return;
        }

        if (($payload['is_recording'] ?? false) === true) {
            $this->recordingUsers[$userId] = $payload['user_name'] ?? 'Utilisateur';
        } else {
            unset($this->recordingUsers[$userId]);
        }
    }

    public function expireTypingUser($chatId, $userId): void
    {
        if ((int) $chatId !== $this->chatId) {
            return;
        }

        unset($this->typingUsers[(int) $userId]);
    }

    public function render()
    {
        \Illuminate\Support\Facades\View::share('title', 'Chats');
        \Illuminate\Support\Facades\View::share('breadcrumb', 'Communication > Chats');

        $activeChat = $this->currentChat();
        $currentUserId = Auth::id();

        return view('livewire.chat-page', [
            'activeChat' => $activeChat,
            'sidebarItems' => $this->sidebarItems(),
            'messages' => $activeChat?->messages()->with('sender')->latest()->take(100)->get()->reverse()->values() ?? collect(),
            'typingLabel' => collect($this->typingUsers)->values()->implode(', '),
            'recordingLabel' => collect($this->recordingUsers)->values()->implode(', '),
            'webPushPublicKey' => config('webpush.vapid.public_key'),
            'directoryUsers' => $this->directoryUsers(),
            'groupIsCreator' => $activeChat?->type === 'group' && $currentUserId !== null && (int) $activeChat->created_by === (int) $currentUserId,
            'groupAddableUsers' => $activeChat?->type === 'group' ? $this->addableUsers($activeChat) : collect(),
        ]);
    }

    private function currentChat(): ?Chat
    {
        if ($this->chatId === null) {
            return null;
        }

        return Chat::query()
            ->forUser(Auth::user())
            ->with(['participants', 'lastMessage.sender'])
            ->find($this->chatId);
    }

    private function conversationItems(): Collection
    {
        /** @var User $user */
        $user = Auth::user();

        return $user->chats()
            ->with(['participants', 'lastMessage.sender'])
            ->orderByDesc('chats.last_message_at')
            ->orderByDesc('chats.updated_at')
            ->get()
            ->map(function (Chat $chat) use ($user): array {
                $other = $chat->otherParticipant($user);
                $lastReadAt = $chat->pivot->last_read_at;

                $unreadCount = $chat->messages()
                    ->where('sender_id', '!=', $user->id)
                    ->when($lastReadAt, fn($query) => $query->where('created_at', '>', $lastReadAt))
                    ->count();

                $lastMessagePreview = match ($chat->lastMessage?->type) {
                    'image' => 'Image',
                    'file' => 'Fichier',
                    'voice' => 'Note vocale',
                    default => $chat->lastMessage?->content ?? 'Nouvelle conversation',
                };

                return [
                    'source' => 'chat',
                    'id' => $chat->id,
                    'name' => $chat->displayNameFor($user),
                    'avatar' => $chat->type === 'group'
                        ? ($chat->logo_path ? asset('storage/' . $chat->logo_path) : asset('images/logo.png'))
                        : ($other?->image ? asset($other->image) : asset('images/avatar.png')),
                    'is_online' => $chat->type === 'group' ? false : ($other?->is_online ?? false),
                    'last_seen_at' => $chat->type === 'group'
                        ? $chat->participants->count() . ' membres'
                        : $other?->last_seen_at?->diffForHumans(),
                    'last_message' => $lastMessagePreview,
                    'last_message_at' => $chat->last_message_at?->diffForHumans(),
                    'unread_count' => $unreadCount,
                    'type' => $chat->type,
                    'participant_user_id' => $chat->type === 'private' ? $other?->id : null,
                ];
            });
    }

    private function sidebarItems(): Collection
    {
        $searchTerm = Str::lower(trim($this->search));

        $conversationItems = $this->conversationItems();

        if ($searchTerm !== '') {
            $conversationItems = $conversationItems->filter(function (array $item) use ($searchTerm): bool {
                return Str::contains(Str::lower((string) ($item['name'] ?? '')), $searchTerm)
                    || Str::contains(Str::lower((string) ($item['last_message'] ?? '')), $searchTerm);
            })->values();
        }

        $existingPrivateUserIds = $conversationItems
            ->pluck('participant_user_id')
            ->filter()
            ->values()
            ->all();

        $directoryItems = $this->directoryUsers()
            ->reject(fn(User $user) => in_array($user->id, $existingPrivateUserIds, true))
            ->map(function (User $user): array {
                return [
                    'source' => 'user',
                    'id' => $user->id,
                    'name' => $user->name,
                    'avatar' => $user->image ? asset($user->image) : asset('images/avatar.png'),
                    'is_online' => $user->is_online,
                    'last_seen_at' => $user->is_online ? 'Disponible' : ($user->last_seen_at?->diffForHumans() ?? 'Hors ligne'),
                    'last_message' => 'Demarrer une discussion',
                    'last_message_at' => null,
                    'unread_count' => 0,
                    'type' => 'user',
                ];
            });

        $items = $conversationItems->concat($directoryItems)->values();

        if ($searchTerm === '') {
            return $items;
        }

        return $items->filter(function (array $item) use ($searchTerm): bool {
            // Directory users are already filtered in SQL, but keeping this here makes behavior consistent.
            return Str::contains(Str::lower((string) ($item['name'] ?? '')), $searchTerm)
                || Str::contains(Str::lower((string) ($item['last_message'] ?? '')), $searchTerm);
        })->values();
    }

    private function directoryUsers(): Collection
    {
        return User::query()
            ->whereKeyNot(Auth::id())
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($searchQuery): void {
                    $searchQuery
                        ->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('telephone', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByDesc('is_online')
            ->orderBy('name')
            ->limit(12)
            ->get();
    }

    private function addableUsers(Chat $chat): Collection
    {
        $chat = $chat->loadMissing('participants');
        $excludedIds = $chat->participants->pluck('id')->push(Auth::id())->filter()->values()->all();
        $term = trim($this->memberSearch);

        return User::query()
            ->whereNotIn('id', $excludedIds)
            ->when($term !== '', function ($query) use ($term): void {
                $query->where(function ($searchQuery) use ($term): void {
                    $searchQuery
                        ->where('name', 'like', '%' . $term . '%')
                        ->orWhere('telephone', 'like', '%' . $term . '%')
                        ->orWhere('email', 'like', '%' . $term . '%');
                });
            })
            ->orderByDesc('is_online')
            ->orderBy('name')
            ->limit(12)
            ->get();
    }

    private function assertParticipant(Chat $chat): void
    {
        abort_unless(
            $chat->participants()->whereKey(Auth::id())->exists(),
            403
        );
    }

    private function assertGroupCreator(Chat $chat): void
    {
        abort_unless(
            $chat->type === 'group' && (int) $chat->created_by === (int) Auth::id(),
            403
        );
    }

    private function markChatAsRead(?Chat $chat): void
    {
        if ($chat === null) {
            return;
        }

        /** @var User $currentUser */
        $currentUser = Auth::user();
        $chat = $chat->loadMissing('participants');
        $participant = $chat->participants->firstWhere('id', $currentUser->id);
        $lastReadAt = $participant?->pivot?->last_read_at;

        $hasUnreadMessages = $chat->messages()
            ->where('sender_id', '!=', $currentUser->id)
            ->when($lastReadAt, fn($query) => $query->where('created_at', '>', $lastReadAt))
            ->exists();

        if (!$hasUnreadMessages) {
            $this->dispatchUnreadBadgeUpdate();
            return;
        }

        $readAt = now();

        $chat->participants()->updateExistingPivot(Auth::id(), [
            'last_read_at' => $readAt,
            'updated_at' => $readAt,
        ]);

        $chat->participants
            ->where('id', '!=', $currentUser->id)
            ->each(function (User $recipient) use ($chat, $currentUser, $readAt): void {
                broadcast(new ChatReadUpdated($recipient->id, $chat, $currentUser, $readAt->toIso8601String()));
            });

        $this->dispatchUnreadBadgeUpdate();
    }

    private function findOrCreatePrivateChat(User $otherUser): Chat
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        $existingChat = Chat::query()
            ->where('type', 'private')
            ->whereHas('participants', fn($query) => $query->whereKey($currentUser->id))
            ->whereHas('participants', fn($query) => $query->whereKey($otherUser->id))
            ->withCount('participants')
            ->get()
            ->firstWhere('participants_count', 2);

        if ($existingChat !== null) {
            return $existingChat;
        }

        return DB::transaction(function () use ($currentUser, $otherUser): Chat {
            $chat = Chat::query()->create([
                'type' => 'private',
                'created_by' => $currentUser->id,
            ]);

            $timestamp = now();

            $chat->participants()->attach([
                $currentUser->id => [
                    'last_read_at' => $timestamp,
                    'is_muted' => false,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
                $otherUser->id => [
                    'last_read_at' => null,
                    'is_muted' => false,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            ]);

            return $chat;
        });
    }

    private function resetGroupForm(): void
    {
        $this->groupName = '';
        $this->groupMembers = [];
        $this->showGroupCreator = false;
    }

    private function openChat(Chat $chat): void
    {
        $this->chatId = $chat->id;
        $this->markAsRead($chat->id);
        $this->typingUsers = [];
        $this->recordingUsers = [];
        $this->isRecordingVoice = false;
        $this->showGroupSettings = false;
        $this->memberSearch = '';
        $this->groupAddMembers = [];
        $this->groupLogo = null;
        $this->dispatch('chat-scroll-bottom');
    }

    private function dispatchUnreadBadgeUpdate(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->dispatch('chat-unread-updated', total: $user->fresh()->unreadMessagesCount());
    }
}
