<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Project;
use DB;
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
            'completion_percentage' => $this->calculateCompletionPercentage(),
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
     * Calculate completion percentage using database queries (doesn't require loaded relationships)
     */
    private function calculateCompletionPercentage(): int
    {
        [$totalTasks, $completedTasks] = $this->countAllTasksRecursively($this->resource->id);

        if ($totalTasks === 0) {
            return 0;
        }

        return (int) round(($completedTasks / $totalTasks) * 100);
    }

    /**
     * Recursively count all tasks in this project and subprojects using database queries
     */
    private function countAllTasksRecursively(int $projectId): array
    {
        $totalTasks = 0;
        $completedTasks = 0;

        // Get all descendant project IDs (including this project)
        $projectIds = $this->getAllDescendantProjectIds($projectId);
        $projectIds[] = $projectId; // Include the current project

        // Count tasks for all projects in one query
        $taskCounts = DB::table('project_tasks')
            ->whereIn('project_id', $projectIds)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN is_completed = true THEN 1 ELSE 0 END) as completed
            ')
            ->first();

        $totalTasks = $taskCounts->total ?? 0;
        $completedTasks = $taskCounts->completed ?? 0;

        return [(int) $totalTasks, (int) $completedTasks];
    }

    /**
     * Get all descendant project IDs recursively
     */
    private function getAllDescendantProjectIds(int $projectId): array
    {
        $descendants = [];
        $children = DB::table('projects')
            ->where('parent_id', $projectId)
            ->pluck('id')
            ->toArray();

        foreach ($children as $childId) {
            $descendants[] = $childId;
            $descendants = array_merge($descendants, $this->getAllDescendantProjectIds($childId));
        }

        return $descendants;
    }
}
