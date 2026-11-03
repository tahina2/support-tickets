<x-layouts::app title="Nouveau ticket">

    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">Nouveau ticket</h1>
            <p class="mt-1 text-sm text-gray-500">
                Remplissez les informations pour créer une nouvelle demande de support.
            </p>
        </div>

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Veuillez corriger les erreurs suivantes :</p>
                <ul class="mt-2 list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <form method="POST" action="{{ route('tickets.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="title" class="mb-2 block text-sm font-semibold text-gray-700">
                        Titre du ticket
                    </label>
                    <input id="title" name="title" type="text"
                        value="{{ old('title') }}"
                        placeholder="Ex : Problème de connexion"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="mb-2 block text-sm font-semibold text-gray-700">
                        Catégorie
                    </label>
                    <select id="category_id" name="category_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="">Choisir une catégorie</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="priority" class="mb-2 block text-sm font-semibold text-gray-700">
                        Niveau de priorité
                    </label>
                    <select id="priority" name="priority"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        <option value="low" @selected(old('priority') == 'low')>Basse</option>
                        <option value="medium" @selected(old('priority', 'medium') == 'medium')>Moyenne</option>
                        <option value="high" @selected(old('priority') == 'high')>Haute</option>
                    </select>
                    @error('priority')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">
                        Description du problème
                    </label>
                    <textarea id="description" name="description" rows="5"
                        placeholder="Décrivez votre problème en détail..."
                        class="w-full resize-y rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">
                    <a href="{{ route('tickets.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Annuler
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
                        Créer le ticket
                    </button>
                </div>

            </form>
        </div>
    </div>

</x-layouts::app>