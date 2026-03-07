<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\EventResource;
use App\Http\Resources\TaskResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class DashboardController
{
    public function index(): JsonResponse
    {
        $user = Auth::user();
        if ($user === null) {
            abort(403);
        }

        $today = now()->toDateString();
        $weekStart = now()->addDay()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();

        // Today tasks
        $todayTasks = $user->tasks()
            ->with('tag')
            ->whereDate('due_date', $today)
            ->get();

        // Today events
        $todayEvents = $user->events()
            ->with('tag')
            ->whereDate('due_date', $today)
            ->get();

        // This week tasks
        $weekTasks = $user->tasks()
            ->with('tag')
            ->whereBetween('due_date', [$weekStart, $weekEnd])
            ->get();

        // This week events
        $weekEvents = $user->events()
            ->with('tag')
            ->whereBetween('due_date', [$weekStart, $weekEnd])
            ->get();

        return response()->json([
            'today' => [
                'tasks' => TaskResource::collection($todayTasks),
                'reminders' => EventResource::collection($todayEvents->where('event_type', 'reminder')->values()),
                'school' => EventResource::collection($todayEvents->where('event_type', 'school')->values()),
            ],
            'this_week' => [
                'tasks' => TaskResource::collection($weekTasks),
                'reminders' => EventResource::collection($weekEvents->where('event_type', 'reminder')->values()),
                'school' => EventResource::collection($weekEvents->where('event_type', 'school')->values()),
            ],
        ]);
    }
}
