<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketSeedingTest extends TestCase
{
    use RefreshDatabase;

    private function makeTicketFor(User $owner): Ticket
    {
        $category = Category::create(['name' => 'Technique']);

        return Ticket::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'assigned_to' => null,
        ]);
    }

    public function test_client_can_view_own_ticket(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $ticket = $this->makeTicketFor($client);

        $this->actingAs($client)
            ->get(route('tickets.show', $ticket))
            ->assertOk();
    }

    public function test_client_cannot_view_another_clients_ticket(): void
    {
        $owner = User::factory()->create(['role' => 'client']);
        $intruder = User::factory()->create(['role' => 'client']);
        $ticket = $this->makeTicketFor($owner);

        $this->actingAs($intruder)
            ->get(route('tickets.show', $ticket))
            ->assertForbidden();
    }

    public function test_only_admin_can_delete_a_ticket(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $agent = User::factory()->create(['role' => 'agent']);
        $admin = User::factory()->create(['role' => 'admin']);
        $ticket = $this->makeTicketFor($client);

        $this->actingAs($agent)
            ->delete(route('tickets.destroy', $ticket))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('tickets.destroy', $ticket))
            ->assertRedirect(route('tickets.index'));

        $this->assertModelMissing($ticket);
    }

    public function test_ticket_creation_requires_a_title(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $category = Category::create(['name' => 'Technique']);

        $this->actingAs($client)
            ->post(route('tickets.store'), [
                'title' => '',
                'description' => 'Un problème',
                'category_id' => $category->id,
                'priority' => 'low',
            ])
            ->assertSessionHasErrors('title');
    }

    public function test_user_profile_category_is_available_when_creating_a_ticket(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $category = Category::where('name', 'Profil utilisateur')->firstOrFail();

        $this->actingAs($client)
            ->get(route('tickets.create'))
            ->assertOk()
            ->assertSee('Profil utilisateur');

        $this->post(route('tickets.store'), [
            'title' => 'Mise à jour du profil utilisateur',
            'description' => 'Je ne peux pas mettre à jour mon profil.',
            'category_id' => $category->id,
            'priority' => 'medium',
        ])->assertRedirect(route('tickets.index'));

        $this->assertDatabaseHas('tickets', [
            'title' => 'Mise à jour du profil utilisateur',
            'category_id' => $category->id,
        ]);
    }

    public function test_ticket_list_can_be_filtered_by_category(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $profileCategory = Category::where('name', 'Profil utilisateur')->firstOrFail();
        $technicalCategory = Category::create(['name' => 'Technique']);

        Ticket::factory()->create([
            'user_id' => $client->id,
            'category_id' => $profileCategory->id,
            'title' => 'Demande de profil',
        ]);
        Ticket::factory()->create([
            'user_id' => $client->id,
            'category_id' => $technicalCategory->id,
            'title' => 'Demande technique',
        ]);

        $this->actingAs($client)
            ->get(route('tickets.index', ['category_id' => $profileCategory->id]))
            ->assertOk()
            ->assertSee('Demande de profil')
            ->assertDontSee('Demande technique');
    }
}
