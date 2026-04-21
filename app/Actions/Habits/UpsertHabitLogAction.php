<?php

namespace App\Actions\Habits;

use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\CarbonInterface;

class UpsertHabitLogAction
{
    public function execute(Habit $habit, array $payload, CarbonInterface $logDate): HabitLog
    {
        $log = HabitLog::query()->firstOrNew([
            'user_id' => $habit->user_id,
            'habit_id' => $habit->id,
            'log_date' => $logDate->toDateString(),
        ]);

        $progressCount = array_key_exists('progress_count', $payload)
            ? (int) $payload['progress_count']
            : ($log->exists ? $log->progress_count : 0);

        $completed = array_key_exists('completed', $payload)
            ? (bool) $payload['completed']
            : $progressCount >= $habit->target_count;

        if ($completed && ! array_key_exists('progress_count', $payload)) {
            $progressCount = max($progressCount, $habit->target_count);
        }

        if (! $completed && $progressCount >= $habit->target_count) {
            $completed = true;
        }

        $log->fill([
            'completed' => $completed,
            'progress_count' => max(0, $progressCount),
            'notes' => array_key_exists('notes', $payload) ? $payload['notes'] : $log->notes,
        ]);

        $log->save();

        return $log->fresh();
    }
}
