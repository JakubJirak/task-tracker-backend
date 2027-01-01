<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\EventIndexRequest;
use App\Http\Requests\EventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

final class EventController
{
    public function index(EventIndexRequest $request): AnonymousResourceCollection|JsonResponse
    {
        $user = Auth::user();
        if ($user === null) {
            abort(403);
        }

        $eventType = $request->validated()['event_type'] ?? null;

        if ($eventType !== null) {
            /** @var Collection<int, Event> $events */
            $events = $user->events()
                ->where('event_type', $eventType)
                ->with('tag')
                ->orderBy('due_date', 'desc')
                ->get();

            $now = now();
            $startOfToday = $now->copy()->startOfDay();
            $endOfToday = $now->copy()->endOfDay();
            $endOfWeek = $now->copy()->endOfWeek();
            $endOfNextWeek = $now->copy()->addWeek()->endOfWeek();

            $before = EventResource::collection(
                $events->filter(fn (Event $event) => $event->due_date < $startOfToday)
            );

            $today = EventResource::collection(
                $events->filter(fn (Event $event) => $event->due_date >= $startOfToday && $event->due_date <= $endOfToday)
            );

            $thisWeek = EventResource::collection(
                $events->filter(fn (Event $event) => $event->due_date > $endOfToday && $event->due_date <= $endOfWeek)
            );

            $nextWeek = EventResource::collection(
                $events->filter(fn (Event $event) => $event->due_date > $endOfWeek && $event->due_date <= $endOfNextWeek)
            );

            $later = EventResource::collection(
                $events->filter(fn (Event $event) => $event->due_date > $endOfNextWeek)
            );

            return response()->json([
                'before' => $before,
                'today' => $today,
                'thisWeek' => $thisWeek,
                'nextWeek' => $nextWeek,
                'later' => $later,
            ]);
        }

        return EventResource::collection(
            $user->events()
                ->with('tag')
                ->orderBy('due_date', 'desc')
                ->get()
        );
    }

    public function store(EventRequest $request): EventResource
    {
        $event = Event::create([
            ...$request->validated(),
            'user_id' => Auth::id(),
        ]);

        return new EventResource($event->load('tag'));
    }

    public function show(Event $event): EventResource
    {
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        return new EventResource($event->load('tag'));
    }

    public function update(EventRequest $request, Event $event): EventResource
    {
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        $event->update($request->validated());

        return new EventResource($event->load('tag'));
    }

    public function destroy(Event $event): JsonResponse
    {
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }
        $event->delete();

        return response()->json();
    }
}
