<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        User::factory(3)->create(['role' => 'agent']);
        User::factory(10)->create(['role' => 'client']);

        foreach (['Technique', 'Facturation', 'Compte', 'Profil utilisateur', 'Autre'] as $name) {
            $category = Category::firstOrCreate(['name' => $name]);

            Ticket::factory(50)->create(['category_id' => $category->id]);
        }
    }
}
