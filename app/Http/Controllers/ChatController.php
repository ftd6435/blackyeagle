<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function subscribePush(Request $request)
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'string'],
            'keys.p256dh' => ['nullable', 'string'],
            'keys.auth' => ['nullable', 'string'],
            'encoding' => ['nullable', 'string'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->updatePushSubscription(
            $validated['endpoint'],
            $validated['keys']['p256dh'] ?? null,
            $validated['keys']['auth'] ?? null,
            $validated['encoding'] ?? null,
        );

        return response()->json([
            'success' => true,
            'subscription_count' => $user->pushSubscriptions()->count(),
        ]);
    }

    public function unsubscribePush(Request $request)
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'string'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->deletePushSubscription($validated['endpoint']);

        return response()->json([
            'success' => true,
            'subscription_count' => $user->pushSubscriptions()->count(),
        ]);
    }
}
