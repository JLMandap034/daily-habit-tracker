<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CheckInController;
use App\Http\Controllers\Api\HabitController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::apiResource('habits', HabitController::class)->names('api.habits');

    Route::get('/checkins/today', [CheckInController::class, 'today']);
    Route::post('/checkins', [CheckInController::class, 'store']);
    Route::put('/checkins/{habitLog}', [CheckInController::class, 'update']);

    Route::get('/analytics/overview', [AnalyticsController::class, 'overview']);
    Route::get('/analytics/habits/{habit}', [AnalyticsController::class, 'habit']);
});
