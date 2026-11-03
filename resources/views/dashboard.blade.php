<x-layouts::app :title="__('Dashboard')">

    <div class="flex flex-col gap-6">

        {{-- En-tête --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Dashboard
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Vue d'ensemble de votre support tickets.
            </p>
        </div>

        {{-- Cartes statistiques --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Total --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Total des tickets
                </p>
                <p class="mt-3 text-3xl font-bold text-gray-900">
                    {{ $totalTickets }}
                </p>
                <p class="mt-2 text-xs text-gray-400">
                    Tous les tickets
                </p>
            </div>

            {{-- Ouverts --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Tickets ouverts
                </p>
                <p class="mt-3 text-3xl font-bold text-blue-600">
                    {{ $openTickets }}
                </p>
                <p class="mt-2 text-xs text-gray-400">
                    En attente de traitement
                </p>
            </div>

            {{-- En cours --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Tickets en cours
                </p>
                <p class="mt-3 text-3xl font-bold text-amber-600">
                    {{ $inProgressTickets }}
                </p>
                <p class="mt-2 text-xs text-gray-400">
                    En cours de traitement
                </p>
            </div>

            {{-- Résolus --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Tickets résolus
                </p>
                <p class="mt-3 text-3xl font-bold text-green-600">
                    {{ $resolvedTickets }}
                </p>
                <p class="mt-2 text-xs text-gray-400">
                    Tickets terminés
                </p>
            </div>

        </div>

    </div>

</x-layouts::app>
