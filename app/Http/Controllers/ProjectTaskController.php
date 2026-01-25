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
        if ($request->project_id !== $project->id) {
            abort(400, 'Id projektu v těle požadavku neodpovídá id projektu v URL.');
        }

        return new ProjectTaskResource(ProjectTask::create($request->validated()));
    }

    public function show(Project $project, ProjectTask $projectTask): ProjectTaskResource
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        return new ProjectTaskResource($projectTask);
    }

    public function update(ProjectTaskRequest $request, ProjectTask $projectTask): ProjectTaskResource
    {
        $projectTask->update($request->validated());

        return new ProjectTaskResource($projectTask);
    }

    public function destroy(Project $project, ProjectTask $projectTask): JsonResponse
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $projectTask->delete();

        return response()->json();
    }
}
