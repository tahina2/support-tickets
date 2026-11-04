<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Category;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\User;


class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Ticket::with(['user','category', 'agent', 'comments.user']);

         //Recherche par titre
        if ($request->filled('search')){
            $query->where('title', 'like','%' .$request->search .'%');
        }
        //Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        //Filtre par priorité
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        $tickets = $query->latest('id')
        ->paginate(10)
        ->withQueryString();

        $categories =
    Category::orderBY('name')->get();

    return view('tickets.index',
    compact('tickets', 'categories'));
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
        $request->user()->tickets()->create($request->validated());
        return redirect()->route('tickets.index')
        ->with('success', 'Ticket crée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        
       Gate::authorize('view', $ticket);
       $ticket->load(['user', 'category', 'agent', 'comments.user']);
       return view('tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        Gate::authorize('update', $ticket);
        $categories = Category::orderBy('name')->get();
        $agents = User::where('role', 'agent')->orderBy('name')->get();

       return view('tickets.edit', compact('ticket', 'categories', 'agents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
         Gate::authorize('update', $ticket);
         $ticket->update($request->validated());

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
