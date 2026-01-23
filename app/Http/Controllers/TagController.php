<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TagIndexRequest;
use App\Http\Requests\TagRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

final class TagController
{
    public function index(TagIndexRequest $request): JsonResponse|AnonymousResourceCollection
    {
        $user = Auth::user();
        if ($user === null) {
            abort(403);
        }

        if ($request->has('tags_type')) {
            $tags = $user->tags()->where('tags_type', $request->tags_type)->get();

            return TagResource::collection($tags);
        }

        $tags = $user->tags()->get()->groupBy('tags_type');

        return response()->json([
            'project' => TagResource::collection($tags->get('project', collect()))->resolve(),
            'reminder' => TagResource::collection($tags->get('reminder', collect()))->resolve(),
            'school' => TagResource::collection($tags->get('school', collect()))->resolve(),
            'task' => TagResource::collection($tags->get('task', collect()))->resolve(),
        ]);
    }

    public function store(TagRequest $request): TagResource
    {
        return new TagResource(Tag::create([
            ...$request->validated(),
            'user_id' => Auth::id(),
        ]));
    }

    public function show(Tag $tag): TagResource
    {
        if ($tag->user_id !== Auth::id()) {
            abort(403);
        }

        return new TagResource($tag);
    }

    public function update(TagRequest $request, Tag $tag): TagResource
    {
        if ($tag->user_id !== Auth::id()) {
            abort(403);
        }
        $tag->update($request->validated());

        return new TagResource($tag);
    }

    public function destroy(Tag $tag): JsonResponse
    {
        if ($tag->user_id !== Auth::id()) {
            abort(403);
        }

        // Check if tag is being used in any events, tasks, or projects
        $isUsed = $tag->events()->exists()
            || $tag->tasks()->exists()
            || $tag->projects()->exists();

        if ($isUsed) {
            return response()->json([
                'message' => 'Tag nelze smazat, protože je používán.',
            ], 422);
        }

        $tag->delete();

        return response()->json();
    }
}
