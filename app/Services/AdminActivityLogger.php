<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminActivityLogger
{
    public function record(
        Request $request,
        string $action,
        string $description,
        ?int $courseId = null
    ): void {
        $actor = $request->user();

        if (! $actor) {
            return;
        }

        DB::table('activity_logs')->insert([
            'user_id' => $actor->id,
            'action' => 'admin.' . $action,
            'course_id' => $courseId,
            'topic_id' => null,
            'material_id' => null,
            'duration_seconds' => 0,
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => substr(
                (string) $request->userAgent(),
                0,
                2000
            ),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
