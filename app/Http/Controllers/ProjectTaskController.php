<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProjectTaskRequest;
use App\Http\Resources\ProjectTaskResource;
use App\Models\Project;
use App\Models\ProjectTask;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

final class ProjectTaskController
{
    public function index(Project $project): AnonymousResourceCollection
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        return ProjectTaskResource::collection($project->tasks()->get());
    }

    public function store(Project $project, ProjectTaskRequest $request): ProjectTaskResource
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        if ($request->project_id !== $project->id) {
            abort(400, 'Id projektu v těle požadavku neodpovídá id projektu v URL.');
        }

        return new ProjectTaskResource(ProjectTask::create($request->validated()));
    }

    public function show(Project $project, ProjectTask $task): ProjectTaskResource
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        return new ProjectTaskResource($task);
    }

    public function update(ProjectTaskRequest $request, Project $project, ProjectTask $task): ProjectTaskResource
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $task->update($request->validated());

        return new ProjectTaskResource($task);
    }

    public function destroy(Project $project, ProjectTask $task): JsonResponse
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $task->delete();

        return response()->json();
    }

    public function completeTask(Project $project, ProjectTask $task): JsonResponse
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $task->completeTask();

        return response()->json();
    }

    public function reopenTask(Project $project, ProjectTask $task): JsonResponse
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $task->reopenTask();

        return response()->json();
    }
}
