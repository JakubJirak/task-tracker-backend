<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TagRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;

final class TagController
{
    public function index()
    {
        return TagResource::collection(Auth::user()->tags());
    }

    public function store(TagRequest $request)
    {
        return new TagResource(Tag::create($request->validated()));
    }

    public function show(Tag $tag)
    {
        if ($tag->user_id !== Auth::id()) {
            abort(403);
        }
        return new TagResource($tag);
    }

    public function update(TagRequest $request, Tag $tag)
    {
        if ($tag->user_id !== Auth::id()) {
            abort(403);
        }
        $tag->update($request->validated());

        return new TagResource($tag);
    }

    public function destroy(Tag $tag)
    {
        if ($tag->user_id !== Auth::id()) {
            abort(403);
        }
        $tag->delete();

        return response()->json();
    }
}
