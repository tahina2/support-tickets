
@php
    $user = auth()->user();
    $profilePhoto = $user->profile_photo;
@endphp

<flux:dropdown position="bottom" align="end">
    <button
        type="button"
        class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 hover:border-indigo-200 focus:outline-none focus:ring-2 focus:ring-indigo-500"
    >
        <flux:avatar
            :src="$profilePhoto"
            :name="$user->name"
            :initials="$user->initials()"
            size="sm"
        />

        <span class="hidden xl:block max-w-32 truncate">
            {{ $user->name }}
        </span>

        <flux:icon
            name="chevron-down"
            class="size-4 text-slate-400"
        />
    </button>

    <flux:menu class="min-w-64">
        <div class="flex items-center gap-3 px-2 py-2">
            <flux:avatar
                :src="$profilePhoto"
                :name="$user->name"
                :initials="$user->initials()"
                size="lg"
            />

            <div class="min-w-0 flex-1">
                <flux:heading size="sm" class="truncate">
                    {{ $user->name }}
                </flux:heading>

                <flux:text size="xs" class="truncate text-slate-500">
                    {{ $user->email }}
                </flux:text>

                <span class="mt-1 inline-flex rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
        </div>

        <flux:menu.separator />

        <flux:menu.item
            :href="route('profile.edit')"
            icon="user"
            wire:navigate
        >
            Mon profil
        </flux:menu.item>

        <flux:menu.item

       :href="route('appearance.edit')"

        icon="cog"

        wire:navigate>

    Paramètres

</flux:menu.item>

        <flux:menu.separator />

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf

            <flux:menu.item
                as="button"
                type="submit"
                icon="arrow-right-start-on-rectangle"
                class="w-full cursor-pointer text-red-600"
                data-test="logout-button"
            >
                Déconnexion
            </flux:menu.item>
        </form>
    </flux:menu>
</flux:dropdown>

