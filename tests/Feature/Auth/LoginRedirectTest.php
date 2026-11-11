<?php

use App\Models\User;

test('mahasiswa login ignores an intended url from the lecturer area', function () {
    $user = User::factory()->mahasiswa()->create();

    $response = $this->withSession(['url.intended' => route('dosen.grades.index')])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $response->assertSessionHas('status', 'Anda masuk sebagai Mahasiswa');
    expect(session('url.intended'))->toBeNull();

    $this->get(route('dashboard'))->assertRedirect(route('mahasiswa.dashboard'));

    $this->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Anda masuk sebagai Mahasiswa');
});

test('dosen login ignores an intended url from the student area', function () {
    $user = User::factory()->dosen()->create();

    $response = $this->withSession(['url.intended' => route('mahasiswa.analysis')])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $response->assertSessionHas('status', 'Anda masuk sebagai Dosen');

    $this->get(route('dashboard'))->assertRedirect(route('dosen.dashboard'));

    $this->get(route('dosen.dashboard'))
        ->assertOk()
        ->assertSee('Anda masuk sebagai Dosen');
});

test('login honors an intended url from the user own area', function () {
    $user = User::factory()->dosen()->create();

    $response = $this->withSession(['url.intended' => route('dosen.grades.index')])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

    $response->assertRedirect(route('dosen.grades.index'));
    $response->assertSessionMissing('status');
});

test('authenticated users visiting login or register are redirected to the dashboard', function (string $role) {
    $user = User::factory()->{$role}()->create();

    $this->actingAs($user)->get('/login')->assertRedirect(route('dashboard'));
    $this->actingAs($user)->get('/register')->assertRedirect(route('dashboard'));
})->with(['mahasiswa', 'dosen']);
