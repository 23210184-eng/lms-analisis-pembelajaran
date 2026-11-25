<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
    expect(User::where('email', 'test@example.com')->value('role'))->toBe('mahasiswa');
});

test('users can register as dosen', function () {
    config(['lms.lecturer_invite_code' => 'kode-undangan-uji']);

    $this->post('/register', [
        'name' => 'Test Dosen',
        'email' => 'dosen@example.com',
        'password' => 'katasandi-dosen',
        'password_confirmation' => 'katasandi-dosen',
        'lecturer_invite_code' => 'kode-undangan-uji',
    ]);

    $this->assertAuthenticated();
    expect(User::where('email', 'dosen@example.com')->value('role'))->toBe('dosen');
});

test('registration rejects a password shorter than eight characters', function () {
    $this->post('/register', [
        'name' => 'Pengguna Lemah',
        'email' => 'lemah@example.com',
        'password' => '1234',
        'password_confirmation' => '1234',
    ])->assertSessionHasErrors([
        'password' => 'Kata sandi minimal 8 karakter.',
    ]);

    $this->assertGuest();
    expect(User::where('email', 'lemah@example.com')->exists())->toBeFalse();
});
