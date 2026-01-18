<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'event_type',
        'due_date',
        'user_id',
        'tag_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }

    protected function casts(): array
    {
        return [
            'due_date' => 'timestamp',
        ];
    }
}
