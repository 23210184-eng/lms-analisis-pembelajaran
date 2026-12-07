<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\QuizAttempt;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ClassAnalysisService
{
    public function __construct(private LearningSummaryService $rules)
    {
    }

    public function forCourse(Course $course): array
    {
        $course->loadMissing('topics.materials');

        $topicIds = $course->topics->pluck('id');
        $materialIds = $course->topics->flatMap->materials->pluck('id');
        $totalMaterials = $materialIds->count();

        $students = $course->students()->orderBy('name')->get();
        $studentIds = $students->pluck('id');

        // Semua percobaan kuis mahasiswa kelas ini
        $attempts = QuizAttempt::whereIn('user_id', $studentIds)
            ->whereIn('topic_id', $topicIds)
            ->get();
        $attemptsByUser = $attempts->groupBy('user_id');

        // Jumlah materi selesai per mahasiswa
        $doneByUser = DB::table('material_progress')
            ->select('user_id', DB::raw('COUNT(*) as total'))
            ->whereIn('user_id', $studentIds)
            ->whereIn('material_id', $materialIds)
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        // Aktivitas terakhir per mahasiswa
        $lastActive = ActivityLog::select('user_id', DB::raw('MAX(created_at) as last_at'))
            ->whereIn('user_id', $studentIds)
            ->groupBy('user_id')
            ->pluck('last_at', 'user_id');

        $rows = $students->map(function ($student) use ($attemptsByUser, $doneByUser, $lastActive, $totalMaterials) {
            $mine = $attemptsByUser->get($student->id, collect());
            $average = $mine->isNotEmpty() ? round($mine->avg('score'), 1) : null;

            $done = (int) ($doneByUser[$student->id] ?? 0);
            $progress = $totalMaterials ? (int) round($done / $totalMaterials * 100) : 0;

            // Aturan status yang sama dengan halaman mahasiswa
            [$status, $reasons] = $this->rules->determineStatus($average, $progress);

            $last = isset($lastActive[$student->id]) ? Carbon::parse($lastActive[$student->id]) : null;
            $daysInactive = $last
                ? (int) abs($last->copy()->startOfDay()->diffInDays(now()->startOfDay()))
                : null;

            return [
                'id'            => $student->id,
                'name'          => $student->name,
                'email'         => $student->email,
                'average'       => $average,
                'progress'      => $progress,
                'status'        => $status,
                'reasons'       => $reasons,
                'days_inactive' => $daysInactive,
            ];
        })->values();

        // Topik tersulit: rata-rata nilai kelas paling rendah
        $hardest = null;
        if ($attempts->isNotEmpty()) {
            $byTopic = $attempts->groupBy('topic_id')->map(
                fn ($group) => $group
                    ->groupBy('user_id')
                    ->map(fn ($userAttempts) => $userAttempts->avg('score'))
                    ->avg()
            );
            $topicId = $byTopic->sort()->keys()->first();

            $hardest = [
                'title' => $course->topics->firstWhere('id', $topicId)->title,
                'avg'   => round($byTopic[$topicId], 1),
            ];
        }

        $scored = $rows->whereNotNull('average');

        return [
            'course'           => $course,
            'student_count'    => $rows->count(),
            'class_average'    => $scored->isNotEmpty() ? round($scored->avg('average'), 1) : null,
            'score_sum'        => (int) $attempts->sum('score'),
            'attempt_count'    => $attempts->count(),
            'average_progress' => $rows->isNotEmpty() ? (int) round($rows->avg('progress')) : 0,
            'status_counts'    => [
                'Aman'            => $rows->where('status', 'Aman')->count(),
                'Perlu Perhatian' => $rows->where('status', 'Perlu Perhatian')->count(),
                'Berisiko'        => $rows->where('status', 'Berisiko')->count(),
                'Belum Ada Data'  => $rows->where('status', 'Belum Ada Data')->count(),
            ],
            'hardest_topic'    => $hardest,
            'students'         => $rows,
        ];
    }
}
