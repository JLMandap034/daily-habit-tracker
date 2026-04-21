<?php

namespace App\Services;

use App\Models\Habit;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class StreakCalculationService
{
    public function calculateForHabit(Habit $habit, ?CarbonInterface $asOf = null): array
    {
        $asOf = CarbonImmutable::parse($asOf ?? now())->startOfDay();
        $startDate = CarbonImmutable::parse($habit->created_at ?? now())->startOfDay();

        if ($startDate->gt($asOf)) {
            return ['current' => 0, 'longest' => 0];
        }

        $logs = $habit->relationLoaded('logs')
            ? $habit->logs
            : $habit->logs()->whereDate('log_date', '<=', $asOf)->get();

        $completedDates = $logs
            ->where('completed', true)
            ->mapWithKeys(fn ($log) => [$log->log_date->toDateString() => true]);

        $current = 0;

        for ($date = $asOf; $date->gte($startDate); $date = $date->subDay()) {
            if (! $habit->isScheduledOn($date)) {
                continue;
            }

            if ($completedDates->has($date->toDateString())) {
                $current++;
                continue;
            }

            break;
        }

        $longest = 0;
        $running = 0;

        for ($date = $startDate; $date->lte($asOf); $date = $date->addDay()) {
            if (! $habit->isScheduledOn($date)) {
                continue;
            }

            if ($completedDates->has($date->toDateString())) {
                $running++;
                $longest = max($longest, $running);
                continue;
            }

            $running = 0;
        }

        return [
            'current' => $current,
            'longest' => $longest,
        ];
    }

    public function hydrateHabitStats(Collection $habits, ?CarbonInterface $asOf = null): Collection
    {
        $asOf = CarbonImmutable::parse($asOf ?? now())->startOfDay();

        return $habits->map(function (Habit $habit) use ($asOf) {
            $streaks = $this->calculateForHabit($habit, $asOf);

            $habit->setAttribute('current_streak', $streaks['current']);
            $habit->setAttribute('longest_streak', $streaks['longest']);

            return $habit;
        });
    }
}
