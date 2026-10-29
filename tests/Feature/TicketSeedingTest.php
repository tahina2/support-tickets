<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketSeedingTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_tickets_with_valid_titles_and_categories(): void
    {
        $this->seed();

        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('tickets', 200);
        $this->assertSame(200, Ticket::whereNotNull('title')->whereNotNull('category_id')->count());
        $this->assertSame(4, Category::count());
    }
}
