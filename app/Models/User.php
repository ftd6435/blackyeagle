<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use NotificationChannels\WebPush\HasPushSubscriptions;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasPushSubscriptions;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'telephone',
        'role',
        'image',
        'status',
        'password',
        'password_updates',
        'is_online',
        'last_seen_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_online' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    // In your User model
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isRegularUser()
    {
        return $this->role === 'user';
    }

    public function clientCodes(): HasMany
    {
        return $this->hasMany(ClientCodeModel::class, 'assigned_to');
    }

    public function chats(): BelongsToMany
    {
        return $this->belongsToMany(Chat::class)
            ->withPivot(['last_read_at', 'is_muted'])
            ->withTimestamps();
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class)->withTimestamps();
    }

    public function hasPermission(string $key): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->permissions()->where('key', $key)->exists();
    }

    public function hasAnyAccess(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->permissions()->exists();
    }

    public function canAccessRoute(string $routeName): bool
    {
        // Profile is always accessible after login.
        if ($routeName === 'settings.profile' || $routeName === 'logout') {
            return true;
        }

        // Allow push endpoints when the user can access chat.
        if ($routeName === 'push.subscribe' || $routeName === 'push.unsubscribe') {
            return $this->hasPermission('route.chat.view');
        }

        return $this->hasPermission('route.' . $routeName);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function unreadMessagesCount(): int
    {
        return (int) DB::table('messages as m')
            ->join('chat_user as cu', 'cu.chat_id', '=', 'm.chat_id')
            ->where('cu.user_id', $this->id)
            ->where('m.sender_id', '!=', $this->id)
            ->where(function ($query) {
                $query
                    ->whereNull('cu.last_read_at')
                    ->orWhereColumn('m.created_at', '>', 'cu.last_read_at');
            })
            ->count();
    }

    public function unreadMessagesInChat(Chat $chat): int
    {
        return (int) DB::table('messages as m')
            ->join('chat_user as cu', 'cu.chat_id', '=', 'm.chat_id')
            ->where('cu.user_id', $this->id)
            ->where('m.chat_id', $chat->id)
            ->where('m.sender_id', '!=', $this->id)
            ->where(function ($query) {
                $query
                    ->whereNull('cu.last_read_at')
                    ->orWhereColumn('m.created_at', '>', 'cu.last_read_at');
            })
            ->count();
    }
}
