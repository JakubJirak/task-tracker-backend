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

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'completed_at' => 'timestamp',
        ];
    }
}
