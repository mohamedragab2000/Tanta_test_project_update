<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Replay>
 */
class ReplayFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ticket = Ticket::inRandomOrder()->first() ?? Ticket::factory()->create();

        return [
            'title_replay' => $this->faker->sentence(),
            'message_replay' => $this->faker->paragraph(),
            'ticket_id' => $ticket->id,
            'project_id' => $ticket->project_id, // Get project_id from the ticket
            'user_creator' => User::inRandomOrder()->first()->id ?? User::factory()->create()->id,
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * Configure the model factory.
     *
     * @return $this
     */
    public function configure()
    {
        return $this->afterMaking(function ($replay) {
            // Ensure project_id matches ticket's project if not set
            if (!$replay->project_id && $replay->ticket_id) {
                $replay->project_id = $replay->ticket->project_id;
            }
        });
    }
}
