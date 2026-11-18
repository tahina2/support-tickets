<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Ticket $ticket,
        private readonly string $event,
        private readonly string $message,
        private readonly string $actor,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, int|string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'event' => $this->event,
            'ticket_id' => $this->ticket->id,
            'ticket_title' => $this->ticket->title,
            'message' => $this->message,
            'actor' => $this->actor,
        ];
    }
}
