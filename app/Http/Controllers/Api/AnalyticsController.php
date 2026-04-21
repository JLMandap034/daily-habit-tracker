<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Habit;
use App\Services\HabitAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function overview(Request $request, HabitAnalyticsService $habitAnalyticsService): JsonResponse
    {
        return response()->json([
            'data' => $habitAnalyticsService->overview($request->user()),
        ]);
    }

    public function habit(Request $request, Habit $habit, HabitAnalyticsService $habitAnalyticsService): JsonResponse
    {
        $this->authorize('view', $habit);

        return response()->json([
            'data' => $habitAnalyticsService->habit($habit),
        ]);
    }
}
