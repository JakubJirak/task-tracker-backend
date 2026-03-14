<?php

declare(strict_types=1);

use App\Models\User;

test('mobile register returns api token', function (): void {
    $response = $this->postJson('/api/mobile/register', [
        'name' => 'Mobile User',
        'email' => 'mobile@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'device_name' => 'android 15',
    ]);

    $response
        ->assertCreated()
        ->assertJsonStructure([
            'token',
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'mobile@example.com',
    ]);
});

test('mobile login returns api token', function (): void {
    User::factory()->create([
        'email' => 'mobile@example.com',
        'password' => 'password',
    ]);

    $response = $this->postJson('/api/mobile/login', [
        'email' => 'mobile@example.com',
        'password' => 'password',
        'device_name' => 'ios 18',
    ]);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'token',
        ]);
});

test('mobile login rejects invalid credentials', function (): void {
    User::factory()->create([
        'email' => 'mobile@example.com',
        'password' => 'password',
    ]);

    $response = $this->postJson('/api/mobile/login', [
        'email' => 'mobile@example.com',
        'password' => 'incorrect-password',
        'device_name' => 'ios 18',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'email',
        ]);
});

test('mobile logout revokes current token', function (): void {
    $user = User::factory()->create();
    $plainTextToken = $user->createToken('android 15')->plainTextToken;

    $response = $this
        ->withHeader('Authorization', 'Bearer '.$plainTextToken)
        ->postJson('/api/mobile/logout');

    $response->assertNoContent();

    expect($user->tokens()->count())->toBe(0);
});
