<?php

use App\Models\User;

test('public registration ignores a manually sent role field', function () {
    $this->post('/register', [
        'name' => 'Pengguna Baru',
        'email' => 'nakal@lms.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'dosen',
    ])->assertRedirect(route('dashboard', absolute: false));

    expect(User::where('email', 'nakal@lms.test')->value('role'))->toBe('mahasiswa');
});

test('public registration ignores a manually sent role field even when an invite code is configured', function () {
    config(['lms.lecturer_invite_code' => 'kode-undangan-uji']);

    $this->post('/register', [
        'name' => 'Pengguna Baru',
        'email' => 'biasa@lms.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'dosen',
    ])->assertRedirect(route('dashboard', absolute: false));

    expect(User::where('email', 'biasa@lms.test')->value('role'))->toBe('mahasiswa');
});

test('registration with a wrong invite code fails without creating an account', function () {
    config(['lms.lecturer_invite_code' => 'kode-undangan-uji']);

    $this->post('/register', [
        'name' => 'Dosen Palsu',
        'email' => 'dosen.palsu@lms.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'lecturer_invite_code' => 'kode-undangan-salah',
    ])->assertSessionHasErrors([
        'lecturer_invite_code' => 'Kode undangan dosen tidak valid.',
    ]);

    $this->assertGuest();
    expect(User::where('email', 'dosen.palsu@lms.test')->exists())->toBeFalse();
});

test('registration with an empty invite code creates a mahasiswa', function () {
    config(['lms.lecturer_invite_code' => 'kode-undangan-uji']);

    $this->post('/register', [
        'name' => 'Mahasiswa Baru',
        'email' => 'kosong.kode@lms.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'lecturer_invite_code' => '',
    ])->assertRedirect(route('dashboard', absolute: false));

    expect(User::where('email', 'kosong.kode@lms.test')->value('role'))->toBe('mahasiswa');
});

test('lecturer registration is fully disabled when no invite code is configured', function () {
    $this->post('/register', [
        'name' => 'Dosen Usaha',
        'email' => 'dosen.usaha@lms.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'lecturer_invite_code' => 'kode-apa-pun',
    ])->assertSessionHasErrors([
        'lecturer_invite_code' => 'Kode undangan dosen tidak valid.',
    ]);

    $this->assertGuest();
    expect(User::where('email', 'dosen.usaha@lms.test')->exists())->toBeFalse();
});
