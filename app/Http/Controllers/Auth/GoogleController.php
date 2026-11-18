<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::where('email', $googleUser->getEmail())->first();

        if (! $user) {
            $user = new User;

            $user->name = $googleUser->getName() ?? $googleUser->getNickname() ?? 'Utilisateur Google';
            $user->email = $googleUser->getEmail();
            $user->password = Hash::make(Str::random(40));
            $user->role = 'client';
            $user->email_verified_at = now();
        }

        $user->google_id = $googleUser->getId();
        $user->google_avatar = $googleUser->getAvatar();

        $user->save();

        Auth::login($user);

        request()->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
