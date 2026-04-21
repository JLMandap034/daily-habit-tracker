<?php

namespace App\Services;

use App\Actions\Habits\UpsertHabitLogAction;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class HabitCheckInService
{
    public function __construct(
        protected UpsertHabitLogAction $upsertHabitLogAction,
        protected StreakCalculationService $streakCalculationService,
    ) {
    }

    public function checkIn(User $user, Habit $habit, array $payload): HabitLog
    {
        $this->ensureHabitBelongsToUser($user, $habit);

        $logDate = CarbonImmutable::parse($payload['log_date'] ?? now())->startOfDay();

        if (! $habit->active || $habit->archived_at !== null) {
            throw ValidationException::withMessages([
                'habit' => 'Archived or inactive habits cannot be checked in.',
            ]);
        }

        if (! $habit->isScheduledOn($logDate)) {
            throw ValidationException::withMessages([
                'log_date' => 'This habit is not scheduled on the selected date.',
            ]);
        }

        return $this->upsertHabitLogAction->execute($habit, $payload, $logDate);
    }

    public function updateLog(User $user, HabitLog $habitLog, array $payload): HabitLog
    {
        $habitLog->loadMissing('habit');

        $this->ensureHabitBelongsToUser($user, $habitLog->habit);

        return $this->upsertHabitLogAction->execute(
            $habitLog->habit,
            $payload,
            CarbonImmutable::parse($habitLog->log_date)->startOfDay(),
        );
    }

    public function todayCheckIns(User $user, ?CarbonInterface $date = null): Collection
    {
        $date = CarbonImmutable::parse($date ?? now())->startOfDay();

        $habits = Habit::query()
            ->ownedBy($user)
            ->active()
            ->unarchived()
            ->with(['logs' => fn ($query) => $query->whereDate('log_date', $date)])
            ->orderBy('name')
            ->get()
            ->filter(fn (Habit $habit) => $habit->isScheduledOn($date))
            ->values();

        return $this->streakCalculationService->hydrateHabitStats($habits, $date)
            ->map(function (Habit $habit) use ($date) {
                $habit->setAttribute('today_log', $habit->logs->first(
                    fn ($log) => $log->log_date?->toDateString() === $date->toDateString(),
                ));

                return $habit;
            });
    }

    protected function ensureHabitBelongsToUser(User $user, Habit $habit): void
    {
        if ($habit->user_id !== $user->id) {
            abort(403);
        }
    }
}
