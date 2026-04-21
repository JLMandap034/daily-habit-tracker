<?php

namespace Database\Factories;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HabitLog>
 */
class HabitLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'habit_id' => Habit::factory(),
            'user_id' => User::factory(),
            'log_date' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'completed' => fake()->boolean(75),
            'progress_count' => fake()->numberBetween(0, 8),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
