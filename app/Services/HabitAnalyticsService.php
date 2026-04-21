<?php

namespace App\Services;

use App\Models\Habit;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class HabitAnalyticsService
{
    public function __construct(
        protected StreakCalculationService $streakCalculationService,
        protected HabitCheckInService $habitCheckInService,
    ) {
    }

    public function dashboard(User $user, ?CarbonInterface $date = null): array
    {
        $date = CarbonImmutable::parse($date ?? now())->startOfDay();
        $todayHabits = $this->habitCheckInService->todayCheckIns($user, $date);
        $activeHabits = Habit::query()
            ->ownedBy($user)
            ->active()
            ->unarchived()
            ->with(['logs' => fn ($query) => $query->whereDate('log_date', '<=', $date)])
            ->get();

        $habitsWithStats = $this->streakCalculationService->hydrateHabitStats($activeHabits, $date);
        $completedToday = $todayHabits->filter(fn (Habit $habit) => (bool) optional($habit->getAttribute('today_log'))->completed)->count();

        return [
            'summary' => [
                'active_habits' => $activeHabits->count(),
                'archived_habits' => Habit::query()->ownedBy($user)->whereNotNull('archived_at')->count(),
                'due_today' => $todayHabits->count(),
                'completed_today' => $completedToday,
                'today_completion_rate' => $this->rate($todayHabits->count(), $completedToday),
                'best_current_streak' => $habitsWithStats->max('current_streak') ?? 0,
            ],
            'today' => [
                'date' => $date->toDateString(),
                'habits' => $todayHabits,
            ],
            'weekly' => $this->rangeSummary($user, $date->subDays(6), $date),
            'monthly' => $this->rangeSummary($user, $date->startOfMonth(), $date),
            'streaks' => $habitsWithStats
                ->sortByDesc('current_streak')
                ->take(5)
                ->values()
                ->map(fn (Habit $habit) => [
                    'habit_id' => $habit->id,
                    'name' => $habit->name,
                    'current' => $habit->current_streak,
                    'longest' => $habit->longest_streak,
                ]),
        ];
    }

    public function overview(User $user, ?CarbonInterface $date = null): array
    {
        $date = CarbonImmutable::parse($date ?? now())->startOfDay();
        $dashboard = $this->dashboard($user, $date);
        $habits = Habit::query()->ownedBy($user)->with('logs')->get();

        return $dashboard + [
            'per_habit' => $this->streakCalculationService->hydrateHabitStats($habits, $date)
                ->map(function (Habit $habit) use ($date) {
                    $completion = $this->completionRateForHabit(
                        $habit,
                        CarbonImmutable::parse($habit->created_at)->startOfDay(),
                        $date,
                    );

                    return [
                        'habit_id' => $habit->id,
                        'name' => $habit->name,
                        'color' => $habit->color,
                        'current_streak' => $habit->current_streak,
                        'longest_streak' => $habit->longest_streak,
                        'scheduled_periods' => $completion['scheduled'],
                        'completed_periods' => $completion['completed'],
                        'completion_rate' => $completion['rate'],
                    ];
                })
                ->values(),
        ];
    }

    public function habit(Habit $habit, ?CarbonInterface $date = null): array
    {
        $date = CarbonImmutable::parse($date ?? now())->startOfDay();
        $habit->loadMissing(['logs' => fn ($query) => $query->whereDate('log_date', '<=', $date)]);

        return [
            'streaks' => $this->streakCalculationService->calculateForHabit($habit, $date),
            'completion' => $this->completionRateForHabit(
                $habit,
                CarbonImmutable::parse($habit->created_at)->startOfDay(),
                $date,
            ),
            'weekly' => $this->habitRangeSummary($habit, $date->subDays(6), $date),
            'monthly' => $this->habitRangeSummary($habit, $date->startOfMonth(), $date),
            'recent_logs' => $habit->logs
                ->take(14)
                ->sortByDesc('log_date')
                ->values(),
        ];
    }

    public function rangeSummary(User $user, CarbonImmutable $start, CarbonImmutable $end): array
    {
        $habits = Habit::query()
            ->ownedBy($user)
            ->active()
            ->unarchived()
            ->with(['logs' => fn ($query) => $query->whereBetween('log_date', [$start->toDateString(), $end->toDateString()])])
            ->get();

        $labels = [];
        $scheduled = [];
        $completed = [];
        $scheduledCount = 0;
        $completedCount = 0;

        for ($date = $start; $date->lte($end); $date = $date->addDay()) {
            $labels[] = $date->format('M j');

            $scheduledForDay = $habits->filter(fn (Habit $habit) => $habit->isScheduledOn($date));
            $completedForDay = $scheduledForDay->filter(function (Habit $habit) use ($date) {
                return (bool) optional($habit->logs->first(
                    fn ($log) => $log->log_date?->toDateString() === $date->toDateString(),
                ))->completed;
            });

            $scheduled[] = $scheduledForDay->count();
            $completed[] = $completedForDay->count();
            $scheduledCount += $scheduledForDay->count();
            $completedCount += $completedForDay->count();
        }

        return [
            'range' => [
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
            ],
            'scheduled_count' => $scheduledCount,
            'completed_count' => $completedCount,
            'completion_rate' => $this->rate($scheduledCount, $completedCount),
            'chart' => [
                'labels' => $labels,
                'scheduled' => $scheduled,
                'completed' => $completed,
            ],
        ];
    }

    public function habitRangeSummary(Habit $habit, CarbonImmutable $start, CarbonImmutable $end): array
    {
        $habit->loadMissing(['logs' => fn ($query) => $query->whereBetween('log_date', [$start->toDateString(), $end->toDateString()])]);

        $labels = [];
        $scheduled = [];
        $progress = [];
        $completed = [];

        for ($date = $start; $date->lte($end); $date = $date->addDay()) {
            $labels[] = $date->format('M j');
            $scheduled[] = $habit->isScheduledOn($date) ? 1 : 0;
            $log = $habit->logs->first(
                fn ($item) => $item->log_date?->toDateString() === $date->toDateString(),
            );
            $progress[] = (int) optional($log)->progress_count;
            $completed[] = (bool) optional($log)->completed ? 1 : 0;
        }

        return [
            'range' => [
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
            ],
            'chart' => [
                'labels' => $labels,
                'scheduled' => $scheduled,
                'progress' => $progress,
                'completed' => $completed,
            ],
        ];
    }

    protected function completionRateForHabit(Habit $habit, CarbonImmutable $start, CarbonImmutable $end): array
    {
        $completedDates = $habit->logs
            ->where('completed', true)
            ->map(fn ($log) => $log->log_date->toDateString())
            ->flip();

        $scheduled = 0;
        $completed = 0;

        for ($date = $start; $date->lte($end); $date = $date->addDay()) {
            if (! $habit->isScheduledOn($date)) {
                continue;
            }

            $scheduled++;

            if ($completedDates->has($date->toDateString())) {
                $completed++;
            }
        }

        return [
            'scheduled' => $scheduled,
            'completed' => $completed,
            'rate' => $this->rate($scheduled, $completed),
        ];
    }

    protected function rate(int $scheduled, int $completed): float
    {
        if ($scheduled === 0) {
            return 0.0;
        }

        return round(($completed / $scheduled) * 100, 1);
    }
}
