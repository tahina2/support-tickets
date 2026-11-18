<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Notifications\TicketActivityNotification;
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

        collect([$ticket->user, $ticket->agent])
            ->filter()
            ->unique('id')
            ->reject(fn ($participant) => $participant->id === $request->user()->id)
            ->each(fn ($participant) => $participant->notify(new TicketActivityNotification(
                ticket: $ticket,
                event: 'ticket_comment',
                message: "{$request->user()->name} a ajouté un commentaire à votre ticket.",
                actor: $request->user()->name,
            )));

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Commentaire ajouté.');
    }
}
