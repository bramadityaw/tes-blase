<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertTrue;

test('show dashboard if user is authenticated', function() {
    $user = User::factory()->create();

    assertTrue($user->is_active);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk();
});

test('login screen can be rendered', function () {
    $response = $this->actingAsGuest()->get(route('login'));

    $response->assertOk();
});

test('redirect to login screen if user is not authenticated', function() {
    $response = $this->get(route('dashboard'));

    $response->assertRedirect(route('login'));
});

test('users can authenticate with username using the login screen', function () {
    $user = User::factory()->create();

    assertTrue($user->is_active);

    $response = $this->post(route('login'), [
        'login' => $user->user_name,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can authenticate with email using the login screen', function () {
    $user = User::factory()->create();

    assertTrue($user->is_active);

    $response = $this->post(route('login'), [
        'login' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    assertTrue($user->is_active);

    $this->post('/login', [
        'login' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can not login if they have been deactivated', function () {
    $user = User::factory()->create(['is_active' => false]);

    assertFalse($user->is_active);

    $request = $this->post('/login', [
        'login' => $user->email,
        'password' => 'wrong-password',
    ]);

    $request->assertSessionHasErrorsIn('login');
});

test('users can logout', function () {
    $user = User::factory()->create();

    assertTrue($user->is_active);

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
