<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
test('mahasiswa dapat login dan masuk ke dashboard mahasiswa', function () {
    $user = User::factory()->create([
        'email' => 'mahasiswa@example.com',
        'password' => 'password',
        'role' => UserRole::Mahasiswa->value,
    ]);

    $this->post(route('login.attempt'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('mahasiswa.dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('admin dapat login dan masuk ke dashboard admin', function () {
    $user = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'password',
        'role' => UserRole::Admin->value,
    ]);

    $this->post(route('login.attempt'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('login ditolak jika kredensial salah', function () {
    $this->post(route('login.attempt'), [
        'email' => 'mahasiswa@example.com',
        'password' => 'pass',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('logout'));

    $this->assertGuest();
});
