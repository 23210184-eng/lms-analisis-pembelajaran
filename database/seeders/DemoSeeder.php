<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Material;
use App\Models\QuizAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Buat mahasiswa hanya jika belum tersedia.
        $user = User::firstOrCreate(
            ['email' => 'mhs@test.com'],
            User::factory()->raw([
                'name' => 'Mahasiswa Demo',
                'email' => 'mhs@test.com',
            ])
        );

        // Buat mata kuliah hanya jika belum tersedia.
        $course = Course::firstOrCreate(
            ['code' => 'IF101'],
            ['name' => 'Pemrograman Web']
        );

        // Hindari relasi enrollment duplikat.
        $user->courses()->syncWithoutDetaching([$course->id]);

        $scores = [85, 70, 50, 60];
        $titles = [
            'HTML & CSS',
            'PHP Dasar',
            'Laravel Dasar',
            'Database MySQL',
        ];

        $materialIds = [];

        foreach ($titles as $i => $title) {
            $topic = Topic::firstOrCreate(
                [
                    'course_id' => $course->id,
                    'title' => $title,
                ],
                [
                    'order' => $i + 1,
                ]
            );

            foreach ([1, 2] as $n) {
                $material = Material::firstOrCreate(
                    [
                        'topic_id' => $topic->id,
                        'title' => "$title - Bagian $n",
                    ],
                    [
                        'type' => 'teks',
                        'content' => "Selamat datang di materi $title, bagian $n.\n\nBagian ini membahas konsep dasar $title. Pelajari penjelasan berikut dengan tenang, catat hal-hal yang belum dipahami, lalu tandai materi ini sebagai selesai jika sudah paham.\n\nDi aplikasi sebenarnya, isi materi dapat berupa teks, PDF, atau video.",
                    ]
                );

                $materialIds[] = $material->id;
            }

            // Satu nilai demo per mahasiswa dan topik.
            QuizAttempt::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'topic_id' => $topic->id,
                ],
                [
                    'score' => $scores[$i],
                ]
            );
        }

        // Tandai 3 dari 8 materi sebagai selesai.
        foreach (array_slice($materialIds, 0, 3) as $id) {
            DB::table('material_progress')->updateOrInsert(
                [
                    'user_id' => $user->id,
                    'material_id' => $id,
                ],
                [
                    'updated_at' => now(),
                ]
            );
        }

        // Tugas demo.
        Assignment::firstOrCreate(
            [
                'course_id' => $course->id,
                'title' => 'Tugas 1: Halaman Statis',
            ],
            [
                'due_date' => now()->addDays(2),
            ]
        );

        Assignment::firstOrCreate(
            [
                'course_id' => $course->id,
                'title' => 'Tugas 2: CRUD Sederhana',
            ],
            [
                'due_date' => now()->addDays(6),
            ]
        );

        // Seeder lanjutan.
        $this->call([
            QuestionSeeder::class,
            ActivitySeeder::class,
        ]);

        $this->call(LecturerSeeder::class);
        $this->call(ClassActivitySeeder::class);
        $this->call(ItemAnalysisSeeder::class);
    }
}
