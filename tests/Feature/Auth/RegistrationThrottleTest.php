<?php

use App\Models\User;

test('registration is limited to five attempts per minute', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post('/register', [])->assertRedirect();
    }

    $this->post('/register', [])
        ->assertStatus(429)
        ->assertSee('Terlalu banyak percobaan pendaftaran. Silakan coba lagi dalam satu menit.');

    expect(User::count())->toBe(0);
});
