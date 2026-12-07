<?php

namespace App\Services;

use App\Models\QuizAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RecommendationService
{
    public function forUser(User $user): array
    {
        $targetScore = max(0, min(100, (int) ($user->target_score ?? config('lms.strong_score', 75))));
        $highPriorityThreshold = max(0, $targetScore - config('lms.high_priority_gap', 15));

        $courseIds = $user->courses()->pluck('courses.id');

        $doneIds = DB::table('material_progress')
            ->where('user_id', $user->id)
            ->pluck('material_id')
            ->all();

        $topics = Topic::with(['course', 'materials'])
            ->withCount('questions')
            ->whereIn('course_id', $courseIds)
            ->orderBy('course_id')
            ->orderBy('order')
            ->get();

        $attemptsByTopic = QuizAttempt::where('user_id', $user->id)
            ->whereIn('topic_id', $topics->pluck('id'))
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->groupBy('topic_id');

        $items = collect();

        foreach ($topics as $topic) {
            $item = $this->buildItem(
                $topic,
                $attemptsByTopic->get($topic->id, collect()),
                $doneIds,
                $targetScore,
                $highPriorityThreshold
            );

            if ($item !== null) {
                $items->push($item);
            }
        }

        $items = $items
            ->sortBy([
                ['priority', 'desc'],
                ['sort_avg', 'asc'],
            ])
            ->values();

        return [
            'items' => $items,
            'counts' => [
                'Tinggi' => $items->where('priority', 3)->count(),
                'Sedang' => $items->where('priority', 2)->count(),
                'Rendah' => $items->where('priority', 1)->count(),
            ],
        ];
    }

    private function buildItem(
        Topic $topic,
        Collection $attempts,
        array $doneIds,
        int $targetScore,
        int $highPriorityThreshold
    ): ?array {
        $average = $attempts->isNotEmpty()
            ? (int) round($attempts->avg('score'))
            : null;

        $hasQuiz = $topic->questions_count > 0;

        $unfinished = $topic->materials
            ->whereNotIn('id', $doneIds)
            ->values();

        $priority = 0;
        $reasons = [];

        // 1. Prioritas berdasarkan target nilai mahasiswa
        if ($average === null) {
            if ($hasQuiz) {
                $priority = 2;
                $reasons[] = 'Kamu belum mengerjakan kuis topik ini, jadi kemampuanmu belum bisa diukur.';
            }
        } elseif ($average < $highPriorityThreshold) {
            $priority = 3;
            $reasons[] = "Rata-rata nilai kuis ($average) masih jauh di bawah target $targetScore.";
        } elseif ($average < $targetScore) {
            $priority = 2;
            $reasons[] = "Rata-rata nilai kuis ($average) belum mencapai target $targetScore.";
        }

        // 2. Tren nilai (dibandingkan dengan target pribadi yang sama)
        $declining = false;
        $scores = $attempts->pluck('score')->values();

        if ($scores->count() >= 2) {
            $last = $scores->last();
            $previous = $scores[$scores->count() - 2];

            if ($last <= $previous - config('lms.decline_drop', 10)) {
                $declining = true;

                if ($last < $targetScore) {
                    // Turun dan sekarang di bawah target: perlu perhatian
                    $priority = max($priority, 2);
                    $reasons[] = "Nilai terakhir turun dari $previous menjadi $last, di bawah target $targetScore.";
                } else {
                    // Turun tetapi masih di atas target: cukup prioritas rendah
                    $priority = max($priority, 1);
                    $reasons[] = "Nilai terakhir turun dari $previous menjadi $last, tetapi masih di atas target.";
                }
            }
        }

        // 3. Materi yang belum selesai
        if ($unfinished->isNotEmpty()) {
            $priority = max($priority, 1);
            $reasons[] = $unfinished->count() . ' materi pada topik ini belum kamu selesaikan.';
        }

        if ($priority === 0) {
            return null;
        }

        $needsPractice = $hasQuiz && ($average === null || $average < $targetScore || $declining);

        // Materi yang ditampilkan sebagai rekomendasi tersendiri
        $recommendedMaterials = $unfinished->take(3);

        $materialReason = match (true) {
            $average === null && $hasQuiz =>
                'Belum ada hasil kuis. Pelajari materi ini sebelum mengerjakan kuis.',

            $average !== null && $average < $targetScore =>
                "Nilai kuis masih {$average}, belum mencapai target {$targetScore}.",

            $declining =>
                'Nilai kuis terakhir mengalami penurunan. Materi ini disarankan untuk dipelajari kembali.',

            default =>
                'Materi ini belum kamu selesaikan.',
        };

        // Semua materi selesai tetapi nilai perlu ditingkatkan: baca ulang materi pertama
        if (
            $recommendedMaterials->isEmpty()
            && $needsPractice
            && $topic->materials->isNotEmpty()
        ) {
            $recommendedMaterials = collect([$topic->materials->first()]);
        }

        $materials = $recommendedMaterials->map(function ($material) use ($doneIds, $materialReason) {
            $isCompleted = in_array($material->id, $doneIds);

            return [
                'id' => $material->id,
                'title' => $material->title,
                'type' => $material->type,
                'url' => route('materials.show', $material),
                'is_completed' => $isCompleted,
                'reason' => $isCompleted
                    ? 'Materi sudah pernah diselesaikan. Disarankan untuk membaca ulang.'
                    : $materialReason,
            ];
        })->values()->all();

        // Langkah ringkas (dipakai riwayat rekomendasi)
        $steps = [];

        foreach ($unfinished->take(3) as $material) {
            $steps[] = [
                'type' => 'Materi',
                'label' => "Pelajari: {$material->title}",
                'url' => route('materials.show', $material),
            ];
        }

        if ($unfinished->isEmpty() && $needsPractice && $topic->materials->isNotEmpty()) {
            $first = $topic->materials->first();

            $steps[] = [
                'type' => 'Materi',
                'label' => "Baca ulang: {$first->title}",
                'url' => route('materials.show', $first),
            ];
        }

        // Jalur belajar dan latihan
        $practice = null;
        $learningPath = [];
        $stepNumber = 1;

        // Tahap materi (tetap dibuat meskipun topik tidak memiliki kuis)
        foreach ($materials as $material) {
            $learningPath[] = [
                'number' => $stepNumber++,
                'title' => $material['is_completed']
                    ? 'Pelajari ulang: ' . $material['title']
                    : 'Pelajari: ' . $material['title'],
                'description' => $material['is_completed']
                    ? 'Materi sudah pernah diselesaikan. Pelajari kembali untuk memperkuat pemahaman.'
                    : 'Selesaikan materi ini sebelum mengerjakan latihan.',
                'type' => 'Materi',
                'url' => $material['url'],
            ];
        }

        // Tahap latihan dan evaluasi hanya jika latihan diperlukan
        if ($needsPractice) {
            $practiceReason = match (true) {
                $average === null =>
                    'Kamu belum memiliki hasil kuis. Kerjakan latihan ini untuk mengukur pemahamanmu.',

                $declining =>
                    'Nilai kuis terakhir mengalami penurunan. Latihan kembali untuk memperbaiki hasil belajarmu.',

                default =>
                    "Rata-rata nilai kuismu {$average}, sedangkan target yang ingin dicapai adalah {$targetScore}.",
            };

            $practice = [
                'question_count' => (int) $topic->questions_count,
                'average' => $average,
                'target_score' => $targetScore,
                'reason' => $practiceReason,
                'url' => route('quiz.show', $topic),
            ];

            $learningPath[] = [
                'number' => $stepNumber++,
                'title' => 'Kerjakan latihan ' . $topic->title,
                'description' => $practice['question_count'] . ' soal tersedia. Target nilai ' . $targetScore . '.',
                'type' => 'Kuis',
                'url' => $practice['url'],
            ];

            $learningPath[] = [
                'number' => $stepNumber,
                'title' => 'Evaluasi hasil belajar',
                'description' => match (true) {
                    $average === null =>
                        'Periksa nilai setelah menyelesaikan kuis pertama.',

                    $average >= $targetScore =>
                        "Target {$targetScore} sudah tercapai (nilai saat ini {$average}). Pertahankan dengan latihan berkala.",

                    default =>
                        "Bandingkan nilai kuis dengan target {$targetScore}. Nilai saat ini {$average}.",
                },
                'type' => 'Evaluasi',
                'url' => route('analisis.topik'),
            ];

            $steps[] = [
                'type' => 'Kuis',
                'label' => $average === null
                    ? 'Kerjakan kuis topik ini'
                    : "Kerjakan ulang kuis (target nilai >= $targetScore)",
                'url' => route('quiz.show', $topic),
            ];
        }

        return [
            'topic_id' => $topic->id,
            'course_id' => $topic->course_id,
            'topic' => $topic->title,
            'course' => $topic->course->name,
            'avg' => $average,
            'sort_avg' => $average ?? 100,
            'priority' => $priority,
            'priority_label' => match ($priority) {
                3 => 'Tinggi',
                2 => 'Sedang',
                default => 'Rendah',
            },
            'reasons' => $reasons,
            'materials' => $materials,
            'steps' => $steps,
            'learning_path' => $learningPath,
            'practice' => $practice,
        ];
    }
}

