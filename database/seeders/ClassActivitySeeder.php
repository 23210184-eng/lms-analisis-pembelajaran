<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClassActivitySeeder extends Seeder
{
    public function run(): void
    {
        // email => [[hari lalu yang aktif], durasi dasar belajar (menit)]
        $profiles = [
            'andi@test.com'   => [[0, 1, 2, 3, 5, 6, 7, 8, 9, 10, 12, 13, 14, 15, 17, 18, 19, 21, 22, 24, 26, 28], 40],
            'fitri@test.com'  => [[1, 2, 3, 4, 6, 7, 8, 9, 11, 12, 13, 14, 16, 18, 19, 20, 23, 25, 27, 29], 45],
            'budi@test.com'   => [[2, 4, 5, 8, 9, 11, 14, 16, 19, 23, 26], 25],
            'dewi@test.com'   => [[3, 5, 8, 10, 12, 15, 19, 23, 27], 20],
            'gilang@test.com' => [[5, 6, 13, 14, 20, 26], 15],
            'citra@test.com'  => [[9, 16, 24], 10],
            'hana@test.com'   => [[8, 15, 25], 12],
            'eko@test.com'    => [[12, 22, 28], 8],
        ];

        $materials = Material::with('topic')->orderBy('id')->get();

        foreach ($profiles as $email => [$days, $base]) {
            $user = User::where('email', $email)->first();

            if (! $user) {
                continue;
            }

            // Hanya materi dari mata kuliah yang diikuti mahasiswa ini
            $courseIds = $user->courses()->pluck('courses.id');
            $pool = $materials->filter(fn ($m) => $courseIds->contains($m->topic->course_id))->values();

            if ($pool->isEmpty()) {
                continue;
            }

            foreach ($days as $d) {
                $material = $pool[($user->id + $d) % $pool->count()];
                $start = now()->subDays($d)->setTime(20, 0);

                $this->log($user, 'login', $start->copy()->addMinutes(5));

                $this->log($user, 'view_material', $start->copy()->addMinutes(10), [
                    'course_id'        => $material->topic->course_id,
                    'topic_id'         => $material->topic_id,
                    'material_id'      => $material->id,
                    'duration_seconds' => ($base + ($d * 7) % 20) * 60,
                ]);

                if ($d % 4 === 0) {
                    $this->log($user, 'complete_material', $start->copy()->addMinutes(35), [
                        'course_id'   => $material->topic->course_id,
                        'topic_id'    => $material->topic_id,
                        'material_id' => $material->id,
                    ]);
                }

                if ($d % 5 === 0) {
                    $this->log($user, 'submit_quiz', $start->copy()->addMinutes(40), [
                        'course_id' => $material->topic->course_id,
                        'topic_id'  => $material->topic_id,
                    ]);
                }
            }
        }
    }

        private function log(User $user, string $action, $time, array $extra = []): void
    {
        $time = $time->isFuture() ? now() : $time;   // jangan bertanggal di masa depan

        ActivityLog::create(array_merge([
            'user_id'    => $user->id,
            'action'     => $action,
            'created_at' => $time,
            'updated_at' => $time,
        ], $extra));
    }
}
