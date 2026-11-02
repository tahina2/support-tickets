<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    /**
     * Determine whether the user can view any models.
     */
   public function viewAny(User $user): bool
   {
    return true;
   }

   public function view(User $user, Ticket $ticket): bool
   {
    return $user->isAdmin() || $user->isAgent() || $ticket->user_id === $user->id;
   }

  public function create(User $user): bool
   {
    return true;
   }

   public function update(User $user, Ticket $ticket): bool
   {
    return $user->isAdmin() || $user->isAgent() || $ticket->user_id === $user->id;
   }

   public function delete(User $user, Ticket $ticket): bool
   {
    return $user->isAdmin();
   }
   
}
