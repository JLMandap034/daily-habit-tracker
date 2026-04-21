<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_update_archive_restore_and_delete_a_habit(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('habits.store'), [
                'name' => 'Deep Work',
                'description' => 'One focused session per day.',
                'color' => '#0F766E',
                'icon' => 'code-bracket',
                'frequency_type' => 'daily',
                'target_count' => 1,
                'active' => true,
            ])
            ->assertRedirect();

        $habit = Habit::query()->where('user_id', $user->id)->where('name', 'Deep Work')->firstOrFail();

        $this->assertSame('Deep Work', $habit->name);

        $this->actingAs($user)
            ->put(route('habits.update', $habit), [
                'name' => 'Deep Work Session',
                'description' => 'Two focused blocks.',
                'color' => '#2563EB',
                'icon' => 'code-bracket',
                'frequency_type' => 'specific_days',
                'frequency_days' => [1, 3, 5],
                'target_count' => 2,
                'active' => true,
            ])
            ->assertRedirect(route('habits.show', $habit));

        $habit->refresh();

        $this->assertSame('Deep Work Session', $habit->name);
        $this->assertSame([1, 3, 5], $habit->frequency_days);
        $this->assertSame(2, $habit->target_count);

        $this->actingAs($user)
            ->post(route('habits.archive', $habit))
            ->assertRedirect();

        $this->assertNotNull($habit->fresh()->archived_at);

        $this->actingAs($user)
            ->post(route('habits.restore', $habit))
            ->assertRedirect();

        $this->assertNull($habit->fresh()->archived_at);

        $this->actingAs($user)
            ->delete(route('habits.destroy', $habit))
            ->assertRedirect(route('habits.index'));

        $this->assertDatabaseMissing('habits', ['id' => $habit->id]);
    }

    public function test_users_cannot_view_or_update_other_users_habits(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $habit = Habit::factory()->for($owner)->create();

        $this->actingAs($intruder)
            ->get(route('habits.show', $habit))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put(route('habits.update', $habit), [
                'name' => 'Hijacked',
                'description' => null,
                'color' => '#0F766E',
                'icon' => 'sparkles',
                'frequency_type' => 'daily',
                'target_count' => 1,
                'active' => true,
            ])
            ->assertForbidden();
    }
}
