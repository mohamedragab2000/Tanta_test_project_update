<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'proj_name'=>fake()->name(),
            'description'=>fake()->text(),
            'user_creator' => User::inRandomOrder()->first()->id,
            'status' => Arr::random(['pending', 'approved', 'rejected']),
        ];
    }
}
