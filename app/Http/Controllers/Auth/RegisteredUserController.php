<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Traits\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    use ImageUpload;

    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        $fields = $request->validated();
        $fields['password'] = Hash::make($fields['password']);


        $user = User::create($fields);

        logActivity('created a user', [
            'added'   => [
                'name' => $user->name,
                'telephone' => $user->telephone
            ],
            'author' => [
                'name' => Auth::user()->name ?? 'System',
                'telephone' => Auth::user()->telephone ?? 'System',
            ]
        ], $user);


        if (!Auth::check()) {
            Auth::login($user);
        } else {
            return redirect()->route('settings.users')->with('success', 'Utilisateur créé avec succès.');
        }

        return redirect()->route('settings.profile')->with('success', 'Bienvenue ' . $user->name . ', votre compte a été créé avec succès !');
    }
}
