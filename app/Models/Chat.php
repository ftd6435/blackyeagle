<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chat extends Model
{
    protected $fillable = [
        'type',
        'name',
        'logo_path',
        'created_by',
        'last_message_id',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function lastMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['last_read_at', 'is_muted'])
            ->withTimestamps();
    }

    public function scopeForUser($query, User $user)
    {
        return $query->whereHas('participants', fn($participants) => $participants->whereKey($user->id));
    }

    public function otherParticipant(User $user): ?User
    {
        return $this->participants
            ->firstWhere('id', '!=', $user->id);
    }

    public function displayNameFor(User $user): string
    {
        if ($this->type === 'group' && filled($this->name)) {
            return $this->name;
        }

        return $this->otherParticipant($user)?->name ?? 'Conversation';
    }
}
