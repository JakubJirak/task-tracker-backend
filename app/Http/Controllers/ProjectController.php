<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

final class ProjectController
{
    public function index()
    {
        return ProjectResource::collection(Auth::user()->projects()->with('tag')->with('tasks')->get());
    }

    public function store(ProjectRequest $request)
    {
        return new ProjectResource(Project::create($request->validated())->load('tag')->get());
    }

    public function show(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        return new ProjectResource($project)->load('tag');
    }

    public function update(ProjectRequest $request, Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $project->update($request->validated());

        return new ProjectResource($project)->load('tag');
    }

    public function destroy(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $project->delete();

        return response()->json();
    }
}
