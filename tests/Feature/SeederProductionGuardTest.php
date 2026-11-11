<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UserSeeder;

it('rejects demo seeders in production before creating accounts', function () {
    $this->app['env'] = 'production';

    expect(fn () => app(DatabaseSeeder::class)->run())
        ->toThrow(RuntimeException::class, 'DatabaseSeeder berisi data demo dan tidak boleh dijalankan di environment production.');
    expect(User::count())->toBe(0);

    expect(fn () => app(UserSeeder::class)->run())
        ->toThrow(RuntimeException::class, 'UserSeeder berisi akun demo dan tidak boleh dijalankan di environment production.');
    expect(User::count())->toBe(0);
});
