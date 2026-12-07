<?php

namespace App\Services;

use App\Models\QuizAttempt;
use App\Models\User;

class TopicMasteryService
{
    public function __construct(
        private SystemSettingService $settings
    ) {}

    public function forUser(User $user): array
    {
        $courseIds = $user->courses()->pluck('courses.id');

        $weakThreshold = $this->settings->getInt('weak_threshold');
        $masteredThreshold = $this->settings->getInt('mastered_threshold');

        $topics = QuizAttempt::with('topic.course')
            ->where('user_id', $user->id)
            ->whereHas(
                'topic',
                fn ($query) => $query->whereIn('course_id', $courseIds)
            )
            ->get()
            ->filter(fn ($attempt) => $attempt->topic !== null)
            ->groupBy('topic_id')
            ->map(function ($group) use ($weakThreshold, $masteredThreshold) {
                $topic = $group->first()->topic;
                $average = (int) round($group->avg('score'));

                return [
                    'title' => $topic->title,
                    'course' => $topic->course->name,
                    'order' => $topic->order,
                    'avg' => $average,
                    'attempts' => $group->count(),
                    'level' => $this->level(
                        $average,
                        $weakThreshold,
                        $masteredThreshold
                    ),
                ];
            })
            ->sortBy([
                ['course', 'asc'],
                ['order', 'asc'],
            ])
            ->values();

        return [
            'topics' => $topics,
            'counts' => [
                'Kuat' => $topics->where('level', 'Kuat')->count(),
                'Cukup' => $topics->where('level', 'Cukup')->count(),
                'Lemah' => $topics->where('level', 'Lemah')->count(),
            ],
        ];
    }

    private function level(
        int $average,
        int $weakThreshold,
        int $masteredThreshold
    ): string {
        if ($average >= $masteredThreshold) {
            return 'Kuat';
        }

        if ($average >= $weakThreshold) {
            return 'Cukup';
        }

        return 'Lemah';
    }
}
