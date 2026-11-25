<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('password can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
});

test('correct password must be provided to update password', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('updatePassword', 'current_password')
        ->assertRedirect('/profile');
});

test('password update rejects a new password shorter than eight characters', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'password',
            'password' => '1234',
            'password_confirmation' => '1234',
        ]);

    $response
        ->assertSessionHasErrorsIn('updatePassword', [
            'password' => 'Kata sandi baru minimal 8 karakter.',
        ])
        ->assertRedirect('/profile');

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});

test('password update attempts are rate limited', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $payload = [
        'current_password' => 'password',
        'password' => '1234',
        'password_confirmation' => '1234',
    ];

    for ($attempt = 0; $attempt < 6; $attempt++) {
        $this->from('/profile')->put('/password', $payload)->assertRedirect('/profile');
    }

    $this->from('/profile')->put('/password', $payload)->assertTooManyRequests();
});
