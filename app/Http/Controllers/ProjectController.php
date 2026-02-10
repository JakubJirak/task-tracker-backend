<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

final class ProjectController
{
    public function index(): JsonResponse
    {
        $user = Auth::user();
        if ($user === null) {
            abort(403);
        }

        $projects = $user->projects()
            ->where('parent_id', null)
            ->with('tag', 'tasks')
            ->get();

        $completed = $projects->where('is_completed', true)->values();
        $uncompleted = $projects->where('is_completed', false)->values();

        return response()->json([
            'completed' => ProjectResource::collection($completed),
            'uncompleted' => ProjectResource::collection($uncompleted),
        ]);
    }


    public function store(ProjectRequest $request): ProjectResource
    {
        $project = Project::create([
            ...$request->validated(),
            'user_id' => Auth::id(),
        ]);

        return new ProjectResource($project->load('tag', 'subprojects.tasks', 'subprojects.tag'));
    }

    public function show(Project $project): ProjectResource
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        return new ProjectResource($project->load('tag', 'tasks', 'subprojects.tasks', 'subprojects.tag'));
    }

    public function update(ProjectRequest $request, Project $project): ProjectResource
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $project->update($request->validated());

        return new ProjectResource($project->load('tag'));
    }

    public function destroy(Project $project): JsonResponse
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $project->delete();

        return response()->json();
    }

    public function breadcrumb(Project $project): JsonResponse
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $breadcrumbs = [];
        $currentProject = $project->load('parent');

        // Build breadcrumb trail from current project to root
        while ($currentProject !== null) {
            array_unshift($breadcrumbs, [
                'id' => $currentProject->id,
                'title' => $currentProject->title,
            ]);

            // Move to parent
            $currentProject = $currentProject->parent?->load('parent');
        }

        return response()->json($breadcrumbs);
    }

    public function completeProject(Project $project): JsonResponse
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $project->completeProject();

        return response()->json();
    }

    public function reopenProject(Project $project): JsonResponse
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $project->reopenProject();

        return response()->json();
    }
}
