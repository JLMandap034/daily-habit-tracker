<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHabitRequest;
use App\Http\Requests\UpdateHabitRequest;
use App\Http\Resources\HabitResource;
use App\Models\Habit;
use App\Services\HabitAnalyticsService;
use App\Services\HabitService;
use App\Services\StreakCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HabitController extends Controller
{
    public function index(
        Request $request,
        HabitService $habitService,
        HabitAnalyticsService $habitAnalyticsService,
        StreakCalculationService $streakCalculationService,
    ): Response {
        $this->authorize('viewAny', Habit::class);

        $habits = $habitService->listForUser($request->user())
            ->load(['logs' => fn ($query) => $query->whereDate('log_date', '<=', now())]);

        $completionRates = collect($habitAnalyticsService->overview($request->user())['per_habit'])->keyBy('habit_id');

        $habits = $streakCalculationService->hydrateHabitStats($habits)->map(function (Habit $habit) use ($completionRates) {
            $habit->setAttribute('completion_rate', $completionRates[$habit->id]['completion_rate'] ?? 0);
            $habit->setAttribute('today_log', $habit->logs->first(fn ($log) => $log->log_date?->toDateString() === now()->toDateString()));

            return $habit;
        });

        return Inertia::render('Habits/Index', [
            'habits' => HabitResource::collection($habits)->resolve(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Habits/Create');
    }

    public function store(StoreHabitRequest $request, HabitService $habitService): RedirectResponse
    {
        $habit = $habitService->create($request->user(), $request->validated());

        return redirect()
            ->route('habits.show', $habit)
            ->with('success', 'Habit created successfully.');
    }

    public function show(Habit $habit, HabitAnalyticsService $habitAnalyticsService): Response
    {
        $this->authorize('view', $habit);
        $habit->load('logs');
        $habit->setAttribute('today_log', $habit->logs->first(fn ($log) => $log->log_date?->toDateString() === now()->toDateString()));

        return Inertia::render('Habits/Show', [
            'habit' => (new HabitResource($habit))->resolve(),
            'analytics' => $habitAnalyticsService->habit($habit),
        ]);
    }

    public function edit(Habit $habit): Response
    {
        $this->authorize('update', $habit);

        return Inertia::render('Habits/Edit', [
            'habit' => (new HabitResource($habit))->resolve(),
        ]);
    }

    public function update(UpdateHabitRequest $request, Habit $habit, HabitService $habitService): RedirectResponse
    {
        $habitService->update($habit, $request->validated());

        return redirect()
            ->route('habits.show', $habit)
            ->with('success', 'Habit updated successfully.');
    }

    public function destroy(Habit $habit, HabitService $habitService): RedirectResponse
    {
        $this->authorize('delete', $habit);
        $habitService->delete($habit);

        return redirect()
            ->route('habits.index')
            ->with('success', 'Habit deleted successfully.');
    }

    public function archive(Habit $habit, HabitService $habitService): RedirectResponse
    {
        $this->authorize('update', $habit);
        $habitService->archive($habit);

        return back()->with('success', 'Habit archived.');
    }

    public function restore(Habit $habit, HabitService $habitService): RedirectResponse
    {
        $this->authorize('update', $habit);
        $habitService->restore($habit);

        return back()->with('success', 'Habit restored.');
    }
}
