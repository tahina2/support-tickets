<x-layouts::app :title="'Modifier le ticket #' . $ticket->id">

    <div class="max-w-3xl mx-auto space-y-6">

        {{-- En-tête --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="flex items-center gap-2 text-2xl font-bold text-gray-900">
                    <i data-lucide="pencil-line" class="h-6 w-6 text-indigo-600" aria-hidden="true"></i>
                    Modifier le ticket
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Modifiez les informations du ticket #{{ $ticket->id }}
                </p>
            </div>

            <a href="{{ route('tickets.show', $ticket) }}"
               class="text-sm text-gray-600 hover:text-gray-900">
                <i data-lucide="arrow-left" class="mr-1 inline h-4 w-4" aria-hidden="true"></i>Retour
            </a>
        </div>

        {{-- Formulaire --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

            <form method="POST"
                  action="{{ route('tickets.update', $ticket) }}"
                  class="space-y-5">

                @csrf
                @method('PUT')

                {{-- Titre --}}
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                        <i data-lucide="heading" class="mr-1 inline h-4 w-4 text-slate-400" aria-hidden="true"></i>Titre du ticket
                    </label>

                    <input id="title"
                           name="title"
                           type="text"
                           value="{{ old('title', $ticket->title) }}"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                    @error('title')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Catégorie et priorité --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                            <i data-lucide="folder" class="mr-1 inline h-4 w-4 text-slate-400" aria-hidden="true"></i>Catégorie
                        </label>

                        <select id="category_id"
                                name="category_id"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', $ticket->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">
                            <i data-lucide="flag" class="mr-1 inline h-4 w-4 text-slate-400" aria-hidden="true"></i>Priorité
                        </label>

                        <select id="priority"
                                name="priority"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                            @foreach (['low' => 'Basse', 'medium' => 'Moyenne', 'high' => 'Haute'] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('priority', $ticket->priority) == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('priority')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                @if (auth()->user()->isStaff())
                {{-- Statut et agent --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                            <i data-lucide="activity" class="mr-1 inline h-4 w-4 text-slate-400" aria-hidden="true"></i>Statut
                        </label>

                        <select id="status"
                                name="status"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                            @foreach (['open' => 'Ouvert', 'in_progress' => 'En cours', 'resolved' => 'Résolu'] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('status', $ticket->status) == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('status')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-1">
                            <i data-lucide="user-round" class="mr-1 inline h-4 w-4 text-slate-400" aria-hidden="true"></i>Agent assigné
                        </label>

                        <select id="assigned_to"
                                name="assigned_to"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">Non assigné</option>

                            @foreach ($agents as $agent)
                                <option value="{{ $agent->id }}"
                                    @selected(old('assigned_to', $ticket->assigned_to) == $agent->id)>
                                    {{ $agent->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('assigned_to')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
                @endif

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        <i data-lucide="align-left" class="mr-1 inline h-4 w-4 text-slate-400" aria-hidden="true"></i>Description
                    </label>

                    <textarea id="description"
                              name="description"
                              rows="5"
                              class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $ticket->description) }}</textarea>

                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Boutons --}}
                <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5">

                    <a href="{{ route('tickets.show', $ticket) }}"
                       class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        <i data-lucide="x" class="mr-1 inline h-4 w-4" aria-hidden="true"></i>Annuler
                    </a>

                    <button type="submit"
                            class="px-5 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm transition">
                        <i data-lucide="save" class="mr-1 inline h-4 w-4" aria-hidden="true"></i>Enregistrer les modifications
                    </button>

                </div>

            </form>
        </div>
    </div>
<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script>
    if (window.lucide) lucide.createIcons();
</script>
</x-layouts::app>
