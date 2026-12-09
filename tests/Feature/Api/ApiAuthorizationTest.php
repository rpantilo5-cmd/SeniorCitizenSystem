<?php

use App\Models\User;

test('valid credentials return a bearer token that can access protected API routes', function () {
    $user = User::factory()->create(['role' => 'resident']);

    $response = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertOk()
        ->assertJsonPath('user.role', 'resident')
        ->assertJsonPath('token_type', 'Bearer');

    $this->withToken($response->json('token'))
        ->getJson('/api/resident/dashboard')
        ->assertOk()
        ->assertJsonPath('data.email', $user->email);
});

test('invalid API login credentials are rejected', function () {
    $this->postJson('/api/login', [
        'email' => 'missing@example.com',
        'password' => 'incorrect',
    ])->assertUnauthorized()
        ->assertJsonPath('message', 'The provided credentials are incorrect.');
});

test('admin tokens can access only admin API routes', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $token = $admin->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/admin/dashboard')
        ->assertOk()
        ->assertJsonStructure(['message', 'data' => [
            'total_seniors',
            'pending_requests',
            'benefits_distributed',
        ]]);

    $this->withToken($token)
        ->getJson('/api/resident/dashboard')
        ->assertForbidden();

    $this->withToken($token)
        ->getJson('/api/profile')
        ->assertOk()
        ->assertJsonPath('data.role', 'admin');
});

test('resident tokens can access only resident API routes', function () {
    $resident = User::factory()->create(['role' => 'resident']);
    $token = $resident->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/resident/dashboard')
        ->assertOk()
        ->assertJsonPath('data.role', 'resident');

    $this->withToken($token)
        ->getJson('/api/admin/dashboard')
        ->assertForbidden();

    $this->withToken($token)
        ->getJson('/api/profile')
        ->assertOk()
        ->assertJsonPath('data.email', $resident->email);
});

test('protected API routes return JSON unauthorized without a bearer token', function () {
    $this->getJson('/api/admin/dashboard')
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Unauthenticated.');
});
