<?php

namespace App\Http\Controllers;

use App\Services\HabitAnalyticsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request, HabitAnalyticsService $habitAnalyticsService): Response
    {
        return Inertia::render('Analytics/Index', [
            'analytics' => $habitAnalyticsService->overview($request->user()),
        ]);
    }
}
