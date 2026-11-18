<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\User;
use App\Notifications\TicketActivityNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketWorkflowFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function makeTicket(User $owner, array $attributes = []): Ticket
    {
        $category = Category::firstOrCreate(['name' => 'Technique']);

        return Ticket::factory()->create(array_merge([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'status' => 'open',
            'assigned_to' => null,
        ], $attributes));
    }

    public function test_new_ticket_notifies_agents_and_administrators(): void
    {
        Notification::fake();

        $client = User::factory()->create(['role' => 'client']);
        $agent = User::factory()->create(['role' => 'agent']);
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Technique']);

        $this->actingAs($client)
            ->post(route('tickets.store'), [
                'title' => 'Accès impossible',
                'description' => 'Je ne peux pas me connecter.',
                'category_id' => $category->id,
                'priority' => 'high',
            ])
            ->assertRedirect(route('tickets.index'));

        Notification::assertSentTo($agent, TicketActivityNotification::class, fn ($notification) => $notification->toDatabase($agent)['event'] === 'ticket_created');
        Notification::assertSentTo($admin, TicketActivityNotification::class);
        Notification::assertSentTo($client, TicketActivityNotification::class);
    }

    public function test_ticket_creator_receives_a_persisted_notification_and_unread_count(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Category::create(['name' => 'Technique']);

        $this->actingAs($admin)
            ->post(route('tickets.store'), [
                'title' => 'Problème de connexion',
                'description' => 'La connexion échoue.',
                'category_id' => Category::query()->value('id'),
                'priority' => 'high',
            ])
            ->assertRedirect(route('tickets.index'));

        $notification = $admin->notifications()->firstOrFail();
        $this->assertSame('ticket_created', $notification->data['event']);
        $this->assertNull($notification->read_at);
        $this->assertSame(1, $admin->unreadNotifications()->count());

        $this->actingAs($admin)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Problème de connexion')
            ->assertSee('a créé le ticket');
    }

    public function test_comment_notifies_other_ticket_participants(): void
    {
        Notification::fake();

        $owner = User::factory()->create(['role' => 'client']);
        $agent = User::factory()->create(['role' => 'agent']);
        $ticket = $this->makeTicket($owner, ['assigned_to' => $agent->id]);

        $this->actingAs($owner)
            ->post(route('tickets.comments.store', $ticket), ['body' => 'Voici une précision.'])
            ->assertRedirect(route('tickets.show', $ticket));

        Notification::assertSentTo($agent, TicketActivityNotification::class, fn ($notification) => $notification->toDatabase($agent)['event'] === 'ticket_comment');
        Notification::assertNotSentTo($owner, TicketActivityNotification::class);
    }

    public function test_assignment_and_status_updates_notify_the_agent_and_ticket_owner(): void
    {
        Notification::fake();

        $owner = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = User::factory()->create(['role' => 'agent']);
        $ticket = $this->makeTicket($owner);

        $this->actingAs($admin)
            ->put(route('tickets.update', $ticket), [
                'title' => $ticket->title,
                'description' => $ticket->description,
                'category_id' => $ticket->category_id,
                'priority' => $ticket->priority,
                'status' => 'in_progress',
                'assigned_to' => $agent->id,
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $ticket->refresh();
        $this->assertSame($agent->id, $ticket->assigned_to);
        $this->assertSame('in_progress', $ticket->status);

        Notification::assertSentTo($agent, TicketActivityNotification::class, fn ($notification) => $notification->toDatabase($agent)['event'] === 'ticket_assigned');
        Notification::assertSentTo($owner, TicketActivityNotification::class, fn ($notification) => $notification->toDatabase($owner)['event'] === 'ticket_status_changed');
    }

    public function test_agents_can_claim_unassigned_tickets_but_not_other_agents_tickets(): void
    {
        $owner = User::factory()->create(['role' => 'client']);
        $agent = User::factory()->create(['role' => 'agent']);
        $otherAgent = User::factory()->create(['role' => 'agent']);
        $unassignedTicket = $this->makeTicket($owner);
        $otherTicket = $this->makeTicket($owner, ['assigned_to' => $otherAgent->id]);

        $this->actingAs($agent)
            ->get(route('tickets.show', $unassignedTicket))
            ->assertOk();

        $this->actingAs($agent)
            ->get(route('tickets.edit', $unassignedTicket))
            ->assertOk()
            ->assertSee('Agent assigné');

        $this->actingAs($agent)
            ->put(route('tickets.update', $unassignedTicket), [
                'title' => $unassignedTicket->title,
                'description' => $unassignedTicket->description,
                'category_id' => $unassignedTicket->category_id,
                'priority' => $unassignedTicket->priority,
                'status' => 'in_progress',
                'assigned_to' => $agent->id,
            ])
            ->assertRedirect(route('tickets.show', $unassignedTicket));

        $this->assertSame($agent->id, $unassignedTicket->fresh()->assigned_to);

        $this->actingAs($agent)
            ->get(route('tickets.show', $otherTicket))
            ->assertForbidden();
    }

    public function test_clients_cannot_change_ticket_status_or_assignment(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $agent = User::factory()->create(['role' => 'agent']);
        $ticket = $this->makeTicket($client);

        $this->actingAs($client)
            ->get(route('tickets.edit', $ticket))
            ->assertOk()
            ->assertDontSee('Agent assigné')
            ->assertDontSee('name="status"', false);

        $this->actingAs($client)
            ->put(route('tickets.update', $ticket), [
                'title' => $ticket->title,
                'description' => $ticket->description,
                'category_id' => $ticket->category_id,
                'priority' => $ticket->priority,
                'status' => 'resolved',
                'assigned_to' => $agent->id,
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertSame('open', $ticket->fresh()->status);
        $this->assertNull($ticket->fresh()->assigned_to);
    }

    public function test_ticket_attachments_are_stored_privately_and_only_visible_to_ticket_participants(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create(['role' => 'client']);
        $intruder = User::factory()->create(['role' => 'client']);
        $ticket = $this->makeTicket($owner);

        $this->actingAs($owner)
            ->post(route('tickets.attachments.store', $ticket), [
                'attachments' => [UploadedFile::fake()->create('preuve.txt', 12, 'text/plain')],
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $attachment = TicketAttachment::query()->firstOrFail();
        $this->assertSame($ticket->id, $attachment->ticket_id);
        $this->assertSame('preuve.txt', $attachment->original_name);
        Storage::disk('local')->assertExists($attachment->path);

        $this->actingAs($owner)
            ->get(route('tickets.attachments.download', [$ticket, $attachment]))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename=preuve.txt');

        $this->actingAs($intruder)
            ->get(route('tickets.attachments.download', [$ticket, $attachment]))
            ->assertForbidden();
    }

    public function test_invalid_ticket_attachments_are_rejected(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create(['role' => 'client']);
        $ticket = $this->makeTicket($owner);

        $this->actingAs($owner)
            ->post(route('tickets.attachments.store', $ticket), [
                'attachments' => [UploadedFile::fake()->create('script.php', 5, 'application/x-php')],
            ])
            ->assertSessionHasErrors('attachments.0');

        $this->assertDatabaseCount('ticket_attachments', 0);
    }

    public function test_user_can_open_only_their_own_ticket_notifications(): void
    {
        $owner = User::factory()->create(['role' => 'client']);
        $otherUser = User::factory()->create(['role' => 'client']);
        $ticket = $this->makeTicket($owner);

        $owner->notify(new TicketActivityNotification(
            ticket: $ticket,
            event: 'ticket_created',
            message: 'Une nouvelle demande attend votre prise en charge.',
            actor: $owner->name,
        ));
        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($owner)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee($ticket->title);

        $this->actingAs($owner)
            ->get(route('notifications.open', $notification->id))
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($otherUser)
            ->get(route('notifications.open', $notification->id))
            ->assertNotFound();
    }
}
