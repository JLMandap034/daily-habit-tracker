<?php

namespace App\Http\Controllers;

use App\Http\Resources\HabitResource;
use App\Services\HabitAnalyticsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request, HabitAnalyticsService $habitAnalyticsService): Response
    {
        $analytics = $habitAnalyticsService->dashboard($request->user());
        $analytics['today']['habits'] = HabitResource::collection($analytics['today']['habits'])->resolve();

        return Inertia::render('Dashboard', [
            'analytics' => $analytics,
        ]);
    }
}
