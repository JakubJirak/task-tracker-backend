<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProjectTaskRequest;
use App\Http\Resources\ProjectTaskResource;
use App\Models\Project;
use App\Models\ProjectTask;
use Illuminate\Support\Facades\Auth;

final class ProjectTaskController
{
    public function index(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        return ProjectTaskResource::collection($project->tasks()->get());
    }

    public function store(ProjectTaskRequest $request)
    {
        return new ProjectTaskResource(ProjectTask::create($request->validated()));
    }

    public function show(Project $project, ProjectTask $projectTask)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        return new ProjectTaskResource($projectTask);
    }

    public function update(ProjectTaskRequest $request, ProjectTask $projectTask)
    {
        $projectTask->update($request->validated());

        return new ProjectTaskResource($projectTask);
    }

    public function destroy(Project $project, ProjectTask $projectTask)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $projectTask->delete();

        return response()->json();
    }
}
