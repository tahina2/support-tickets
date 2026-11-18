<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gradient-to-br from-sky-50 via-white to-blue-100 text-slate-900 antialiased">
        <main class="flex min-h-svh flex-col items-center justify-center gap-5 p-5 sm:p-8">
            <a href="{{ route('home') }}" wire:navigate aria-label="{{ config('app.name') }}">
                <img
                    src="{{ asset('images/support-tickets-tahina.png') }}"
                    alt="Support Tickets Tahina"
                    class="h-auto w-40 sm:w-48"
                >
            </a>
            <div class="w-full max-w-md">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-9">
                    {{ $slot }}
                </div>
            </div>
            <p class="text-center text-xs text-slate-500">
                Assistance informatique · Support Tickets Tahina
            </p>
        </main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
