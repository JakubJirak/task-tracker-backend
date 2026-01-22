<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

final class TaskController
{
    public function index(): AnonymousResourceCollection
    {
        $user = Auth::user();
        if ($user === null) {
            abort(403);
        }

        return TaskResource::collection($user->tasks()->with('tag')->get());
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

        return new TaskResource($task)->load('tag');
    }

    public function update(TaskRequest $request, Task $task): TaskResource
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        $task->update($request->validated());

        return new TaskResource($task)->load('tag');
    }

    public function destroy(Task $task): JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->delete();

        return response()->json();
    }
}
