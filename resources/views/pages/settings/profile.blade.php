<?php

use App\Concerns\ProfileValidationRules;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;
    use WithFileUploads;

    public string $name = '';
    public string $email = '';

    public $avatar;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }


    public function updateAvatar(): void
{
    $this->validate([
        'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $user = Auth::user();

    // Enregistrer la nouvelle image
    $path = $this->avatar->store('img/avatars', 'public');

    // Récupérer l'ancienne image
    $oldAvatar = $user->avatar;

    // Mettre à jour le profil
    $user->update([
        'avatar' => $path,
    ]);

    // Supprimer l'ancienne image
    if ($oldAvatar) {
        Storage::disk('public')->delete($oldAvatar);
    }

    // Réinitialiser le formulaire
    $this->reset('avatar');

    Flux::toast(
        variant: 'success',
        text: 'Photo de profil mise à jour.'
    );
}  

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return ! Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Profile')" :subheading="__('Update your name and email address')">
        {{-- PHOTO DE PROFIL --}}
<div class="mb-8 rounded-xl border border-zinc-200 p-6 dark:border-zinc-700">

    <h3 class="text-lg font-semibold mb-4">
        Photo de profil
    </h3>

    <div class="flex items-center gap-5 mb-5">

        {{-- Aperçu de la nouvelle photo --}}
        @if ($avatar)
            <img
                src="{{ $avatar->temporaryUrl() }}"
                class="w-20 h-20 rounded-full object-cover"
                alt="Nouvelle photo"
            >

        {{-- Photo actuelle --}}
        @elseif (Auth::user()->avatar)
            <img
                src="{{ Storage::disk('public')->url(Auth::user()->avatar) }}"
                class="w-20 h-20 rounded-full object-cover"
                alt="Photo de profil"
            >

        {{-- Avatar par défaut --}}
        @else
            <div class="w-20 h-20 rounded-full bg-indigo-100 flex items-center justify-center">
                <span class="text-2xl font-bold text-indigo-600">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
            </div>
        @endif

        <div>
            <p class="font-medium text-zinc-800 dark:text-white">
                {{ Auth::user()->name }}
            </p>

            <p class="text-sm text-zinc-500">
                JPG, PNG ou WEBP (2 Mo maximum)
            </p>
        </div>

    </div>

    <form wire:submit="updateAvatar" class="space-y-4">

        <input
            type="file"
            wire:model="avatar"
            accept="image/jpeg,image/png,image/webp"
            class="block w-full text-sm text-zinc-600"
        >

        @error('avatar')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div wire:loading wire:target="avatar" class="text-sm text-indigo-600">
            Chargement de l'image...
        </div>

        <flux:button type="submit" variant="primary">
            Enregistrer la photo
        </flux:button>

    </form>

</div>

        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

                @if ($this->hasUnverifiedEmail)
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>

            </div>
        </form>

        @if ($this->showDeleteUser)
            <livewire:pages::settings.delete-user-form />
        @endif
    </x-pages::settings.layout>
</section>
