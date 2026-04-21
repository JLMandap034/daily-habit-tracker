<?php

namespace Database\Factories;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Habit>
 */
class HabitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement([
                'Drink Water',
                'Gym Workout',
                'Read 10 Pages',
                'Code Practice',
                'Sleep 8 Hours',
                'Meditation',
            ]),
            'description' => fake()->optional()->sentence(),
            'color' => fake()->randomElement(['#0F766E', '#2563EB', '#D97706', '#DC2626', '#7C3AED', '#059669']),
            'icon' => fake()->randomElement(['droplet', 'bolt', 'book-open', 'code-bracket', 'moon', 'sparkles']),
            'frequency_type' => Habit::FREQUENCY_DAILY,
            'frequency_days' => null,
            'target_count' => fake()->numberBetween(1, 8),
            'active' => true,
            'archived_at' => null,
        ];
    }

    public function specificDays(array $days = [1, 3, 5]): static
    {
        return $this->state(fn () => [
            'frequency_type' => Habit::FREQUENCY_SPECIFIC_DAYS,
            'frequency_days' => $days,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn () => [
            'archived_at' => now(),
        ]);
    }
}
