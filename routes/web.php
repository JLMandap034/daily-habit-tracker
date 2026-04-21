<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HabitCheckInController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'features' => [
            'Track recurring habits with streaks, quick check-ins, and clean analytics.',
            'Stay consistent across workouts, water, reading, coding, sleep, and mindfulness.',
            'Use the same Laravel backend for the web app today and a mobile app later.',
        ],
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('welcome');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/analytics', AnalyticsController::class)->name('analytics.index');
    Route::post('/habits/{habit}/archive', [HabitController::class, 'archive'])->name('habits.archive');
    Route::post('/habits/{habit}/restore', [HabitController::class, 'restore'])->name('habits.restore');
    Route::post('/habits/{habit}/check-ins', [HabitCheckInController::class, 'store'])->name('habits.check-ins.store');
    Route::put('/habit-logs/{habitLog}', [HabitCheckInController::class, 'update'])->name('habit-logs.update');
    Route::resource('habits', HabitController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
