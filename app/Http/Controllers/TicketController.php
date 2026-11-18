<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivityNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Ticket::with([
            'user',
            'category',
            'agent',
            'comments.user',
        ]);

        if ($user->isClient()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isAgent()) {
            $query->where(function ($tickets) use ($user) {
                $tickets->whereNull('assigned_to')
                    ->orWhere('assigned_to', $user->id);
            });
        }

       // Recherche par titre et description

      if ($request->filled('search')) {

    $search = trim($request->search);



      $query->where(function ($q) use ($search) {

        $q->where('title', 'like', '%' . $search . '%')

          ->orWhere('description', 'like', '%' . $search . '%');

      });

     }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par priorité
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filtre par catégorie
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $tickets = $query->latest('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('tickets.index', compact('tickets', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('tickets.create', compact('categories'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTicketRequest $request)
    {
        $creator = $request->user();
        $ticket = $creator->tickets()->create($request->validated());

        User::query()
            ->whereIn('role', ['admin', 'agent'])
            ->whereKeyNot($creator->id)
            ->get()
            ->push($creator)
            ->unique('id')
            ->each(fn (User $recipient) => $recipient->notify(
                new TicketActivityNotification(
                    ticket: $ticket,
                    event: 'ticket_created',
                    message: $recipient->is($creator)
                        ? 'Votre ticket a été créé avec succès.'
                        : 'Une nouvelle demande attend votre prise en charge.',
                    actor: $creator->name,
                )
            ));

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket créé avec succès.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {

        Gate::authorize('view', $ticket);
        $ticket->load(['user', 'category', 'agent', 'comments.user', 'attachments.user']);

        return view('tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Ticket $ticket)
    {
        Gate::authorize('update', $ticket);
        $categories = Category::orderBy('name')->get();
        $agents = $request->user()->isAdmin()
            ? User::where('role', 'agent')->orderBy('name')->get()
            : collect([$request->user()]);

        return view('tickets.edit', compact('ticket', 'categories', 'agents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        Gate::authorize('update', $ticket);
        $previousAssignee = $ticket->assigned_to;
        $previousStatus = $ticket->status;
        $ticket->update($request->validated());

        if ($ticket->assigned_to && $ticket->assigned_to !== $previousAssignee) {
            $ticket->agent?->notify(new TicketActivityNotification(
                ticket: $ticket,
                event: 'ticket_assigned',
                message: "Le ticket vous a été attribué par {$request->user()->name}.",
                actor: $request->user()->name,
            ));
        }

        if ($ticket->status !== $previousStatus && $ticket->user_id !== $request->user()->id) {
            $ticket->user?->notify(new TicketActivityNotification(
                ticket: $ticket,
                event: 'ticket_status_changed',
                message: "Le statut de votre ticket est maintenant « ".str_replace('_', ' ', $ticket->status).' ».',
                actor: $request->user()->name,
            ));
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        Gate::authorize('delete', $ticket);

        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket supprimé avec succès.');
    }
}
