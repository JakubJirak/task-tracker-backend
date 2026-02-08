<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Project */
final class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'is_completed' => $this->is_completed,
            'completed_at' => $this->completed_at,
            'completion_percentage' => $this->whenLoaded('tasks', function () {
                [$totalTasks, $completedTasks] = $this->countAllTasks($this->resource);

                if ($totalTasks === 0) {
                    return 0;
                }

                return round(($completedTasks / $totalTasks) * 100);
            }),
            'parent_id' => $this->parent_id,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            //            'user_id' => $this->user_id,
            //            'tag_id' => $this->tag_id,

            'tasks' => $this->whenLoaded('tasks', fn () => ProjectTaskResource::collection($this->tasks)),
            'tag' => $this->whenLoaded('tag', fn () => new TagResource($this->tag)),
            'subprojects' => $this->whenLoaded('subprojects', fn () => ProjectResource::collection($this->subprojects)),

        ];
    }

    private function countAllTasks(Project $project): array
    {
        // Count this project's tasks
        $totalTasks = $project->tasks->count();
        $completedTasks = $project->tasks->where('is_completed', true)->count();

        // Add tasks from subprojects if they are loaded
        if ($project->relationLoaded('subprojects')) {
            foreach ($project->subprojects as $subproject) {
                if ($subproject->relationLoaded('tasks')) {
                    [$subTotal, $subCompleted] = $this->countAllTasks($subproject);
                    $totalTasks += $subTotal;
                    $completedTasks += $subCompleted;
                }
            }
        }

        return [$totalTasks, $completedTasks];
    }
}
