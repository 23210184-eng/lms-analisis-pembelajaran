<?php

use App\Models\User;

it('shows an indonesian forbidden page when a user opens the other role dashboard', function (string $role, string $otherRole) {
    $user = User::factory()->{$role}()->create();

    $target = $role === 'dosen' ? route('mahasiswa.dashboard') : route('dosen.dashboard');

    $response = $this->actingAs($user)->get($target);

    $response->assertForbidden();
    $response->assertSee('Halaman ini hanya untuk '.$otherRole);
    $response->assertSee('Kembali ke Dashboard');
})->with([
    'dosen membuka dashboard mahasiswa' => ['dosen', 'mahasiswa'],
    'mahasiswa membuka dashboard dosen' => ['mahasiswa', 'dosen'],
]);
