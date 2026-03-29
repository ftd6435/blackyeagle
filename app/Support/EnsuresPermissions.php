<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;

trait EnsuresPermissions
{
    protected function ensurePermission(string $key): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        abort_unless($user !== null && $user->hasPermission($key), 403);
    }
}

