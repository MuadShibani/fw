<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function makeUserForAdminAccess(string $role = 'admin'): User
{
    return User::create([
        'name' => fake()->name(),
        'username' => fake()->unique()->userName(),
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('secret-password'),
        'role' => $role,
    ]);
}

test('admin pages redirect guests to login', function () {
    $this->get('/admin/dashboard')
        ->assertRedirect('/admin/login');
});

test('web admin login rejects non admin users', function () {
    $user = makeUserForAdminAccess('editor');

    $this->post('/admin/login', [
        'username' => $user->username,
        'password' => 'secret-password',
    ])->assertSessionHasErrors('username');

    $this->assertFalse(session()->has('admin_authenticated'));
});

test('web admin login accepts admin users and regenerates session', function () {
    $user = makeUserForAdminAccess();

    $this->post('/admin/login', [
        'username' => $user->username,
        'password' => 'secret-password',
    ])->assertRedirect('/admin/dashboard');

    $this->assertTrue(session('admin_authenticated'));
    $this->assertSame($user->id, session('admin_user_id'));
});

test('api admin login rejects non admin users', function () {
    $user = makeUserForAdminAccess('editor');

    $this->postJson('/api/auth/login', [
        'username' => $user->username,
        'password' => 'secret-password',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors('username');
});

test('api admin routes reject authenticated non admin users', function () {
    $user = makeUserForAdminAccess('editor');
    Sanctum::actingAs($user);

    $this->getJson('/api/dashboard')
        ->assertForbidden();
});
