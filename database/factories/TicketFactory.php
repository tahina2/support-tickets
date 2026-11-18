<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(3),
            'status' => fake()->randomElement(['open', 'in_progress', 'resolved']),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'user_id' => fn () => User::where('role', 'client')->inRandomOrder()->value('id'),
            'category_id' => fn () => Category::inRandomOrder()->value('id'),
            'assigned_to' => fn () => fake()->boolean(60)
            ? User::where('role', 'agent')->inRandomOrder()->value('id')
            : null,

        ];
    }
}
