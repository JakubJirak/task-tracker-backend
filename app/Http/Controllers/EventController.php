<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

final class EventController
{
    public function index()
    {
        return EventResource::collection(Auth::user()->events()->with('tag')->get());
    }

    public function store(EventRequest $request)
    {
        $event = Event::create([
            ...$request->validated(),
            'user_id' => Auth::id(),
        ]);

        return new EventResource($event->load('tag'));
    }

    public function show(Event $event)
    {
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        return new EventResource($event->load('tag'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $event->update($request->validated());

        return new EventResource($event->load('tag'));
    }

    public function destroy(Event $event)
    {
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }
        $event->delete();

        return response()->json();
    }
}
