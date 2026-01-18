<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProjectTaskRequest;
use App\Http\Resources\ProjectTaskResource;
use App\Models\ProjectTask;

final class ProjectTaskController
{
    public function index()
    {
        return ProjectTaskResource::collection(ProjectTask::all());
    }

    public function store(ProjectTaskRequest $request)
    {
        return new ProjectTaskResource(ProjectTask::create($request->validated()));
    }

    public function show(ProjectTask $projectTask)
    {
        return new ProjectTaskResource($projectTask);
    }

    public function update(ProjectTaskRequest $request, ProjectTask $projectTask)
    {
        $projectTask->update($request->validated());

        return new ProjectTaskResource($projectTask);
    }

    public function destroy(ProjectTask $projectTask)
    {
        $projectTask->delete();

        return response()->json();
    }
}
