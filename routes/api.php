<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectTaskController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TaskController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'throttle:api'])->get('/user', function (Request $request) {
    return new UserResource($request->user());
});

Route::get('/health', function () {
    return response()->json(['message' => 'running']);
})->name('health');

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::prefix('v1')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::apiResource('tags', TagController::class);

        // Project breadcrumb route must be before the resource route
        Route::get('projects/{project}/breadcrumb', [ProjectController::class, 'breadcrumb'])->name('projects.breadcrumb');

        Route::apiResource('projects', ProjectController::class);
        Route::apiResource('tasks', TaskController::class);
        Route::apiResource('projects.tasks', ProjectTaskController::class);
        Route::apiResource('events', EventController::class);

        Route::post('tasks/{task}/complete', [TaskController::class, 'completeTask'])->name('tasks.complete');
        Route::post('tasks/{task}/reopen', [TaskController::class, 'reopenTask'])->name('tasks.reopen');

        Route::post('projects/{project}/complete', [ProjectController::class, 'completeProject'])->name('projects.complete');
        Route::post('projects/{project}/reopen', [ProjectController::class, 'reopenProject'])->name('projects.reopen');

        Route::post('projects/{project}/tasks/{task}/complete', [ProjectTaskController::class, 'completeTask'])->name('projects.tasks.complete');
        Route::post('projects/{project}/tasks/{task}/reopen', [ProjectTaskController::class, 'reopenTask'])->name('projects.tasks.reopen');
    });
});

require __DIR__.'/auth.php';
