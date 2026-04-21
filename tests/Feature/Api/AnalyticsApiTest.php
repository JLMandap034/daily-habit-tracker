<?php

namespace Tests\Feature\Api;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_analytics_overview_returns_summary_data_for_the_authenticated_user(): void
    {
        Carbon::setTestNow('2026-04-20 08:00:00');

        $user = User::factory()->create();
        $token = $user->createToken('test-suite')->plainTextToken;

        $habit = Habit::factory()->for($user)->create([
            'frequency_type' => Habit::FREQUENCY_DAILY,
            'target_count' => 1,
        ]);

        HabitLog::factory()->for($habit)->for($user)->create([
            'log_date' => '2026-04-20',
            'completed' => true,
            'progress_count' => 1,
        ]);

        $this->withToken($token)
            ->getJson('/api/analytics/overview')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'summary',
                    'today',
                    'weekly',
                    'monthly',
                    'per_habit',
                ],
            ])
            ->assertJsonPath('data.summary.completed_today', 1);

        Carbon::setTestNow();
    }

    public function test_habit_analytics_endpoint_is_authorized(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $habit = Habit::factory()->for($owner)->create();
        $token = $intruder->createToken('test-suite')->plainTextToken;

        $this->withToken($token)
            ->getJson("/api/analytics/habits/{$habit->id}")
            ->assertForbidden();
    }
}
