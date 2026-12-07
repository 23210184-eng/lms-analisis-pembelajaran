<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Material;
use App\Models\QuizAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LecturerSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = User::factory()->create([
            'name'  => 'Dr. Rina Kusuma',
            'email' => 'dosen@test.com',
            'role'  => 'dosen',
        ]);

        // Kelas pertama (dibuat DemoSeeder) diampu dosen ini
        $web = Course::where('code', 'IF101')->first();
        $web?->update(['lecturer_id' => $dosen->id]);

        // Kelas kedua
        $algo = Course::create([
            'code'        => 'IF102',
            'name'        => 'Algoritma dan Struktur Data',
            'lecturer_id' => $dosen->id,
        ]);

        foreach (['Array dan Linked List', 'Stack dan Queue', 'Pohon dan Graf'] as $i => $title) {
            $topic = Topic::create([
                'course_id' => $algo->id,
                'title'     => $title,
                'order'     => $i + 1,
            ]);

            foreach ([1, 2] as $n) {
                Material::create([
                    'topic_id' => $topic->id,
                    'title'    => "$title - Bagian $n",
                    'type'     => 'teks',
                    'content'  => "Materi $title, bagian $n.\n\nIsi materi ini hanya contoh untuk keperluan demo.",
                ]);
            }
        }

        // [nama, email, nilai IF101, materi selesai IF101, nilai IF102, materi selesai IF102, hari tidak aktif]
        $students = [
            ['Andi Pratama',     'andi@test.com',  [90, 85, 80, 88], 8, [85, 90, 88], 6, 0],
            ['Budi Santoso',     'budi@test.com',  [75, 70, 78, 72], 6, [70, 65, 72], 4, 2],
            ['Citra Dewi',       'citra@test.com', [55, 45, 50, 40], 2, null,         0, 9],
            ['Dewi Lestari',     'dewi@test.com',  [80, 70, 65, 60], 4, [60, 55, 70], 2, 3],
            ['Eko Wijaya',       'eko@test.com',   [45, 50, 40, 35], 1, [40, 35, 50], 1, 12],
            ['Fitri Handayani',  'fitri@test.com', [95, 90, 92, 85], 7, [92, 95, 90], 6, 1],
            ['Gilang Ramadhan',  'gilang@test.com', [65, 60, 55, 50], 3, null,        0, 5],
            ['Hana Safitri',     'hana@test.com',  null,             0, [55, 50, 45], 1, 8],
        ];

        foreach ($students as [$name, $email, $webScores, $webDone, $algoScores, $algoDone, $inactiveDays]) {
            $student = User::factory()->create(['name' => $name, 'email' => $email]);

            if ($web && $webScores) {
                $this->enroll($student, $web, $webScores, $webDone);
            }

            if ($algoScores) {
                $this->enroll($student, $algo, $algoScores, $algoDone);
            }

            $lastSeen = now()->subDays($inactiveDays)->setTime(20, 15);
            $lastSeen = $lastSeen->isFuture() ? now() : $lastSeen;
            ActivityLog::create([
                'user_id'    => $student->id,
                'action'     => 'login',
                'created_at' => $lastSeen,
                'updated_at' => $lastSeen,
            ]);
        }
    }

    private function enroll(User $student, Course $course, array $scores, int $doneCount): void
    {
        $student->courses()->syncWithoutDetaching([$course->id]);

        $topics = $course->topics()->orderBy('order')->get();

        foreach ($topics as $i => $topic) {
            if (isset($scores[$i])) {
                QuizAttempt::create([
                    'user_id'  => $student->id,
                    'topic_id' => $topic->id,
                    'score'    => $scores[$i],
                ]);
            }
        }

        $materialIds = Material::whereIn('topic_id', $topics->pluck('id'))
            ->orderBy('topic_id')
            ->orderBy('id')
            ->pluck('id')
            ->take($doneCount);

        foreach ($materialIds as $id) {
            DB::table('material_progress')->insert([
                'user_id'     => $student->id,
                'material_id' => $id,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}

