<x-layouts::app :title="'Ticket #' . $ticket->id">

    @php
        $status = strtolower($ticket->status);
        $priority = strtolower($ticket->priority);
    @endphp

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6">

        {{-- En-tête --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div class="space-y-3">

                <a href="{{ route('tickets.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-indigo-600">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>

                    Retour aux tickets
                </a>

                <div>
                    <p class="text-sm font-medium text-indigo-600">
                        Ticket #{{ $ticket->id }}
                    </p>

                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                        {{ $ticket->title }}
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Créé le {{ $ticket->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>

            </div>

            {{-- Actions --}}
            <div class="flex flex-wrap items-center gap-2">

                @can('update', $ticket)
                             <a href="{{ route('tickets.edit', $ticket) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5
                text-sm font-semibold text-white shadow-sm
               hover:bg-indigo-700 hover:shadow-md
               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
               transition duration-200">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
             fill="none" viewBox="0 0 24 24" stroke="currentColor"
              stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.1 2.1 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
              </svg>
                 Modifier
                 </a>
                @endcan

                @can('delete', $ticket)
                    <form method="POST"
                          action="{{ route('tickets.destroy', $ticket) }}"
                          onsubmit="return confirm('Supprimer définitivement ce ticket ?')">

                        @csrf
                        @method('DELETE')

                     <button type="submit"
               class="inline-flex items-center gap-2 rounded-lg
                 bg-red-50 px-4 py-2.5 text-sm font-semibold
              text-red-600 ring-1 ring-inset ring-red-200
               hover:bg-red-100 hover:text-red-700
           focus:outline-none focus:ring-2 focus:ring-red-500
           transition duration-200">

             <svg xmlns="http://www.w3.org/2000/svg"
              class="h-4 w-4" fill="none"
             viewBox="0 0 24 24" stroke="currentColor"
               stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3m-10 0h14" />
            </svg>
 
                Supprimer
           </button>

                    </form>
                @endcan

            </div>

        </div>

        {{-- Message de succès --}}
        @if (session('success'))
            <div class="flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">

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

        {{-- Informations du ticket --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">

                <h2 class="text-lg font-semibold text-slate-900">
                    Informations du ticket
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Détails et suivi de cette demande.
                </p>

            </div>

            <dl class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">

                {{-- Catégorie --}}
                <div>
                    <dt class="text-sm font-medium text-slate-500">
                        Catégorie
                    </dt>

                    <dd class="mt-2 font-semibold text-slate-900">
                        {{ $ticket->category?->name ?? 'Sans catégorie' }}
                    </dd>
                </div>

                {{-- Statut --}}
                <div>
                    <dt class="text-sm font-medium text-slate-500">
                        Statut
                    </dt>

                    <dd class="mt-2">
                        <span @class([
                            'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold',
                            'bg-green-100 text-green-700' => $status === 'open',
                            'bg-blue-100 text-blue-700' => $status === 'in_progress',
                            'bg-slate-100 text-slate-600' => $status === 'resolved',
                            'bg-amber-100 text-amber-700' => !in_array($status, ['open', 'in_progress', 'resolved']),
                        ])>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </span>
                    </dd>
                </div>

                {{-- Priorité --}}
                <div>
                    <dt class="text-sm font-medium text-slate-500">
                        Priorité
                    </dt>

                    <dd class="mt-2">
                        <span @class([
                            'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold',
                            'bg-red-100 text-red-700' => $priority === 'high',
                            'bg-amber-100 text-amber-700' => $priority === 'medium',
                            'bg-slate-100 text-slate-600' => $priority === 'low',
                            'bg-gray-100 text-gray-700' => !in_array($priority, ['high', 'medium', 'low']),
                        ])>
                            {{ ucfirst($priority) }}
                        </span>
                    </dd>
                </div>

                {{-- Auteur --}}
                <div>
                    <dt class="text-sm font-medium text-slate-500">
                        Auteur
                    </dt>

                    <dd class="mt-2 font-semibold text-slate-900">
                        {{ $ticket->user?->name ?? 'Inconnu' }}
                    </dd>
                </div>

                {{-- Agent --}}
                <div>
                    <dt class="text-sm font-medium text-slate-500">
                        Agent assigné
                    </dt>

                    <dd class="mt-2 font-semibold text-slate-900">
                        {{ $ticket->agent?->name ?? 'Non assigné' }}
                    </dd>
                </div>

                {{-- Date --}}
                <div>
                    <dt class="text-sm font-medium text-slate-500">
                        Créé le
                    </dt>

                    <dd class="mt-2 font-semibold text-slate-900">
                        {{ $ticket->created_at->format('d/m/Y H:i') }}
                    </dd>
                </div>

            </dl>

        </div>

        {{-- Description --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">

                <h2 class="text-lg font-semibold text-slate-900">
                    Description du problème
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Détails fournis lors de la création du ticket.
                </p>

            </div>

            <div class="p-6">

                <div class="rounded-lg bg-slate-50 p-5 text-sm leading-7 text-slate-700 whitespace-pre-line">
                    {{ $ticket->description }}
                </div>

            </div>

        </div>

        {{-- Pièces jointes --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-lg font-semibold text-slate-900">
                    Pièces jointes
                    <span class="ml-2 rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-600">
                        {{ $ticket->attachments->count() }}
                    </span>
                </h2>
                <p class="mt-1 text-sm text-slate-500">Fichiers privés accessibles uniquement aux participants autorisés.</p>
            </div>

            @if ($ticket->attachments->isNotEmpty())
                <ul class="divide-y divide-slate-100 px-6">
                    @foreach ($ticket->attachments as $attachment)
                        <li class="flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $attachment->original_name }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Ajouté par {{ $attachment->user?->name ?? 'un utilisateur' }}
                                    · {{ number_format($attachment->size / 1024, 0, ',', ' ') }} Ko
                                    · {{ $attachment->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <a href="{{ route('tickets.attachments.download', [$ticket, $attachment]) }}"
                               class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                Télécharger
                                <span aria-hidden="true">↓</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="px-6 py-5 text-sm text-slate-500">Aucune pièce jointe pour le moment.</p>
            @endif

            <form method="POST" action="{{ route('tickets.attachments.store', $ticket) }}" enctype="multipart/form-data" class="border-t border-slate-100 bg-slate-50 p-6">
                @csrf
                <label for="attachments" class="block text-sm font-semibold text-slate-800">Ajouter des fichiers</label>
                <p class="mt-1 text-xs text-slate-500">Jusqu’à 5 fichiers de 10 Mo chacun : PDF, images, texte, Word ou Excel.</p>
                <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <input id="attachments" name="attachments[]" type="file" multiple
                           accept=".pdf,.png,.jpg,.jpeg,.webp,.txt,.doc,.docx,.xls,.xlsx"
                           class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-white file:px-4 file:py-2 file:font-semibold file:text-indigo-700 file:ring-1 file:ring-slate-200">
                    <button type="submit" class="shrink-0 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Envoyer les fichiers
                    </button>
                </div>
                @error('attachments')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('attachments.*')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </form>
        </div>

        {{-- Commentaires --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">

                <h2 class="text-lg font-semibold text-slate-900">
                    Commentaires

                    <span class="ml-2 rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-600">
                        {{ $ticket->comments->count() }}
                    </span>
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Échangez et suivez les réponses concernant ce ticket.
                </p>

            </div>

            <div class="space-y-4 p-6">

                @forelse ($ticket->comments as $comment)

                    <div class="rounded-lg border border-slate-100 bg-slate-50 p-4">

                        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">

                            <p class="text-sm font-semibold text-slate-900">
                                {{ $comment->user?->name ?? 'Utilisateur inconnu' }}
                            </p>

                            <span class="text-xs text-slate-400">
                                {{ $comment->created_at->format('d/m/Y à H:i') }}
                            </span>

                        </div>

                        <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">
                            {{ $comment->body }}
                        </p>

                    </div>

                @empty

                    <div class="rounded-lg bg-slate-50 px-4 py-8 text-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="mx-auto h-8 w-8 text-slate-400"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.5"
                                  d="M8 10h8m-8 4h5m-9 5l1.5-4.5A8 8 0 1119 17H7z"/>
                        </svg>

                        <p class="mt-3 text-sm font-medium text-slate-700">
                            Aucun commentaire pour le moment.
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            Soyez le premier à participer à cette discussion.
                        </p>

                    </div>

                @endforelse

            </div>

            {{-- Formulaire de commentaire --}}
            <div class="border-t border-slate-100 bg-white p-6">

                <h3 class="mb-4 text-sm font-semibold text-slate-900">
                    Ajouter un commentaire
                </h3>

                <form method="POST"
                      action="{{ route('tickets.comments.store', $ticket) }}"
                      class="space-y-4">

                    @csrf

                    <div>

                        <textarea
                            name="body"
                            rows="4"
                            placeholder="Écrivez votre commentaire..."
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                        >{{ old('body') }}</textarea>

                        @error('body')
                            <p class="mt-2 text-sm font-medium text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <div class="flex justify-end">

                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>

                            Ajouter le commentaire

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-layouts::app>
