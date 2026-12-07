<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuizHistoryController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->getAnalysisData($request);

        return view('student.quiz-history', [
            'history' => $data['history'],
            'totalAttempts' => $data['totalAttempts'],
        ]);
    }

    public function development(Request $request)
    {
        $data = $this->getAnalysisData($request);

        return view('analisis.perkembangan-nilai', [
            'totalAttempts' => $data['totalAttempts'],
            'averageScore' => $data['averageScore'],
            'highestScore' => $data['highestScore'],
            'lowestScore' => $data['lowestScore'],
            'chartItems' => $data['chartItems'],
            'scorePoints' => $data['scorePoints'],
            'classPoints' => $data['classPoints'],
            'topicSummary' => $data['topicSummary'],
        ]);
    }

    private function getAnalysisData(Request $request): array
    {
        $user = $request->user();
        $userId = $user->id;

        // Ambil semua pengerjaan kuis milik mahasiswa.
        $attempts = DB::table('quiz_attempts')
            ->join('topics', 'quiz_attempts.topic_id', '=', 'topics.id')
            ->join('courses', 'topics.course_id', '=', 'courses.id')
            ->where('quiz_attempts.user_id', $userId)
            ->select([
                'quiz_attempts.id',
                'quiz_attempts.score',
                'quiz_attempts.created_at',
                'topics.id as topic_id',
                'topics.title as topic_title',
                'courses.id as course_id',
                'courses.name as course_name',
            ])
            ->orderBy('quiz_attempts.created_at')
            ->orderBy('quiz_attempts.id')
            ->get();

        $totalAttempts = $attempts->count();

        $averageScore = $totalAttempts
            ? round($attempts->avg('score'), 1)
            : 0;

        $highestScore = $totalAttempts
            ? $attempts->max('score')
            : 0;

        $lowestScore = $totalAttempts
            ? $attempts->min('score')
            : 0;

        // Rata-rata kelas berdasarkan mahasiswa terdaftar
        // pada mata kuliah yang sama.
        $courseIds = $user->courses()->pluck('courses.id');

        $classAverages = collect();

        if ($courseIds->isNotEmpty()) {
            $classAverages = DB::table('quiz_attempts')
                ->join('topics', 'quiz_attempts.topic_id', '=', 'topics.id')
                ->join('enrollments', 'quiz_attempts.user_id', '=', 'enrollments.user_id')
                ->whereIn('topics.course_id', $courseIds)
                ->whereColumn('enrollments.course_id', 'topics.course_id')
                ->select(
                    'quiz_attempts.topic_id',
                    DB::raw('AVG(quiz_attempts.score) as class_average')
                )
                ->groupBy('quiz_attempts.topic_id')
                ->get()
                ->keyBy('topic_id');
        }

        // Data grafik perkembangan nilai.
        $chartItems = $attempts->values()->map(function ($attempt, $index) use ($classAverages) {
            $classAverage = $classAverages->get($attempt->topic_id);

            return [
                'number' => $index + 1,
                'date' => Carbon::parse($attempt->created_at)->translatedFormat('d M Y'),
                'score' => (float) $attempt->score,
                'class_average' => $classAverage
                    ? round((float) $classAverage->class_average, 1)
                    : null,
                'topic' => $attempt->topic_title,
                'course' => $attempt->course_name,
            ];
        });

        // Koordinat grafik SVG.
        $chartCount = $chartItems->count();
        $chartWidth = 780;
        $chartLeft = 60;
        $chartTop = 30;
        $chartBottom = 260;
        $chartHeight = $chartBottom - $chartTop;

        $chartItems = $chartItems->map(function ($item, $index) use (
            $chartCount,
            $chartWidth,
            $chartLeft,
            $chartBottom,
            $chartHeight
        ) {
            $x = $chartCount > 1
                ? $chartLeft + ($index * $chartWidth / ($chartCount - 1))
                : $chartLeft + ($chartWidth / 2);

            $scoreY = $chartBottom - (
                min(100, max(0, $item['score'])) / 100 * $chartHeight
            );

            $classY = $item['class_average'] !== null
                ? $chartBottom - (
                    min(100, max(0, $item['class_average'])) / 100 * $chartHeight
                )
                : null;

            $item['x'] = round($x, 2);
            $item['score_y'] = round($scoreY, 2);
            $item['class_y'] = $classY !== null
                ? round($classY, 2)
                : null;

            return $item;
        });

        $scorePoints = $chartItems
            ->map(fn ($item) => "{$item['x']},{$item['score_y']}")
            ->implode(' ');

        $classPoints = $chartItems
            ->filter(fn ($item) => $item['class_y'] !== null)
            ->map(fn ($item) => "{$item['x']},{$item['class_y']}")
            ->implode(' ');

        // Ringkasan nilai per topik dan mata kuliah.
        $topicSummary = $attempts
            ->groupBy('topic_id')
            ->map(function ($items) {
                return [
                    'topic' => $items->first()->topic_title,
                    'course' => $items->first()->course_name,
                    'attempts' => $items->count(),
                    'average' => round($items->avg('score'), 1),
                    'best' => $items->max('score'),
                    'latest' => $items->last()->score,
                ];
            })
            ->values();

        // Riwayat terbaru ditampilkan terlebih dahulu.
        $history = $attempts
            ->sortBy([
                ['created_at', 'desc'],
                ['id', 'desc'],
            ])
            ->values();

        return compact(
            'totalAttempts',
            'averageScore',
            'highestScore',
            'lowestScore',
            'chartItems',
            'scorePoints',
            'classPoints',
            'topicSummary',
            'history'
        );
    }
}
