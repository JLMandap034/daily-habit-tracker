<?php

namespace Database\Seeders;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'demo@habittracker.test'],
            [
                'name' => 'Demo Habit User',
                'password' => 'password',
                'provider' => null,
                'provider_id' => null,
                'email_verified_at' => now(),
            ],
        );

        $habitDefinitions = [
            [
                'name' => 'Drink Water',
                'description' => 'Hit your hydration goal with eight glasses.',
                'color' => '#0F766E',
                'icon' => 'droplet',
                'frequency_type' => Habit::FREQUENCY_DAILY,
                'frequency_days' => null,
                'target_count' => 8,
            ],
            [
                'name' => 'Gym Workout',
                'description' => 'Train on strength days and stay consistent.',
                'color' => '#2563EB',
                'icon' => 'bolt',
                'frequency_type' => Habit::FREQUENCY_SPECIFIC_DAYS,
                'frequency_days' => [1, 3, 5],
                'target_count' => 1,
            ],
            [
                'name' => 'Read 10 Pages',
                'description' => 'Read at least ten pages before bed.',
                'color' => '#D97706',
                'icon' => 'book-open',
                'frequency_type' => Habit::FREQUENCY_DAILY,
                'frequency_days' => null,
                'target_count' => 10,
            ],
            [
                'name' => 'Code Practice',
                'description' => 'Ship one focused coding session every weekday.',
                'color' => '#DC2626',
                'icon' => 'code-bracket',
                'frequency_type' => Habit::FREQUENCY_SPECIFIC_DAYS,
                'frequency_days' => [1, 2, 3, 4, 5],
                'target_count' => 1,
            ],
            [
                'name' => 'Sleep 8 Hours',
                'description' => 'Protect recovery with a complete sleep target.',
                'color' => '#7C3AED',
                'icon' => 'moon',
                'frequency_type' => Habit::FREQUENCY_DAILY,
                'frequency_days' => null,
                'target_count' => 8,
            ],
            [
                'name' => 'Meditation',
                'description' => 'Take ten quiet minutes to reset.',
                'color' => '#059669',
                'icon' => 'sparkles',
                'frequency_type' => Habit::FREQUENCY_DAILY,
                'frequency_days' => null,
                'target_count' => 10,
            ],
        ];

        $habits = collect($habitDefinitions)->map(function (array $attributes) use ($user) {
            return Habit::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => $attributes['name'],
                ],
                $attributes + [
                    'user_id' => $user->id,
                    'active' => true,
                    'archived_at' => null,
                ],
            );
        });

        $start = CarbonImmutable::now()->subDays(20);
        $end = CarbonImmutable::now();

        foreach ($habits as $habit) {
            for ($date = $start; $date->lte($end); $date = $date->addDay()) {
                if (! $habit->isScheduledOn($date)) {
                    continue;
                }

                $completed = fake()->boolean(match ($habit->name) {
                    'Drink Water' => 80,
                    'Gym Workout' => 70,
                    'Read 10 Pages' => 85,
                    'Code Practice' => 72,
                    'Sleep 8 Hours' => 65,
                    default => 78,
                });

                HabitLog::query()->updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'habit_id' => $habit->id,
                        'log_date' => $date->toDateString(),
                    ],
                    [
                        'completed' => $completed,
                        'progress_count' => $completed
                            ? $habit->target_count
                            : fake()->numberBetween(0, max(0, $habit->target_count - 1)),
                        'notes' => $completed ? 'Solid day.' : null,
                    ],
                );
            }
        }
    }
}
