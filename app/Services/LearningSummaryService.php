<?php

namespace App\Services;

use App\Models\Material;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LearningSummaryService
{
    public function __construct(
        private SystemSettingService $settings
    ) {}

    public function forUser(User $user): array
    {
        $courseIds = $user->courses()->pluck('courses.id');

        $materials = Material::whereHas(
            'topic',
            fn ($query) => $query->whereIn('course_id', $courseIds)
        );

        $total = (clone $materials)->count();

        $done = (clone $materials)
            ->whereIn(
                'id',
                DB::table('material_progress')
                    ->where('user_id', $user->id)
                    ->pluck('material_id')
            )
            ->count();

        $progress = $total > 0
            ? (int) round(($done / $total) * 100)
            : 0;

        $attempts = QuizAttempt::with('topic')
            ->where('user_id', $user->id)
            ->whereHas(
                'topic',
                fn ($query) => $query->whereIn('course_id', $courseIds)
            )
            ->get();

        $average = $attempts->isNotEmpty()
            ? round($attempts->avg('score'), 1)
            : null;

        $byTopic = $attempts
            ->filter(fn ($attempt) => $attempt->topic !== null)
            ->groupBy('topic_id')
            ->map(function ($group) {
                return [
                    'title' => $group->first()->topic->title,
                    'avg' => (int) round($group->avg('score')),
                    'attempts' => $group->count(),
                ];
            })
            ->sortBy('avg')
            ->values();

        [$status, $reasons] = $this->determineStatus(
            $average,
            $progress
        );

        return [
            'average' => $average,
            'progress' => $progress,
            'done' => $done,
            'total' => $total,
            'attempts' => $attempts->count(),
            'lowest' => $byTopic->first(),
            'highest' => $byTopic->last(),
            'status' => $status,
            'reasons' => $reasons,
        ];
    }

        public function determineStatus(?float $average, int $progress): array
    {
        $strong = config('lms.strong_score', 75);
        $weak = config('lms.weak_score', 60);
        $minProgress = config('lms.min_progress', 60);
        $riskProgress = config('lms.risk_progress', 30);

        if ($average === null) {
            return ['Belum Ada Data', ['Belum ada kuis yang dikerjakan.']];
        }

        $risk = [];
        if ($average < $weak) {
            $risk[] = "Rata-rata nilai ($average) di bawah $weak.";
        }
        if ($progress < $riskProgress) {
            $risk[] = "Progres belajar ($progress%) di bawah $riskProgress%.";
        }
        if ($risk) {
            return ['Berisiko', $risk];
        }

        if ($average >= $strong && $progress >= $minProgress) {
            return ['Aman', ['Nilai dan progres belajar sudah baik.']];
        }

        $notes = [];
        if ($average < $strong) {
            $notes[] = "Rata-rata nilai ($average) belum mencapai $strong.";
        }
        if ($progress < $minProgress) {
            $notes[] = "Progres belajar ($progress%) belum mencapai $minProgress%.";
        }

        return ['Perlu Perhatian', $notes];
    }
}

