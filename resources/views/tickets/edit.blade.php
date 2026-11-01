<x-layouts::app :title="'Modifier le ticket #' . $ticket->id">
    <h1 class="text-2xl font-semibold mb-4">Modifier le ticket #{{ $ticket->id }}</h1>

    <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="space-y-4 max-w-xl">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Titre</label>
            <input id="title" name="title" type="text" value="{{ old('title', $ticket->title) }}" class="w-full border p-2">
            @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="category_id">Catégorie</label>
            <select id="category_id" name="category_id" class="w-full border p-2">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $ticket->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="priority">Priorité</label>
            <select id="priority" name="priority" class="w-full border p-2">
                @foreach (['low' => 'Basse', 'medium' => 'Moyenne', 'high' => 'Haute'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('priority', $ticket->priority) == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('priority') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status">Statut</label>
            <select id="status" name="status" class="w-full border p-2">
                @foreach (['open' => 'Ouvert', 'in_progress' => 'En cours', 'resolved' => 'Résolu'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $ticket->status) == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="assigned_to">Agent</label>
            <select id="assigned_to" name="assigned_to" class="w-full border p-2">
                <option value="">Non assigné</option>
                @foreach ($agents as $agent)
                    <option value="{{ $agent->id }}" @selected(old('assigned_to', $ticket->assigned_to) == $agent->id)>
                        {{ $agent->name }}
                    </option>
                @endforeach
            </select>
            @error('assigned_to') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" class="w-full border p-2">{{ old('description', $ticket->description) }}</textarea>
            @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="border px-4 py-2">Enregistrer</button>
    </form>
</x-layouts::app>