<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\EventIndexRequest;
use App\Http\Requests\EventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

final class EventController
{
    public function index(EventIndexRequest $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        if ($user === null) {
            abort(403);
        }

        if ($request->has('event_type')) {
            $events = $user->events()
                ->where('event_type', $request->event_type)
                ->with('tag')
                ->orderBy('due_date', 'desc')
                ->get();

            return EventResource::collection($events);
        }

        return EventResource::collection(
            $user->events()
                ->with('tag')
                ->orderBy('due_date', 'desc')
                ->get()
        );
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
