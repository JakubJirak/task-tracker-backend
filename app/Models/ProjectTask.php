<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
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

        // Update project completion status
        $this->updateProjectCompletionStatus();
    }

    public function reopenTask(): void
    {
        $this->is_completed = false;
        $this->completed_at = null;
        $this->save();

        // Update project completion status
        $this->updateProjectCompletionStatus();
    }

    protected static function booted(): void
    {
        // Update project status when a task is created
        self::created(function (ProjectTask $task) {
            $task->updateProjectCompletionStatus();
        });

        // Update project status when a task is updated
        self::updated(function (ProjectTask $task) {
            // Only update if is_completed changed
            if ($task->wasChanged('is_completed')) {
                $task->updateProjectCompletionStatus();
            }
        });

        // Update project status when a task is deleted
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
     * Check and update the parent project's completion status based on task completion
     */
    private function updateProjectCompletionStatus(): void
    {
        // Load the project relation if not already loaded
        if (!$this->relationLoaded('project')) {
            $this->load('project');
        }

        $project = $this->project;

        if ($project === null) {
            return;
        }

        // Check if all tasks in the project and its subprojects are completed
        $isFullyCompleted = $this->checkProjectFullyCompleted($project);

        if ($isFullyCompleted && !$project->is_completed) {
            $project->is_completed = true;
            $project->completed_at = now();
            $project->save();

            // Update parent project if exists
            if ($project->parent_id !== null) {
                $this->updateParentProjectStatus($project->parent);
            }
        } elseif (!$isFullyCompleted && $project->is_completed) {
            $project->is_completed = false;
            $project->completed_at = null;
            $project->save();

            // Update parent project if exists
            if ($project->parent_id !== null) {
                $this->updateParentProjectStatus($project->parent);
            }
        }
    }

    /**
     * Recursively check if a project and all its subprojects are fully completed
     */
    private function checkProjectFullyCompleted(Project $project): bool
    {
        // Check if this project has any incomplete tasks
        if ($project->tasks()->where('is_completed', false)->exists()) {
            return false;
        }

        // Check all subprojects recursively
        $subprojects = $project->subprojects()->with('tasks')->get();
        foreach ($subprojects as $subproject) {
            if (!$this->checkProjectFullyCompleted($subproject)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Update parent project status recursively
     */
    private function updateParentProjectStatus(?Project $project): void
    {
        if ($project === null) {
            return;
        }

        $isFullyCompleted = $this->checkProjectFullyCompleted($project);

        if ($isFullyCompleted && !$project->is_completed) {
            $project->is_completed = true;
            $project->completed_at = now();
            $project->save();
        } elseif (!$isFullyCompleted && $project->is_completed) {
            $project->is_completed = false;
            $project->completed_at = null;
            $project->save();
        }

        // Continue updating parent chain
        if ($project->parent_id !== null) {
            $this->updateParentProjectStatus($project->parent);
        }
    }
}
