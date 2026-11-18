<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\NetworkException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleAuthController extends Controller
{
    public function redirect(): \Symfony\Component\HttpFoundation\RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): \Illuminate\Http\RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException $exception) {
            Log::warning('Google OAuth state validation failed.', [
                'exception' => $exception,
            ]);

            return redirect()->route('login')->with(
                'status',
                'La connexion Google a expiré. Merci de relancer l’authentification et de réessayer.',
            );
        } catch (ConnectException | NetworkException | RequestException $exception) {
            Log::error('Google OAuth connection failed.', [
                'exception' => $exception,
            ]);

            return redirect()->route('login')->with(
                'status',
                'Google est momentanément inaccessible depuis ce serveur. Vérifiez la connexion Internet, le pare-feu et les certificats SSL de PHP, puis réessayez.',
            );
        }

        $email = $googleUser->getEmail();

        if (! $email || ! ($googleUser->user['email_verified'] ?? false)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google doit fournir une adresse e-mail vérifiée pour vous connecter.',
            ]);
        }

        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::where('email', $email)->first();

        if (! $user) {
            $user = new User;
            $user->name = $googleUser->getName() ?? $googleUser->getNickname() ?? $email;
            $user->email = $email;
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