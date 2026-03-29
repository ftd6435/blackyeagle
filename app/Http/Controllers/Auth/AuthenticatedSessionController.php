<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Support\ChatPresenceBroadcaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();
        $request->session()->regenerate();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update(['is_online' => true, 'last_seen_at' => now()]);
        ChatPresenceBroadcaster::broadcast($user->fresh(), true);

        logActivity('user login', [
            'telephone' => $request->telephone,
        ]);

        if (!$user->hasAnyAccess()) {
            return redirect()->intended(route('settings.profile'));
        }

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        logActivity('user logout', [
            'telephone' => $user->telephone,
        ]);

        $user->update(['is_online' => false, 'last_seen_at' => now()]);
        ChatPresenceBroadcaster::broadcast($user->fresh(), false);

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
