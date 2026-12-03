<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>

    @php
        $user = auth()->user();

        $unreadCount = $user->unreadNotifications()->count();

        $profilePhoto = $user->avatar
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar)
            : $user->google_avatar;
    @endphp

    <body class="min-h-screen bg-[#f6f7fb] text-slate-900 antialiased">

        {{-- SIDEBAR --}}
        <flux:sidebar
            sticky
            collapsible="mobile"
            class="border-e border-slate-200 bg-white shadow-[2px_0_16px_rgba(15,23,42,0.025)]"
        >
            <flux:sidebar.header>
                <x-app-logo
                    :sidebar="true"
                    href="{{ route('dashboard') }}"
                    wire:navigate
                />

                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            {{-- MENU PRINCIPAL --}}
            <flux:sidebar.nav>
                <flux:sidebar.group heading="MENU PRINCIPAL">

                    <flux:sidebar.item
                        icon="layout-grid"
                        :href="route('dashboard')"
                        :current="request()->routeIs('dashboard')"
                        wire:navigate
                    >
                        Dashboard
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="ticket"
                        :href="route('tickets.index')"
                        :current="request()->routeIs('tickets.*')"
                        wire:navigate
                    >
                        Tickets
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="bell"
                        :href="route('notifications.index')"
                        :current="request()->routeIs('notifications.*')"
                        wire:navigate
                    >
                        Notifications

                        @if ($unreadCount > 0)
                            <span class="ms-auto rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </flux:sidebar.item>

                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            {{-- MON COMPTE --}}
            <flux:sidebar.nav>
                <flux:sidebar.group heading="MON COMPTE">
                    <flux:sidebar.item
                        icon="user"
                        :href="route('profile.edit')"
                        :current="request()->routeIs('profile.edit')"
                        wire:navigate
                    >
                        Profil
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="cog"
                        :href="route('appearance.edit')"
                        :current="request()->routeIs('appearance.edit')"
                        wire:navigate
                    >
                        Paramètres
                    </flux:sidebar.item>

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:sidebar.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer text-rose-600 hover:text-rose-700"
                        >
                            Déconnexion
                        </flux:sidebar.item>
                    </form>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <div class="mx-3 mb-3 mt-auto rounded-2xl border border-indigo-100 bg-indigo-50/80 p-3">
                <div class="flex items-center gap-2 text-indigo-700">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-white shadow-sm">
                        <flux:icon name="chat-bubble-left-right" class="size-5" />
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold">Support Tickets</p>
                        <p class="text-xs text-indigo-600/80">Toujours à votre écoute</p>
                    </div>
                </div>
            </div>

        </flux:sidebar>


        {{-- HEADER DESKTOP --}}
        <flux:header class="hidden h-[72px] items-center justify-end gap-4 border-b border-slate-200/80 bg-white/95 px-6 shadow-sm lg:flex">

            {{-- Notifications --}}
            <x-notification-dropdown />

            {{-- Profil utilisateur --}}
            <x-desktop-user-menu class="block" />

        </flux:header>


        {{-- HEADER MOBILE --}}
        <flux:header class="border-b border-slate-200 bg-white lg:hidden">

            <flux:sidebar.toggle
                class="lg:hidden"
                icon="bars-2"
                inset="left"
            />

            <flux:spacer />

            {{-- Notifications --}}
            <x-notification-dropdown />

            {{-- Profil utilisateur --}}
            <flux:dropdown position="top" align="end">

                <flux:profile
                    :avatar="$profilePhoto"
                    :initials="$user->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>

                    <div class="flex items-center gap-2 px-2 py-2">

                        <flux:avatar
                            :src="$profilePhoto"
                            :name="$user->name"
                            :initials="$user->initials()"
                        />

                        <div class="grid flex-1 text-sm">
                            <flux:heading>
                                {{ $user->name }}
                            </flux:heading>

                            <flux:text class="truncate">
                                {{ $user->email }}
                            </flux:text>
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
                        wire:navigate
                    >
                        Paramètres
                    </flux:menu.item>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                        >
                            Déconnexion
                        </flux:menu.item>
                    </form>

                </flux:menu>

            </flux:dropdown>

        </flux:header>


        {{-- CONTENU PRINCIPAL --}}
        
        {{ $slot }}
        


        {{-- MODALE NOTIFICATIONS --}}
        <x-notification-modal />

        {{-- TOAST --}}
        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts

    </body>
</html>

