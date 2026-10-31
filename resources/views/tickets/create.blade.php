<x-layouts::app title="Nouveau ticket">
    <h1 class="text-2xl font-semibold mb-4">Nouveau ticket</h1>
      @if ($errors->any())
    <div class="text-red-600 mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form method="POST" action="{{ route('tickets.store') }}" class="space-y-4 max-w-xl">

        @csrf

        <div>
            <label for="title">Titre</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" class="w-full border p-2">
            @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="category_id">Catégorie</label>
            <select id="category_id" name="category_id" class="w-full border p-2">
                <option value="">Choisir...</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="priority">Priorité</label>
            <select id="priority" name="priority" class="w-full border p-2">
                <option value="low" @selected(old('priority') == 'low')>Basse</option>
                <option value="medium" @selected(old('priority', 'medium') == 'medium')>Moyenne</option>
                <option value="high" @selected(old('priority') == 'high')>Haute</option>
            </select>
            @error('priority') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" class="w-full border p-2">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="border px-4 py-2">Créer le ticket</button>
    </form>
</x-layouts::app>
