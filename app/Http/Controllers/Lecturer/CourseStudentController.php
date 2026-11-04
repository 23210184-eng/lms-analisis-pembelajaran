<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\LearningAnalysisService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseStudentController extends Controller
{
    public function __construct(private LearningAnalysisService $analysis) {}

    public function index(Request $request, Course $course): View
    {
        $this->authorize('viewStudents', $course);

        $search = trim((string) $request->query('search'));

        $students = User::query()
            ->whereHas('enrollments', fn ($query) => $query->where('course_id', $course->id))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->withCount([
                'quizAttempts as course_attempts_count' => fn ($query) => $query
                    ->whereHas('quiz', fn ($quiz) => $quiz->where('course_id', $course->id)),
            ])
            ->withAvg([
                'quizAttempts as course_average_score' => fn ($query) => $query
                    ->whereNotNull('score')
                    ->whereHas('quiz', fn ($quiz) => $quiz->where('course_id', $course->id)),
            ], 'score')
            ->orderBy('name')
            ->get();

        $statusesByStudent = $this->analysis->studentCompetencyStatusesFor($students, collect([$course]));
        $masteredLabel = config('lms.status_labels.mastered');
        $practiceLabel = config('lms.status_labels.practice');

        $studentRows = $students->map(function (User $student) use (
            $statusesByStudent,
            $masteredLabel,
            $practiceLabel
        ) {
            $competencies = $statusesByStudent->get($student->id, collect());

            return [
                'student' => $student,
                'attempt_count' => (int) $student->course_attempts_count,
                'average_score' => $student->course_average_score !== null
                    ? (int) round((float) $student->course_average_score)
                    : null,
                'competency_count' => $competencies->count(),
                'mastered_count' => $competencies->filter(fn (array $item) => $item['status'] === $masteredLabel)->count(),
                'practice_count' => $competencies->filter(fn (array $item) => $item['status'] === $practiceLabel)->count(),
                'not_mastered_count' => $competencies->filter(fn (array $item) => $item['status'] !== $masteredLabel && $item['status'] !== $practiceLabel)->count(),
            ];
        });

        return view('dosen.students.index', [
            'course' => $course,
            'studentRows' => $studentRows,
            'search' => $search,
            'studentCount' => $course->enrollments()->count(),
        ]);
    }

    public function show(Course $course, User $student): View
    {
        $this->authorize('viewStudents', $course);

        $enrolled = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->exists();

        abort_unless($enrolled, 404);

        $competencies = $this->analysis->competencyBreakdown($student, $course);

        $attempts = QuizAttempt::query()
            ->where('student_id', $student->id)
            ->whereHas('quiz', fn ($query) => $query->where('course_id', $course->id))
            ->with('quiz')
            ->latest()
            ->get();

        $scoredAttempts = $attempts->whereNotNull('score');
        $averageScore = $scoredAttempts->avg('score');
        $masteredLabel = config('lms.status_labels.mastered');
        $practiceLabel = config('lms.status_labels.practice');

        $summary = [
            'attempt_count' => $attempts->count(),
            'graded_attempt_count' => $scoredAttempts->count(),
            'average_score' => $averageScore !== null ? (int) round((float) $averageScore) : null,
            'competency_count' => $competencies->count(),
            'mastered_count' => $competencies->filter(fn (array $item) => $item['status'] === $masteredLabel)->count(),
            'practice_count' => $competencies->filter(fn (array $item) => $item['status'] === $practiceLabel)->count(),
            'not_mastered_count' => $competencies->filter(fn (array $item) => $item['status'] !== $masteredLabel && $item['status'] !== $practiceLabel)->count(),
        ];

        $recommendations = $competencies
            ->filter(fn (array $item) => $item['status'] !== $masteredLabel)
            ->values();

        return view('dosen.students.show', [
            'course' => $course,
            'student' => $student,
            'competencies' => $competencies,
            'attempts' => $attempts,
            'summary' => $summary,
            'recommendations' => $recommendations,
        ]);
    }
}
