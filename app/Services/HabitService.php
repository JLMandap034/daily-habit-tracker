<?php

namespace App\Services;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Support\Collection;

class HabitService
{
    public function listForUser(User $user, bool $includeArchived = true): Collection
    {
        $query = Habit::query()
            ->ownedBy($user)
            ->orderByRaw('archived_at is not null')
            ->orderByDesc('active')
            ->orderBy('name');

        if (! $includeArchived) {
            $query->unarchived();
        }

        return $query->get();
    }

    public function create(User $user, array $data): Habit
    {
        return $user->habits()->create($this->normalizePayload($data));
    }

    public function update(Habit $habit, array $data): Habit
    {
        $habit->update($this->normalizePayload($data));

        return $habit->fresh();
    }

    public function archive(Habit $habit): Habit
    {
        $habit->update([
            'archived_at' => now(),
            'active' => false,
        ]);

        return $habit->fresh();
    }

    public function restore(Habit $habit): Habit
    {
        $habit->update([
            'archived_at' => null,
            'active' => true,
        ]);

        return $habit->fresh();
    }

    public function delete(Habit $habit): void
    {
        $habit->delete();
    }

    protected function normalizePayload(array $data): array
    {
        $frequencyDays = collect($data['frequency_days'] ?? [])
            ->map(fn ($day) => (int) $day)
            ->filter(fn (int $day) => $day >= 1 && $day <= 7)
            ->unique()
            ->sort()
            ->values()
            ->all();

        if (($data['frequency_type'] ?? Habit::FREQUENCY_DAILY) === Habit::FREQUENCY_DAILY) {
            $frequencyDays = null;
        }

        return [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? null,
            'icon' => $data['icon'] ?? null,
            'frequency_type' => $data['frequency_type'],
            'frequency_days' => $frequencyDays,
            'target_count' => (int) $data['target_count'],
            'active' => (bool) ($data['active'] ?? true),
        ];
    }
}
