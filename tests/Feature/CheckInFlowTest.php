<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckInFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_check_ins_are_upserted_instead_of_duplicated(): void
    {
        Carbon::setTestNow('2026-04-20 08:00:00');

        $user = User::factory()->create();
        $habit = Habit::factory()->for($user)->create([
            'frequency_type' => Habit::FREQUENCY_DAILY,
            'target_count' => 8,
        ]);

        $this->actingAs($user)
            ->post(route('habits.check-ins.store', $habit), [
                'progress_count' => 3,
            ])
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('habits.check-ins.store', $habit), [
                'progress_count' => 8,
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('habit_logs', 1);
        $this->assertDatabaseHas('habit_logs', [
            'habit_id' => $habit->id,
            'user_id' => $user->id,
            'log_date' => '2026-04-20',
            'progress_count' => 8,
            'completed' => 1,
        ]);

        Carbon::setTestNow();
    }

    public function test_unscheduled_days_are_rejected_for_specific_day_habits(): void
    {
        Carbon::setTestNow('2026-04-20 08:00:00');

        $user = User::factory()->create();
        $habit = Habit::factory()->for($user)->specificDays([1, 3, 5])->create();

        $response = $this->actingAs($user)->from(route('habits.show', $habit))
            ->post(route('habits.check-ins.store', $habit), [
                'log_date' => '2026-04-21',
                'progress_count' => 1,
            ]);

        $response->assertSessionHasErrors('log_date');
        $this->assertDatabaseCount('habit_logs', 0);

        Carbon::setTestNow();
    }
}
