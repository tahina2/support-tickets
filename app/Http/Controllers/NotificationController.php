<?php



namespace App\Http\Controllers;



use App\Models\Ticket;

use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

use Illuminate\View\View;



class NotificationController extends Controller

{

    /**

     * Afficher toutes les notifications.

     */

    public function index(Request $request): View

    {

        $notifications = $request->user()

            ->notifications()

            ->latest()

            ->paginate(15);



        $unreadCount = $request->user()

            ->unreadNotifications()

            ->count();



        return view('notifications.index', compact(

            'notifications',

            'unreadCount'

        ));

    }



    /**

     * Ouvrir une notification et accéder au ticket.

     */

    public function open(

        Request $request,

        string $notification

    ): RedirectResponse {



        $record = $request->user()

            ->notifications()

            ->findOrFail($notification);



        // Marquer comme lue.

        $record->markAsRead();



        // Récupérer l'identifiant du ticket.

        $ticketId = data_get($record->data, 'ticket_id');



        abort_unless(

            is_int($ticketId) ||

            (is_string($ticketId) && ctype_digit($ticketId)),

            404

        );



        // Vérifier que le ticket existe.

        $ticket = Ticket::query()->findOrFail($ticketId);



        return redirect()->route('tickets.show', $ticket);

    }



    /**

     * Marquer toutes les notifications comme lues.

     */

    public function markAllRead(Request $request): RedirectResponse

    {

        $request->user()

            ->unreadNotifications()

            ->update([

                'read_at' => now(),

            ]);



        return back()->with(

            'success',

            'Toutes les notifications ont été marquées comme lues.'

        );

    }



    /**

     * Supprimer une notification.

     */

    public function destroy(

        Request $request,

        string $notification

    ): RedirectResponse {



        $record = $request->user()

            ->notifications()

            ->findOrFail($notification);



        $record->delete();



        return back()->with(

            'success',

            'Notification supprimée avec succès.'

        );

    }

}