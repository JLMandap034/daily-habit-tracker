<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHabitRequest;
use App\Http\Requests\UpdateHabitRequest;
use App\Http\Resources\HabitResource;
use App\Models\Habit;
use App\Services\HabitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HabitController extends Controller
{
    public function index(Request $request, HabitService $habitService): JsonResponse
    {
        $this->authorize('viewAny', Habit::class);

        return response()->json([
            'data' => HabitResource::collection($habitService->listForUser($request->user()))->resolve(),
        ]);
    }

    public function store(StoreHabitRequest $request, HabitService $habitService): JsonResponse
    {
        $habit = $habitService->create($request->user(), $request->validated());

        return response()->json([
            'data' => (new HabitResource($habit))->resolve(),
        ], 201);
    }

    public function show(Habit $habit): JsonResponse
    {
        $this->authorize('view', $habit);

        return response()->json([
            'data' => (new HabitResource($habit))->resolve(),
        ]);
    }

    public function update(UpdateHabitRequest $request, Habit $habit, HabitService $habitService): JsonResponse
    {
        $habit = $habitService->update($habit, $request->validated());

        return response()->json([
            'data' => (new HabitResource($habit))->resolve(),
        ]);
    }

    public function destroy(Habit $habit, HabitService $habitService): JsonResponse
    {
        $this->authorize('delete', $habit);
        $habitService->delete($habit);

        return response()->json([
            'message' => 'Habit deleted successfully.',
        ]);
    }
}
