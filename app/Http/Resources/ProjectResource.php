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
                // Count tasks in this project
                $totalTasks = $this->tasks->count();
                $completedTasks = $this->tasks->where('is_completed', true)->count();

                // Count tasks in subprojects if loaded
                if ($this->relationLoaded('subprojects')) {
                    foreach ($this->subprojects as $subproject) {
                        if ($subproject->relationLoaded('tasks')) {
                            $totalTasks += $subproject->tasks->count();
                            $completedTasks += $subproject->tasks->where('is_completed', true)->count();

                            // Recursively count nested subprojects
                            if ($subproject->relationLoaded('subprojects')) {
                                $this->countSubprojectTasks($subproject, $totalTasks, $completedTasks);
                            }
                        }
                    }
                }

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

    /**
     * Recursively count tasks from nested subprojects
     */
    private function countSubprojectTasks(Project $project, int &$totalTasks, int &$completedTasks): void
    {
        foreach ($project->subprojects as $subproject) {
            if ($subproject->relationLoaded('tasks')) {
                $totalTasks += $subproject->tasks->count();
                $completedTasks += $subproject->tasks->where('is_completed', true)->count();

                // Continue recursively if there are more nested subprojects
                if ($subproject->relationLoaded('subprojects') && $subproject->subprojects->isNotEmpty()) {
                    $this->countSubprojectTasks($subproject, $totalTasks, $completedTasks);
                }
            }
        }
    }
}
