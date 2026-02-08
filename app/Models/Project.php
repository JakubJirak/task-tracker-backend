<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'is_completed',
        'completed_at',
        'user_id',
        'tag_id',
        'parent_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class);
    }

    public function subprojects(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Update parent project completion status
     */
    public function updateParentCompletionStatus(): void
    {
        if ($this->parent_id === null) {
            return;
        }

        $parent = $this->parent;
        if ($parent === null) {
            return;
        }

        $isFullyCompleted = $this->checkProjectFullyCompleted($parent);

        if ($isFullyCompleted && ! $parent->is_completed) {
            $parent->is_completed = true;
            $parent->completed_at = now();
            $parent->saveQuietly(); // Use saveQuietly to avoid triggering events recursively
        } elseif (! $isFullyCompleted && $parent->is_completed) {
            $parent->is_completed = false;
            $parent->completed_at = null;
            $parent->saveQuietly();
        }

        // Continue updating parent chain
        if ($parent->parent_id !== null) {
            $parent->updateParentCompletionStatus();
        }
    }

    protected static function booted(): void
    {
        // When a project's is_completed is manually changed, update parent
        self::updated(function (Project $project) {
            if ($project->wasChanged('is_completed') && $project->parent_id !== null) {
                $project->updateParentCompletionStatus();
            }
        });

        // When a project is deleted, update parent completion status
        self::deleted(function (Project $project) {
            if ($project->parent_id !== null) {
                $project->updateParentCompletionStatus();
            }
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
     * Recursively check if a project and all its subprojects are fully completed
     */
    private function checkProjectFullyCompleted(self $project): bool
    {
        // Check if this project has any incomplete tasks
        if ($project->tasks()->where('is_completed', false)->exists()) {
            return false;
        }

        // Check all subprojects recursively
        $subprojects = $project->subprojects()->with('tasks')->get();
        foreach ($subprojects as $subproject) {
            if (! $this->checkProjectFullyCompleted($subproject)) {
                return false;
            }
        }

        return true;
    }
}
