<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new \RuntimeException('DatabaseSeeder berisi data demo dan tidak boleh dijalankan di environment production.');
        }

        $this->call([
            UserSeeder::class,
            CourseSeeder::class,
            CompetencySeeder::class,
            MaterialSeeder::class,
            QuizSeeder::class,
            EnrollmentSeeder::class,
            QuizAttemptSeeder::class,
        ]);
    }
}
