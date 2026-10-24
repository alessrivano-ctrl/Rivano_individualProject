<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Builds fake Schedule rows for seeding and testing.
 *
 * @extends Factory<\App\Models\Schedule>
 */
class ScheduleFactory extends Factory
{
    public function definition(): array
    {


        return [
            'title'       => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'start_time'  => now(),
            'end_time'    => now()->addHours(2),
            'status'      => fake()->randomElement(['A', 'C', 'H', 'X']),
            'user_id'     => User::factory(),
        ];
    }
}