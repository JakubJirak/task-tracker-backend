<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class TaskController
{
    public function index(): JsonResponse
    {
        $user = Auth::user();
        if ($user === null) {
            abort(403);
        }

        /** @var Collection<int, Task> $allTasks */
        $allTasks = $user->tasks()->with('tag')->get();

        $completed = TaskResource::collection(
            $allTasks
                ->filter(fn (Task $task) => $task->is_completed && $task->completed_at !== null)
                ->sortByDesc('completed_at')
                ->values()
        )->resolve();

        $nonCompletedNoDate = TaskResource::collection(
            $allTasks
                ->filter(fn (Task $task) => ! $task->is_completed && $task->due_date === null)
                ->sortByDesc('created_at')
                ->values()
        )->resolve();

        $nonCompletedWithDate = TaskResource::collection(
            $allTasks
                ->filter(fn (Task $task) => ! $task->is_completed && $task->due_date !== null)
                ->sortByDesc('due_date')
                ->values()
        )->resolve();

        return response()->json([
            'completed' => $completed,
            'nonCompletedNoDate' => $nonCompletedNoDate,
            'nonCompletedWithDate' => $nonCompletedWithDate,
        ]);
    }

    public function store(TaskRequest $request): TaskResource
    {
        return new TaskResource(Task::create([
            ...$request->validated(),
            'user_id' => Auth::id(),
        ])->load('tag'));
    }

    public function show(Task $task): TaskResource
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        return new TaskResource($task->load('tag'));
    }

    public function update(TaskRequest $request, Task $task): TaskResource
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        $task->update($request->validated());

        return new TaskResource($task->load('tag'));
    }

    public function destroy(Task $task): JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->delete();

        return response()->json();
    }

    public function completeTask(Task $task): JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->completeTask();

        return response()->json();
    }

    public function reopenTask(Task $task): JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->reopenTask();

        return response()->json();
    }
}
