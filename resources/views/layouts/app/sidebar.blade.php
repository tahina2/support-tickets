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

    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

        {{-- SIDEBAR --}}
        <flux:sidebar
            sticky
            collapsible="mobile"
            class="border-e border-slate-200 bg-white"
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

            {{-- RESSOURCES --}}
            <flux:sidebar.nav>
                <flux:sidebar.group heading="RESSOURCES">

                    <flux:sidebar.item
                        icon="folder-git-2"
                        href="https://github.com/tahina2/support-tickets"
                        target="_blank"
                    >
                        Repository
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="book-open-text"
                        href="https://laravel.com/docs"
                        target="_blank"
                    >
                        Documentation
                    </flux:sidebar.item>

                </flux:sidebar.group>
            </flux:sidebar.nav>

        </flux:sidebar>


        {{-- HEADER DESKTOP --}}
        <flux:header class="hidden items-center justify-end gap-4 border-b border-slate-200 bg-white px-6 lg:flex">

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
                        :href="route('profile.edit')"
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

