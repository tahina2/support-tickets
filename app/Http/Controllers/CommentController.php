<?php

namespace App\Http\Controllers;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
        public function store(Request $request, Ticket $ticket)
    {
        Gate::authorize('view', $ticket);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $ticket->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Commentaire ajouté.');
    }
}
