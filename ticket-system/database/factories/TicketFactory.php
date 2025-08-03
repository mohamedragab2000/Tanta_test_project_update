<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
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
              'title_ticket' => fake()->sentence(),
                'description__ticket' => fake()->paragraph(),
                'status' => fake()->randomElement(['open', 'in_progress', 'closed']),
                'ticket_from' => $this->faker->randomElement(['Application IOS', 'Application android', 'Desktop window', 'Desktop linux']),
                'priority' => fake()->randomElement(['low', 'medium', 'high']),
                'project_id' => Project::inRandomOrder()->first()->id,
                'user_creator' => User::inRandomOrder()->first()->id,
                'attachment' => null,
        ];
    }
}
