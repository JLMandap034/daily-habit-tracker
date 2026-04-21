<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHabitCheckInRequest;
use App\Http\Requests\UpdateHabitCheckInRequest;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Services\HabitCheckInService;
use Illuminate\Http\RedirectResponse;

class HabitCheckInController extends Controller
{
    public function store(
        StoreHabitCheckInRequest $request,
        Habit $habit,
        HabitCheckInService $habitCheckInService,
    ): RedirectResponse {
        $this->authorize('update', $habit);
        $habitCheckInService->checkIn($request->user(), $habit, $request->validated());

        return back()->with('success', 'Today\'s progress updated.');
    }

    public function update(
        UpdateHabitCheckInRequest $request,
        HabitLog $habitLog,
        HabitCheckInService $habitCheckInService,
    ): RedirectResponse {
        $this->authorize('update', $habitLog);
        $habitCheckInService->updateLog($request->user(), $habitLog, $request->validated());

        return back()->with('success', 'Check-in updated.');
    }
}
