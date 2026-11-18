<x-layouts::auth :title="__('Connexion')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Bienvenue')" :description="__('Connectez-vous à votre espace de support')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="email"
                :label="__('Adresse e-mail')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="nom@exemple.com"
            />

            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Mot de passe')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Votre mot de passe')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-sm end-0" :href="route('password.request')" wire:navigate>
                        {{ __('Mot de passe oublié ?') }}
                    </flux:link>
                @endif
            </div>

            <flux:checkbox name="remember" :label="__('Se souvenir de moi')" :checked="old('remember')" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('Se connecter') }}
                </flux:button>
            </div>
        </form>

        <div class="relative flex items-center gap-3">
            <div class="flex-1 border-t border-slate-200"></div>
            <span class="text-sm text-slate-500">{{ __('ou continuer avec') }}</span>
            <div class="flex-1 border-t border-slate-200"></div>
        </div>

        <a href="{{ route('auth.google') }}"
           class="flex w-full items-center justify-center gap-3 rounded-lg border border-slate-300 bg-white p-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
            <img
                src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                alt=""
                class="size-5"
            >
            {{ __('Continuer avec Google') }}
        </a>

        <div class="text-center text-sm text-slate-600">
            <span>{{ __('Vous n’avez pas de compte ?') }}</span>
            <flux:link :href="route('register')" wire:navigate>{{ __('Créer un compte') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
