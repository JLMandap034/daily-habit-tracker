<?php

namespace Tests\Unit;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use App\Services\StreakCalculationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StreakCalculationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_unscheduled_days_do_not_break_a_specific_day_streak(): void
    {
        Carbon::setTestNow('2026-04-24 08:00:00');

        $user = User::factory()->create();
        $habit = Habit::factory()->for($user)->specificDays([1, 3, 5])->create([
            'created_at' => '2026-04-20 08:00:00',
        ]);

        HabitLog::factory()->for($habit)->for($user)->create([
            'log_date' => '2026-04-20',
            'completed' => true,
            'progress_count' => 1,
        ]);
        HabitLog::factory()->for($habit)->for($user)->create([
            'log_date' => '2026-04-22',
            'completed' => true,
            'progress_count' => 1,
        ]);
        HabitLog::factory()->for($habit)->for($user)->create([
            'log_date' => '2026-04-24',
            'completed' => true,
            'progress_count' => 1,
        ]);

        $service = app(StreakCalculationService::class);
        $streaks = $service->calculateForHabit($habit, Carbon::parse('2026-04-24'));

        $this->assertSame(3, $streaks['current']);
        $this->assertSame(3, $streaks['longest']);

        Carbon::setTestNow();
    }

    public function test_missing_a_required_day_breaks_the_current_streak_but_preserves_longest_run(): void
    {
        Carbon::setTestNow('2026-04-24 08:00:00');

        $user = User::factory()->create();
        $habit = Habit::factory()->for($user)->create([
            'frequency_type' => Habit::FREQUENCY_DAILY,
            'created_at' => '2026-04-21 08:00:00',
            'target_count' => 1,
        ]);

        HabitLog::factory()->for($habit)->for($user)->create([
            'log_date' => '2026-04-21',
            'completed' => true,
            'progress_count' => 1,
        ]);
        HabitLog::factory()->for($habit)->for($user)->create([
            'log_date' => '2026-04-22',
            'completed' => true,
            'progress_count' => 1,
        ]);
        HabitLog::factory()->for($habit)->for($user)->create([
            'log_date' => '2026-04-24',
            'completed' => true,
            'progress_count' => 1,
        ]);

        $service = app(StreakCalculationService::class);
        $streaks = $service->calculateForHabit($habit, Carbon::parse('2026-04-24'));

        $this->assertSame(1, $streaks['current']);
        $this->assertSame(2, $streaks['longest']);

        Carbon::setTestNow();
    }
}
