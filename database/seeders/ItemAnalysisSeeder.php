<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\QuizAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItemAnalysisSeeder extends Seeder
{
    public function run(): void
    {
        // Percobaan awal dari seeder sebelumnya dibuat lebih lama daripada percobaan ulang,
        // supaya "nilai terakhir" selalu percobaan ulang di semua halaman.
        QuizAttempt::query()->update([
            'created_at' => now()->subDays(40),
            'updated_at' => now()->subDays(40),
        ]);

        // email => [kemampuan 0-1, hari lalu percobaan dibuat]
        $students = [
            'andi@test.com'   => [0.90, 0],
            'budi@test.com'   => [0.70, 2],
            'citra@test.com'  => [0.30, 9],
            'dewi@test.com'   => [0.60, 3],
            'eko@test.com'    => [0.20, 12],
            'fitri@test.com'  => [0.95, 1],
            'gilang@test.com' => [0.40, 5],
            'mhs@test.com'    => [0.55, 1],
        ];

        // Tingkat kesulitan tiap soal (urutan sesuai QuestionSeeder).
        // Soal benar jika kemampuan >= kesulitan. 'R' = kunci janggal (sengaja):
        // mahasiswa lemah justru lebih sering benar.
        $difficulty = [
            'HTML & CSS'     => [0.20, 0.25, 0.50],
            'PHP Dasar'      => [0.30, 0.45, 'R'],
            'Laravel Dasar'  => [0.50, 0.65, 0.85],
            'Database MySQL' => [0.35, 0.60, 0.95],
        ];

        $course = Course::where('code', 'IF101')->first();

        if (! $course) {
            return;
        }

        $users = User::whereIn('email', array_keys($students))->get()->keyBy('email');

        $topics = Topic::where('course_id', $course->id)
            ->with(['questions' => fn ($q) => $q->orderBy('id')->with('choices')])
            ->get();

        foreach ($topics as $topic) {
            $levels = $difficulty[$topic->title] ?? null;

            if (! $levels || $topic->questions->isEmpty()) {
                continue;
            }

            foreach ($students as $email => [$ability, $daysAgo]) {
                $user = $users->get($email);

                if (! $user) {
                    continue;
                }

                $rows = [];
                $correct = 0;

                foreach ($topic->questions->values() as $i => $question) {
                    $level = $levels[$i] ?? 0.5;
                    $isCorrect = $level === 'R' ? $ability < 0.5 : $ability >= $level;

                    $choices = $question->choices->values();

                    if ($isCorrect) {
                        $picked = $choices->firstWhere('is_correct', true);
                        $correct++;
                    } else {
                        $wrong = $choices->where('is_correct', false)->values();
                        $picked = $wrong[($user->id + $question->id) % $wrong->count()];
                    }

                    $rows[] = [
                        'question_id' => $question->id,
                        'choice_id'   => $picked->id,
                        'is_correct'  => $isCorrect,
                    ];
                }

                $time = now()->subDays($daysAgo)->setTime(20, 30);
                $time = $time->isFuture() ? now() : $time;   // jangan bertanggal di masa depan

                $attempt = QuizAttempt::create([
                    'user_id'    => $user->id,
                    'topic_id'   => $topic->id,
                    'score'      => (int) round($correct / count($rows) * 100),
                    'created_at' => $time,
                    'updated_at' => $time,
                ]);

                $attempt->answers()->createMany($rows);
            }
        }
    }
}

