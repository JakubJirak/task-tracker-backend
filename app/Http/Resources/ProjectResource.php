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
            'parent_id' => $this->parent_id,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            //            'user_id' => $this->user_id,
            //            'tag_id' => $this->tag_id,

            'tasks' => $this->whenLoaded('tasks', fn () => ProjectTaskResource::collection($this->tasks)),
            'tag' => $this->whenLoaded('tag', fn () => new TagResource($this->tag)),
        ];
    }
}
