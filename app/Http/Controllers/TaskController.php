<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

final class TaskController
{
    public function index()
    {
        return TaskResource::collection(Auth::user()->tasks()->with('tag'));
    }

    public function store(TaskRequest $request)
    {
        return new TaskResource(Task::create($request->validated())->load('tag'));
    }

    public function show(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        return new TaskResource($task)->load('tag');
    }

    public function update(TaskRequest $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        $task->update($request->validated());

        return new TaskResource($task)->load('tag');
    }

    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->delete();

        return response()->json();
    }
}
