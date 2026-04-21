<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHabitCheckInRequest;
use App\Http\Requests\UpdateHabitCheckInRequest;
use App\Http\Resources\HabitLogResource;
use App\Http\Resources\HabitResource;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Services\HabitCheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function today(Request $request, HabitCheckInService $habitCheckInService): JsonResponse
    {
        return response()->json([
            'data' => HabitResource::collection($habitCheckInService->todayCheckIns($request->user()))->resolve(),
        ]);
    }

    public function store(StoreHabitCheckInRequest $request, HabitCheckInService $habitCheckInService): JsonResponse
    {
        $habit = Habit::query()->findOrFail($request->integer('habit_id'));
        $this->authorize('update', $habit);

        $log = $habitCheckInService->checkIn($request->user(), $habit, $request->validated());

        return response()->json([
            'data' => (new HabitLogResource($log))->resolve(),
        ], 201);
    }

    public function update(
        UpdateHabitCheckInRequest $request,
        HabitLog $habitLog,
        HabitCheckInService $habitCheckInService,
    ): JsonResponse {
        $this->authorize('update', $habitLog);

        $log = $habitCheckInService->updateLog($request->user(), $habitLog, $request->validated());

        return response()->json([
            'data' => (new HabitLogResource($log))->resolve(),
        ]);
    }
}
