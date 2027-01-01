<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\User;

beforeEach(function (): void {
    $this->owner = User::factory()->create();
    $this->event = Event::query()->create([
        'title' => 'Zubař',
        'event_type' => 'reminder',
        'due_date' => now()->addDay(),
        'user_id' => $this->owner->id,
    ]);
    $this->payload = [
        'title' => 'Změněno',
        'description' => 'Nový popis',
        'event_type' => 'reminder',
        'due_date' => now()->addDays(2)->toDateString(),
    ];
});

test('user cannot update an event of another user', function (): void {
    $this->actingAs(User::factory()->create())
        ->putJson("/api/v1/events/{$this->event->id}", $this->payload)
        ->assertForbidden();

    expect($this->event->refresh()->title)->toBe('Zubař');
});

test('owner can update their event', function (): void {
    $this->actingAs($this->owner)
        ->putJson("/api/v1/events/{$this->event->id}", $this->payload)
        ->assertOk();

    expect($this->event->refresh()->title)->toBe('Změněno');
});
