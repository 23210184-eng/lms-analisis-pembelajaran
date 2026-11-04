<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Seed courses owned by the demo lecturers.
     */
    public function run(): void
    {
        $budi = User::where('email', 'budi@lms.test')->firstOrFail();
        $siti = User::where('email', 'siti@lms.test')->firstOrFail();

        $courses = [
            [
                'lecturer_id' => $budi->id,
                'name' => 'Pemrograman Web',
                'code' => 'PW101',
                'description' => 'Dasar-dasar membangun aplikasi web modern menggunakan HTML, CSS, JavaScript, PHP, dan Laravel.',
            ],
            [
                'lecturer_id' => $budi->id,
                'name' => 'Basis Data',
                'code' => 'BD201',
                'description' => 'Perancangan basis data relasional, ERD, normalisasi, dan penulisan query SQL.',
            ],
            [
                'lecturer_id' => $siti->id,
                'name' => 'Struktur Data',
                'code' => 'SD301',
                'description' => 'Konsep struktur data dasar meliputi array, linked list, stack, queue, serta algoritma sorting dan searching.',
            ],
            [
                'lecturer_id' => $siti->id,
                'name' => 'Jaringan Komputer',
                'code' => 'JK401',
                'description' => 'Model OSI, pengalamatan IP, subnetting, routing, dan switching pada jaringan komputer.',
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}
