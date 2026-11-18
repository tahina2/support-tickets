<x-layouts::app title="Tickets">

    <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 lg:px-8">

        {{-- En-tête --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    Tickets
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Gérez et suivez toutes vos demandes de support.
                </p>
            </div>

            <a href="{{ route('tickets.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 4v16m8-8H4"/>
                </svg>

                Nouveau ticket
            </a>

        </div>

        {{-- Message de succès --}}
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 shrink-0"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>

                {{ session('success') }}

            </div>
        @endif


{{-- Recherche et filtres --}}
<div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

    <form action="{{ route('tickets.index') }}" method="GET">

        {{-- En-tête --}}
        <div class="mb-5 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35m2.1-5.4a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                </svg>
            </div>

            <div>
                <h2 class="text-base font-semibold text-slate-800">
                    Recherche et filtres
                </h2>
                <p class="text-xs text-slate-500">
                    Retrouvez rapidement un ticket
                </p>
            </div>
        </div>

        {{-- Champs --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">

            {{-- Recherche --}}
            <div class="lg:col-span-2">
                <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                    Rechercher un ticket
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                   placeholder="Rechercher par titre ou description..."
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                >
            </div>

            {{-- Statut --}}
            <div>
                <label for="status" class="mb-2 block text-sm font-medium text-slate-700">
                    Statut
                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                >
                    <option value="">Tous les statuts</option>
                    <option value="open" @selected(request('status') === 'open')>Ouvert</option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>En cours</option>
                    <option value="resolved" @selected(request('status') === 'resolved')>Résolu</option>
                </select>
            </div>

            {{-- Priorité --}}
            <div>
                <label for="priority" class="mb-2 block text-sm font-medium text-slate-700">
                    Priorité
                </label>

                <select
                    name="priority"
                    id="priority"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                >
                    <option value="">Toutes les priorités</option>
                    <option value="low" @selected(request('priority') === 'low')>Basse</option>
                    <option value="medium" @selected(request('priority') === 'medium')>Moyenne</option>
                    <option value="high" @selected(request('priority') === 'high')>Haute</option>
                </select>
            </div>

            {{-- Catégorie --}}
            <div>
                <label for="category_id" class="mb-2 block text-sm font-medium text-slate-700">
                    Catégorie
                </label>

                <select
                    name="category_id"
                    id="category_id"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                >
                    <option value="">Toutes les catégories</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected((string) request('category_id') === (string) $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        {{-- Boutons --}}
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">

            <p class="text-xs text-slate-500">
                Affinez votre recherche avec les filtres disponibles.
            </p>

            <div class="flex items-center gap-2">

                <a
                    href="{{ route('tickets.index') }}"
                    class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    Réinitialiser
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Rechercher
                </button>

            </div>
        </div>

    </form>

</div>




        {{-- Tableau des tickets --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[900px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">

                        <tr>
                            <th class="px-5 py-4">#</th>
                            <th class="px-5 py-4">Titre</th>
                            <th class="px-5 py-4">Catégorie</th>
                            <th class="px-5 py-4">Statut</th>
                            <th class="px-5 py-4">Priorité</th>
                            <th class="px-5 py-4">Auteur</th>
                            <th class="px-5 py-4">Agent</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                      @forelse ($tickets as $ticket)

    @php
        $status = strtolower($ticket->status);
        $priority = strtolower($ticket->priority);
    @endphp

    <tr class="group transition-colors duration-200 hover:bg-indigo-50/40">

        {{-- ID --}}
        <td class="whitespace-nowrap px-5 py-4">
            <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                #{{ $ticket->id }}
            </span>
        </td>

        {{-- Titre --}}
        <td class="max-w-xs px-5 py-4">
            <a href="{{ route('tickets.show', $ticket) }}"
               class="font-semibold text-slate-800 transition group-hover:text-indigo-600 hover:underline">
                {{ $ticket->title }}
            </a>
        </td>

        {{-- Catégorie --}}
        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
            {{ $ticket->category?->name ?? 'Sans catégorie' }}
        </td>

        {{-- Statut --}}
        <td class="whitespace-nowrap px-5 py-4">
            <span @class([
                'inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold',
                'bg-green-50 text-green-700 ring-1 ring-green-200' => $status === 'open',
                'bg-blue-50 text-blue-700 ring-1 ring-blue-200' => $status === 'in_progress',
                'bg-slate-100 text-slate-600 ring-1 ring-slate-200' => $status === 'resolved',
                'bg-amber-50 text-amber-700 ring-1 ring-amber-200' => !in_array($status, ['open', 'in_progress', 'resolved']),
            ])>
                <span @class([
                    'h-1.5 w-1.5 rounded-full',
                    'bg-green-500' => $status === 'open',
                    'bg-blue-500' => $status === 'in_progress',
                    'bg-slate-400' => $status === 'resolved',
                    'bg-amber-500' => !in_array($status, ['open', 'in_progress', 'resolved']),
                ])></span>

                {{ match($status) {

               'open' => 'Ouvert',

              'in_progress' => 'En cours',

              'resolved' => 'Résolu',

              'closed' => 'Fermé',

            default => ucfirst($status),

            } }}
            </span>
        </td>

        {{-- Priorité --}}
        <td class="whitespace-nowrap px-5 py-4">
            <span @class([
                'inline-flex items-center rounded-full px-3 py-1.5 text-xs font-semibold',
                'bg-red-50 text-red-700 ring-1 ring-red-200' => $priority === 'high',
                'bg-amber-50 text-amber-700 ring-1 ring-amber-200' => $priority === 'medium',
                'bg-slate-100 text-slate-600 ring-1 ring-slate-200' => $priority === 'low',
                'bg-gray-100 text-gray-700 ring-1 ring-gray-200' => !in_array($priority, ['high', 'medium', 'low']),
            ])>
                {{ match($priority) {

               'low' => 'Basse',

              'medium' => 'Moyenne',

               'high' => 'Haute',

              'urgent' => 'Urgente',

             default => ucfirst($priority),

             } }}
            </span>
        </td>

        {{-- Auteur --}}
        <td class="whitespace-nowrap px-5 py-4">
            <span class="text-sm font-medium text-slate-700">
                {{ $ticket->user?->name ?? 'Inconnu' }}
            </span>
        </td>

        {{-- Agent --}}
        <td class="whitespace-nowrap px-5 py-4">
            <span class="text-sm text-slate-600">
                {{ $ticket->agent?->name ?? 'Non assigné' }}
            </span>
        </td>

    </tr>

@empty

    <tr>
        <td colspan="7" class="px-5 py-16 text-center">

            <div class="flex flex-col items-center">

                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50 text-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-7 w-7"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.5"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>

                <h3 class="text-sm font-semibold text-slate-900">
                    Aucun ticket trouvé
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Aucun résultat ne correspond à votre recherche.
                </p>

                <a href="{{ route('tickets.index') }}"
                   class="mt-4 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                    Réinitialiser les filtres
                </a>

            </div>

        </td>
    </tr>

@endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if ($tickets->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $tickets->links() }}
                </div>
            @endif

        </div>

        {{-- Nombre de résultats --}}
        <div class="mt-4 text-sm text-slate-500">
            Affichage de {{ $tickets->firstItem() ?? 0 }}
            à {{ $tickets->lastItem() ?? 0 }}
            sur {{ $tickets->total() }} tickets.
        </div>

    </div>

</x-layouts::app>
