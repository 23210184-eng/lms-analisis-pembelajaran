<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

test('reset password link screen can be rendered', function () {
    $response = $this->get('/forgot-password');

    $response->assertStatus(200);
});

test('reset password link can be requested', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class);
});

test('reset password screen can be rendered', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
        $response = $this->get('/reset-password/'.$notification->token);

        $response->assertStatus(200);

        return true;
    });
});

test('password can be reset with valid token', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $response = $this->post('/reset-password', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('login'));

        return true;
    });
});

test('password reset rejects a password shorter than eight characters', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $this->post('/reset-password', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => '1234',
            'password_confirmation' => '1234',
        ])->assertSessionHasErrors([
            'password' => 'Kata sandi minimal 8 karakter.',
        ]);

        return true;
    });
});

test('password reset link requests are rate limited', function () {
    Notification::fake();

    $user = User::factory()->create();

    for ($attempt = 0; $attempt < 6; $attempt++) {
        $this->post('/forgot-password', ['email' => $user->email])->assertRedirect();
    }

    $this->post('/forgot-password', ['email' => $user->email])->assertTooManyRequests();
});

test('password reset submissions are rate limited', function () {
    $user = User::factory()->create();

    $payload = [
        'token' => Password::broker()->createToken($user),
        'email' => $user->email,
        'password' => '1234',
        'password_confirmation' => '1234',
    ];

    for ($attempt = 0; $attempt < 6; $attempt++) {
        $this->post('/reset-password', $payload)->assertRedirect();
    }

    $this->post('/reset-password', $payload)->assertTooManyRequests();
});
