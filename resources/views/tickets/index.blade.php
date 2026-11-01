<x-layouts::app title="Tickets">
    <h1 class="text-2x1 font-semibold mb-4">Tickets</h1>
    @if (session('success'))
    <p class="text-green-600 mb-4">{{ session('success') }}</p>
@endif

<a href="{{ route('tickets.create') }}" class="border px-3 py-1 inline-block mb-4">Nouveau ticket</a>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b">
                    <th class="p-2">#</th>
                    <th class="p-2">Titre</th>
                    <th class="p-2">Categorie</th>
                    <th class="p-2">Statut</th>
                    <th class="p-2">Priorité</th>
                    <th class="p-2">Auteur</th>
                    <th class="p-2">Agent</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                <tr class="border-b">
                     <td class="p-2" >{{$ticket->id }}</td>
                     <td class="p-2" ><a href="{{ route('tickets.show', $ticket) }}" class="text-indigo-600 hover:text-indigo-800 hover:underline font-medium">{{ $ticket->title }}</a></td>
                     <td class="p-2">{{$ticket->category->name }}</td>
                     <td class="p-2">{{$ticket->status }}</td>
                     <td class="p-2">{{$ticket->priority }}</td>
                     <td class="p-2">{{$ticket->user->name }}</td>
                     <td class="p-2">{{$ticket->agent?->name ?? 'Non assigné' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-2">Aucun ticket.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
</div>
<div class="mt-4">{{ $tickets->links() }}</div>
</x-layouts::app>
