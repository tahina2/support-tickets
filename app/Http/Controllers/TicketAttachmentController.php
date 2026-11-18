<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class TicketAttachmentController extends Controller
{
    public function store(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('view', $ticket);

        $validated = $request->validate([
            'attachments' => ['required', 'array', 'max:5'],
            'attachments.*' => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,png,jpg,jpeg,webp,txt,doc,docx,xls,xlsx',
            ],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($validated, $request, $ticket, &$storedPaths): void {
                foreach ($validated['attachments'] as $file) {
                    $path = $file->store("tickets/{$ticket->id}", 'local');

                    if ($path === false) {
                        throw new RuntimeException('The ticket attachment could not be stored.');
                    }

                    $storedPaths[] = $path;

                    $ticket->attachments()->create([
                        'user_id' => $request->user()->id,
                        'disk' => 'local',
                        'path' => $path,
                        'original_name' => Str::limit($file->getClientOriginalName(), 255, ''),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                    ]);
                }
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                if (! Storage::disk('local')->delete($path)) {
                    Log::error('Failed to clean up a ticket attachment after a database error.', [
                        'path' => $path,
                        'exception' => $exception,
                    ]);
                }
            }

            throw $exception;
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Pièce(s) jointe(s) ajoutée(s) au ticket.');
    }

    public function download(Request $request, Ticket $ticket, TicketAttachment $attachment): StreamedResponse
    {
        abort_unless($attachment->ticket_id === $ticket->id, 404);
        Gate::authorize('view', $ticket);

        abort_unless(Storage::disk($attachment->disk)->exists($attachment->path), 404);

        return Storage::disk($attachment->disk)->download(
            $attachment->path,
            $attachment->original_name,
            ['X-Content-Type-Options' => 'nosniff'],
        );
    }
}
