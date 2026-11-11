<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the demo lecturers and students.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new \RuntimeException('UserSeeder berisi akun demo dan tidak boleh dijalankan di environment production.');
        }

        $password = Hash::make('password');

        $dosens = [
            ['name' => 'Dr. Budi Santoso, M.Kom', 'email' => 'budi@lms.test'],
            ['name' => 'Siti Aminah, M.T.', 'email' => 'siti@lms.test'],
        ];

        foreach ($dosens as $dosen) {
            User::updateOrCreate(
                ['email' => $dosen['email']],
                [
                    'name' => $dosen['name'],
                    'password' => $password,
                    'role' => UserRole::Dosen->value,
                    'email_verified_at' => now(),
                ]
            );
        }

        $mahasiswas = [
            ['name' => 'Andi Pratama', 'email' => 'andi@lms.test'],
            ['name' => 'Bunga Lestari', 'email' => 'bunga@lms.test'],
            ['name' => 'Citra Dewi', 'email' => 'citra@lms.test'],
            ['name' => 'Dimas Saputra', 'email' => 'dimas@lms.test'],
            ['name' => 'Eka Wulandari', 'email' => 'eka@lms.test'],
        ];

        foreach ($mahasiswas as $mahasiswa) {
            User::updateOrCreate(
                ['email' => $mahasiswa['email']],
                [
                    'name' => $mahasiswa['name'],
                    'password' => $password,
                    'role' => UserRole::Mahasiswa->value,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
