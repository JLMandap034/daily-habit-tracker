<?php

namespace Tests\Feature\Api;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_login_returns_a_token_and_the_authenticated_user(): void
    {
        $user = User::factory()->create([
            'email' => 'api@example.com',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'api@example.com',
            'password' => 'password',
            'device_name' => 'test-suite',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.user.email', $user->email)
            ->assertJsonStructure([
                'data' => ['token', 'token_type', 'user'],
            ]);
    }

    public function test_authenticated_users_can_manage_their_habits_via_api(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-suite')->plainTextToken;

        $createResponse = $this->withToken($token)->postJson('/api/habits', [
            'name' => 'API Habit',
            'description' => 'Created from the API.',
            'color' => '#0F766E',
            'icon' => 'sparkles',
            'frequency_type' => 'daily',
            'target_count' => 1,
            'active' => true,
        ]);

        $createResponse->assertCreated();
        $habitId = $createResponse->json('data.id');

        $this->withToken($token)
            ->getJson('/api/habits')
            ->assertOk()
            ->assertJsonPath('data.0.id', $habitId);

        $this->withToken($token)
            ->putJson("/api/habits/{$habitId}", [
                'name' => 'API Habit Updated',
                'description' => 'Updated from the API.',
                'color' => '#2563EB',
                'icon' => 'code-bracket',
                'frequency_type' => 'specific_days',
                'frequency_days' => [2, 4],
                'target_count' => 2,
                'active' => true,
            ])
            ->assertOk()
            ->assertJsonPath('data.name', 'API Habit Updated');

        $this->withToken($token)
            ->deleteJson("/api/habits/{$habitId}")
            ->assertOk();

        $this->assertDatabaseMissing('habits', ['id' => $habitId]);
    }

    public function test_api_authorization_blocks_access_to_other_users_habits(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $habit = Habit::factory()->for($owner)->create();
        $token = $intruder->createToken('test-suite')->plainTextToken;

        $this->withToken($token)
            ->getJson("/api/habits/{$habit->id}")
            ->assertForbidden();
    }
}
