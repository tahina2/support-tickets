<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Category;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\User;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::with(['user','category', 'agent'])
              ->latest('id')
              ->paginate(10);
         return view('tickets.index',compact('tickets'));     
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
       $ticket->load(['user', 'category', 'agent']);
       return view('tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        $categories = Category::orderBy('name')->get();
        $agents = User::where('role', 'agent')->orderBy('name')->get();

       return view('tickets.edit', compact('ticket', 'categories', 'agents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        $ticket->update($request->validated());

       return redirect()->route('tickets.show', $ticket)
        ->with('success', 'Ticket mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
          $ticket->delete();

       return redirect()->route('tickets.index')
        ->with('success', 'Ticket supprimé avec succès.');
    }
}
