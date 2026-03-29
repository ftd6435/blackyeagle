<?php

namespace App\Support;

use App\Events\UserStatusChanged;
use App\Models\User;

class ChatPresenceBroadcaster
{
    public static function broadcast(User $user, bool $isOnline): void
    {
        User::query()
            ->whereKeyNot($user->id)
            ->pluck('id')
            ->each(function (int $recipientId) use ($user, $isOnline): void {
                broadcast(new UserStatusChanged($recipientId, $user, $isOnline));
            });
    }
}
