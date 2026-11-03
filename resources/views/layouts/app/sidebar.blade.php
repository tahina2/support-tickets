<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>

    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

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

            <flux:sidebar.nav>
                <flux:sidebar.group heading="MENU PRINCIPAL" class="grid">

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

                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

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

            <x-desktop-user-menu class="hidden lg:block" />

        </flux:sidebar>

        {{-- Menu mobile --}}
        <flux:header class="lg:hidden border-b border-slate-200 bg-white">

            <flux:sidebar.toggle
                class="lg:hidden"
                icon="bars-2"
                inset="left"
            />

            <flux:spacer />

            <flux:dropdown position="top" align="end">

                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>

                    <div class="flex items-center gap-2 px-2 py-2">
                        <flux:avatar
                            :name="auth()->user()->name"
                            :initials="auth()->user()->initials()"
                        />

                        <div class="grid flex-1 text-sm">
                            <flux:heading>
                                {{ auth()->user()->name }}
                            </flux:heading>

                            <flux:text class="truncate">
                                {{ auth()->user()->email }}
                            </flux:text>
                        </div>
                    </div>

                    <flux:menu.separator />

                    <flux:menu.item
                        :href="route('profile.edit')"
                        icon="cog"
                        wire:navigate
                    >
                        Settings
                    </flux:menu.item>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                        >
                            Log out
                        </flux:menu.item>
                    </form>

                </flux:menu>
            </flux:dropdown>

        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts

    </body>
</html>
