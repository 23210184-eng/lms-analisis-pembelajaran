<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'mhs@test.com')->first();
        $materials = Material::with('topic')->get();

        if (! $user || $materials->isEmpty()) {
            return;
        }

        $hours = [20, 21, 19, 22, 20, 21, 10, 20];
        $minutes = [12, 25, 8, 40, 18, 30, 15, 22];

        for ($d = 27; $d >= 1; $d--) {
            if ($d % 4 === 0 || $d % 7 === 3) {
                continue;
            }

            // Gunakan awal hari agar timestamp stabil saat seeder diulang.
            $day = now()->subDays($d)->startOfDay();

            $hour = $hours[$d % count($hours)];

            $loginAt = $day->copy()->setTime($hour, 5);

            ActivityLog::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'action' => 'login',
                    'created_at' => $loginAt,
                ],
                [
                    'updated_at' => $loginAt,
                ]
            );

            $material = $materials[$d % $materials->count()];
            $viewAt = $day->copy()->setTime($hour, 10);

            ActivityLog::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'action' => 'view_material',
                    'material_id' => $material->id,
                    'created_at' => $viewAt,
                ],
                [
                    'course_id' => $material->topic->course_id,
                    'topic_id' => $material->topic_id,
                    'duration_seconds' => $minutes[$d % count($minutes)] * 60,
                    'updated_at' => $viewAt,
                ]
            );
        }
    }
}
