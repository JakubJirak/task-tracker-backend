<?php

declare(strict_types=1);

use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\Tag;
use App\Models\User;

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->stranger = User::factory()->create();

    $tag = fn (User $user): Tag => Tag::query()->create([
        'name' => 'Tag', 'color' => '#ffffff', 'tags_type' => 'task', 'user_id' => $user->id,
    ]);
    $project = fn (User $user): Project => Project::query()->create([
        'title' => 'Projekt', 'user_id' => $user->id,
    ]);

    $this->ownTag = $tag($this->user);
    $this->foreignTag = $tag($this->stranger);
    $this->ownProject = $project($this->user);
    $this->foreignProject = $project($this->stranger);

    $this->actingAs($this->user);
});

dataset('tagged resources', [
    'task' => ['/api/v1/tasks', ['title' => 'Úkol']],
    'event' => ['/api/v1/events', [
        'title' => 'Událost', 'description' => 'Popis', 'event_type' => 'reminder', 'due_date' => '2027-01-12',
    ]],
    'project' => ['/api/v1/projects', ['title' => 'Projekt']],
]);

test('tag of another user is rejected', function (string $url, array $payload): void {
    $this->postJson($url, [...$payload, 'tag_id' => $this->foreignTag->id])
        ->assertJsonValidationErrorFor('tag_id');
})->with('tagged resources');

test('own tag or no tag is accepted', function (string $url, array $payload): void {
    $this->postJson($url, [...$payload, 'tag_id' => $this->ownTag->id])->assertCreated();
    $this->postJson($url, [...$payload, 'tag_id' => null])->assertCreated();
})->with('tagged resources');

test('project can only be nested under an own project', function (): void {
    $this->postJson('/api/v1/projects', ['title' => 'Podprojekt', 'parent_id' => $this->foreignProject->id])
        ->assertJsonValidationErrorFor('parent_id');

    $this->postJson('/api/v1/projects', ['title' => 'Podprojekt', 'parent_id' => $this->ownProject->id])
        ->assertCreated();

    $this->postJson('/api/v1/projects', ['title' => 'Projekt', 'parent_id' => null])->assertCreated();
});

test('project task cannot be moved to a project of another user', function (): void {
    $task = ProjectTask::query()->create(['title' => 'Úkol', 'project_id' => $this->ownProject->id]);
    $url = "/api/v1/projects/{$this->ownProject->id}/tasks/{$task->id}";

    $this->putJson($url, ['title' => 'Úkol', 'project_id' => $this->foreignProject->id])
        ->assertJsonValidationErrorFor('project_id');
    expect($task->refresh()->project_id)->toBe($this->ownProject->id);

    $this->putJson($url, ['title' => 'Přejmenováno', 'project_id' => $this->ownProject->id])->assertOk();
    expect($task->refresh()->title)->toBe('Přejmenováno');
});
