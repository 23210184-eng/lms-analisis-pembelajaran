<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\LearningAnalysisService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(LearningAnalysisService $analysis): View
    {
        /** @var User $student */
        $student = Auth::user();

        $enrolledCourses = Course::query()
            ->with('lecturer')
            ->whereHas('enrollments', fn ($query) => $query->where('student_id', $student->id))
            ->orderBy('name')
            ->get();

        $courseIds = $enrolledCourses->pluck('id');

        $attemptStats = QuizAttempt::query()
            ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->where('quiz_attempts.student_id', $student->id)
            ->whereIn('quizzes.course_id', $courseIds)
            ->whereNotNull('quiz_attempts.score')
            ->selectRaw('quizzes.course_id, COUNT(DISTINCT quiz_attempts.quiz_id) as completed_quiz_count, COUNT(*) as attempt_count, AVG(quiz_attempts.score) as average_score')
            ->groupBy('quizzes.course_id')
            ->get()
            ->keyBy('course_id');

        $scoredAttemptCount = $attemptStats->sum('attempt_count');
        $averageScore = $scoredAttemptCount > 0
            ? (int) round($attemptStats->sum(
                fn ($stats) => (float) $stats->average_score * $stats->attempt_count
            ) / $scoredAttemptCount)
            : null;

        $breakdown = $analysis->competencyBreakdown($student);
        $masteredLabel = config('lms.status_labels.mastered');
        $masteredCount = $breakdown->where('status', $masteredLabel)->count();
        $assessedCompetencyCount = $breakdown->count();

        $actionableRecommendations = $breakdown
            ->where('status', '!=', $masteredLabel)
            ->values();

        $recommendations = $actionableRecommendations->take(3);

        $courseCards = $enrolledCourses->map(function (Course $course) use ($breakdown, $analysis) {
            $courseBreakdown = $breakdown
                ->filter(fn (array $item) => $item['course']?->id === $course->id)
                ->values();

            $achievement = $courseBreakdown->avg('percentage');
            $achievement = $achievement !== null ? (int) round($achievement) : null;

            return [
                'course' => $course,
                'achievement' => $achievement,
                'achievement_status' => $achievement !== null ? $analysis->statusFor($achievement) : null,
            ];
        });

        $recentAttempts = QuizAttempt::query()
            ->where('student_id', $student->id)
            ->whereNotNull('score')
            ->with('quiz.course')
            ->latest('id')
            ->limit(5)
            ->get();

        $nextMaterial = null;

        foreach ($actionableRecommendations as $recommendation) {
            $material = $recommendation['recommended_materials']->first();

            if ($material !== null) {
                $nextMaterial = [
                    'material' => $material,
                    'competency' => $recommendation['competency'],
                    'percentage' => $recommendation['percentage'],
                    'status' => $recommendation['status'],
                ];

                break;
            }
        }

        return view('mahasiswa.dashboard', [
            'enrolledCount' => $enrolledCourses->count(),
            'completedQuizCount' => (int) $attemptStats->sum('completed_quiz_count'),
            'averageScore' => $averageScore,
            'masteredCount' => $masteredCount,
            'assessedCompetencyCount' => $assessedCompetencyCount,
            'recommendations' => $recommendations,
            'courseCards' => $courseCards,
            'recentAttempts' => $recentAttempts,
            'nextMaterial' => $nextMaterial,
        ]);
    }
}
