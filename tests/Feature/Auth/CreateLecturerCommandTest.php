<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;

test('lms:create-lecturer creates a dosen account with the given password', function () {
    Event::fake(Registered::class);

    $this->artisan('lms:create-lecturer', [
        'name' => 'Dr. Rina Kartika',
        'email' => 'rina.kartika@lms.test',
    ])
        ->expectsQuestion('Password akun dosen (kosongkan untuk membuat otomatis)', 'password-dosen-rahasia')
        ->assertSuccessful();

    $user = User::where('email', 'rina.kartika@lms.test')->firstOrFail();

    expect($user->isDosen())->toBeTrue()
        ->and(Hash::check('password-dosen-rahasia', $user->password))->toBeTrue()
        ->and($user->hasVerifiedEmail())->toBeFalse();

    Event::assertDispatched(Registered::class);
});

test('lms:create-lecturer generates a random password when the prompt is left empty', function () {
    Event::fake(Registered::class);

    $this->artisan('lms:create-lecturer', [
        'name' => 'Dr. Anton Wijaya',
        'email' => 'anton.wijaya@lms.test',
    ])
        ->expectsQuestion('Password akun dosen (kosongkan untuk membuat otomatis)', '')
        ->expectsOutputToContain('Password akun:')
        ->assertSuccessful();

    $user = User::where('email', 'anton.wijaya@lms.test')->firstOrFail();

    expect($user->isDosen())->toBeTrue()
        ->and(Hash::check('', $user->password))->toBeFalse()
        ->and($user->hasVerifiedEmail())->toBeFalse();
});

test('lms:create-lecturer refuses an email that is already registered', function () {
    $existing = User::factory()->mahasiswa()->create(['email' => 'sudah.ada@lms.test']);

    $this->artisan('lms:create-lecturer', [
        'name' => 'Dr. Duplikat',
        'email' => 'sudah.ada@lms.test',
    ])
        ->expectsOutputToContain('sudah terdaftar')
        ->assertFailed();

    expect(User::where('email', 'sudah.ada@lms.test')->count())->toBe(1)
        ->and($existing->fresh()->isMahasiswa())->toBeTrue();
});
