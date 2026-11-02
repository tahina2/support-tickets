<x-layouts::app :title="'Ticket #' . $ticket->id">

    <div class="max-w-5xl mx-auto space-y-6">

        {{-- En-tête --}}
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('tickets.index') }}"
                   class="text-sm text-gray-500 hover:text-indigo-600">
                    ← Retour à la liste
                </a>

                <p class="text-sm text-gray-400 mt-4">
                    Ticket #{{ $ticket->id }}
                </p>

                <h1 class="text-2xl font-bold text-gray-900 mt-1">
                    {{ $ticket->title }}
                </h1>
                @if (session('success'))
               <p class="text-green-600 mb-4">{{ session('success') }}</p>
              @endif
              @can('update', $ticket)
              <a href="{{ route('tickets.edit', $ticket) }}" class="border px-3 py-1 inline-block mb-4">Modifier</a>
              @endcan

            </div>
        </div>

        {{-- Informations du ticket --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

            <h2 class="text-lg font-semibold mb-6">
                Informations du ticket
            </h2>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <dt class="text-sm text-gray-500">Catégorie</dt>
                    <dd class="font-medium mt-1">
                        {{ $ticket->category->name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Statut</dt>
                    <dd class="mt-1">
                        <span class="inline-block px-3 py-1 rounded-full
                            text-xs font-semibold bg-green-100 text-green-700">
                            {{ ucfirst($ticket->status) }}
                        </span>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Priorité</dt>
                    <dd class="mt-1">
                        <span class="inline-block px-3 py-1 rounded-full
                            text-xs font-semibold bg-red-100 text-red-700">
                            {{ ucfirst($ticket->priority) }}
                        </span>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Auteur</dt>
                    <dd class="font-medium mt-1">
                        {{ $ticket->user->name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Agent assigné</dt>
                    <dd class="font-medium mt-1">
                        {{ $ticket->agent?->name ?? 'Non assigné' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Créé le</dt>
                    <dd class="font-medium mt-1">
                        {{ $ticket->created_at->format('d/m/Y H:i') }}
                    </dd>
                </div>

            </dl>
        </div>

        {{-- Description --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

            <h2 class="text-lg font-semibold mb-4">
                Description du problème
            </h2>

            <div class="bg-gray-50 border border-gray-100 rounded-lg p-5
                        text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $ticket->description }}
            </div>

        </div>

    </div>
      @can('delete', $ticket)
     <form method="POST" action="{{ route('tickets.destroy', $ticket) }}"
      onsubmit="return confirm('Supprimer définitivement ce ticket ?')"
      class="mt-6">
    @csrf
    @method('DELETE')
    <button type="submit" class="border border-red-600 text-red-600 px-3 py-1">
        Supprimer
    </button>
</form>
      @endcan

      <h2 class="text-lg font-semibold mt-8 mb-2">Commentaires ({{ $ticket->comments->count() }})</h2>

<div class="space-y-3">
    @forelse ($ticket->comments as $comment)
        <div class="border p-3 rounded">
            <p class="text-sm text-gray-500">
                {{ $comment->user->name }} · {{ $comment->created_at->format('d/m/Y H:i') }}
            </p>
            <p>{{ $comment->body }}</p>
        </div>
    @empty
        <p>Aucun commentaire pour le moment.</p>
    @endforelse
</div>

<form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" class="mt-4">
    @csrf
    <textarea name="body" rows="3" class="w-full border p-2" placeholder="Votre commentaire...">{{ old('body') }}</textarea>
    @error('body') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    <button type="submit" class="border px-4 py-2 mt-2">Ajouter</button>
</form>
</x-layouts::app>
