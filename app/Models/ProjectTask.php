<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property bool $is_completed
 * @property CarbonImmutable|null $due_date
 * @property CarbonImmutable|null $completed_at
 * @property int $user_id
 * @property int|null $tag_id
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 */
final class ProjectTask extends Model
{
    protected $fillable = [
        'title',
        'description',
        'is_completed',
        'completed_at',
        'project_id',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function completeTask(): void
    {
        $this->is_completed = true;
        $this->completed_at = now();
        $this->save();
    }

    public function reopenTask(): void
    {
        $this->is_completed = false;
        $this->completed_at = null;
        $this->save();
    }

    protected static function booted(): void
    {
        // Update project status when task is created, updated, or deleted
        self::created(function (ProjectTask $task) {
            $task->updateProjectCompletionStatus();
        });

        self::updated(function (ProjectTask $task) {
            if ($task->wasChanged('is_completed')) {
                $task->updateProjectCompletionStatus();
            }
        });

        self::deleted(function (ProjectTask $task) {
            $task->updateProjectCompletionStatus();
        });
    }

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'completed_at' => 'timestamp',
        ];
    }

    /**
     * Update project's is_completed status based on completion percentage
     */
    private function updateProjectCompletionStatus(): void
    {
        if (! $this->relationLoaded('project')) {
            $this->load('project');
        }

        $project = $this->project;
        if ($project === null) {
            return;
        }

        // Update this project
        $this->updateSingleProject($project);

        // Update all parent projects up the chain
        $currentProject = $project;
        while ($currentProject->parent_id !== null) {
            $parent = $currentProject->parent;
            if ($parent === null) {
                break;
            }
            $this->updateSingleProject($parent);
            $currentProject = $parent;
        }
    }

    /**
     * Update a single project's completion status
     */
    private function updateSingleProject(Project $project): void
    {
        // Count all tasks in this project and its subprojects
        $projectIds = $this->getAllProjectIds($project->id);

        $taskCounts = DB::table('project_tasks')
            ->whereIn('project_id', $projectIds)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN is_completed = true THEN 1 ELSE 0 END) as completed
            ')
            ->first();

        $totalTasks = $taskCounts->total ?? 0;
        $completedTasks = $taskCounts->completed ?? 0;

        // Determine if project should be marked as completed
        $shouldBeCompleted = $totalTasks > 0 && $totalTasks === $completedTasks;

        if ($shouldBeCompleted && ! $project->is_completed) {
            $project->is_completed = true;
            $project->completed_at = now();
            $project->save();
        } elseif (! $shouldBeCompleted && $project->is_completed) {
            $project->is_completed = false;
            $project->completed_at = null;
            $project->save();
        }
    }

    /**
     * Get all project IDs including this project and all its subprojects
     */
    private function getAllProjectIds(int $projectId): array
    {
        $projectIds = [$projectId];

        $children = DB::table('projects')
            ->where('parent_id', $projectId)
            ->pluck('id')
            ->toArray();

        foreach ($children as $childId) {
            $projectIds = array_merge($projectIds, $this->getAllProjectIds($childId));
        }

        return $projectIds;
    }
}
