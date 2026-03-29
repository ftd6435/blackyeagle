<?php

namespace App\Http\Middleware;

use App\Support\ChatPresenceBroadcaster;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackOnlineStatus
{
    /**
     * Update the user's online status and last_seen_at on every authenticated request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $wasOnline = $user->is_online;

            $user->update([
                'is_online' => true,
                'last_seen_at' => now(),
            ]);

            if (!$wasOnline) {
                ChatPresenceBroadcaster::broadcast($user->fresh(), true);
            }
        }

        return $next($request);
    }
}
