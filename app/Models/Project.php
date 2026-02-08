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

    protected static function booted(): void
    {
        // Set/clear completed_at when is_completed changes
        static::saving(function (Project $project) {
            if ($project->isDirty('is_completed')) {
                if ($project->is_completed && $project->completed_at === null) {
                    $project->completed_at = now();
                } elseif (!$project->is_completed) {
                    $project->completed_at = null;
                }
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
}
