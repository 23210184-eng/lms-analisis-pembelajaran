<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\LearningAnalysisService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GradeController extends Controller
{
    private const PER_PAGE = 15;

    private const UNGRADED_LABEL = 'Belum dinilai';

    public function __construct(private LearningAnalysisService $analysis) {}

    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $visibleCourses = $filters['selected_course']
            ? collect([$filters['selected_course']])
            : $filters['courses'];

        if ($filters['selected_course'] === null && $filters['selected_quiz'] !== null) {
            $visibleCourses = $filters['courses']
                ->where('id', $filters['selected_quiz']->course_id)
                ->values();
        }

        $attempts = $this->attemptQuery($filters)
            ->with(['student:id,name,email', 'quiz:id,course_id,title'])
            ->orderByDesc('quiz_attempts.created_at')
            ->orderByDesc('quiz_attempts.id')
            ->paginate(self::PER_PAGE)
            ->withQueryString()
            ->through(function (QuizAttempt $attempt): QuizAttempt {
                return $attempt->setAttribute('status', $this->statusFor($attempt));
            });

        $recapCourses = $visibleCourses;

        if (
            $filters['search'] !== ''
            && $filters['selected_course'] === null
            && $filters['selected_quiz'] === null
        ) {
            $recapCourses = $visibleCourses
                ->whereIn(
                    'id',
                    $attempts->getCollection()
                        ->map(fn (QuizAttempt $attempt) => $attempt->quiz?->course_id)
                        ->filter()
                        ->unique()
                )
                ->values();
        }

        return view('dosen.grades.index', [
            'recaps' => $this->recapSections($recapCourses, $attempts),
            'attempts' => $attempts,
            'courses' => $filters['courses'],
            'quizzes' => Quiz::query()
                ->whereIn('course_id', $visibleCourses->pluck('id'))
                ->orderBy('title')
                ->get(['id', 'course_id', 'title']),
            'selectedCourse' => $filters['selected_course'],
            'selectedQuiz' => $filters['selected_quiz'],
            'search' => $filters['search'],
            'summary' => $this->summary($filters),
            'wrongQuestions' => $this->wrongQuestions($filters),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $attempts = $this->attemptQuery($filters)
            ->with([
                'student:id,name',
                'quiz:id,course_id,title',
                'quiz.course:id,name',
            ])
            ->orderBy('quiz_attempts.id');

        return response()->streamDownload(function () use ($attempts): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Mata Kuliah',
                'Kuis',
                'Mahasiswa',
                'Nilai',
                'Status',
                'Tanggal',
            ], ',', '"', '');

            $attempts->lazyById(500)->each(function (QuizAttempt $attempt) use ($handle): void {
                fputcsv($handle, [
                    $this->csvCell($attempt->quiz?->course?->name),
                    $this->csvCell($attempt->quiz?->title),
                    $this->csvCell($attempt->student?->name),
                    $attempt->score ?? '',
                    $this->csvCell($this->statusFor($attempt)),
                    $attempt->created_at?->format('Y-m-d H:i:s') ?? '',
                ], ',', '"', '');
            });

            fclose($handle);
        }, 'rekap-nilai.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return Collection<int, array{course: Course, attempts: Collection<int, QuizAttempt>}>
     */
    private function recapSections(Collection $courses, LengthAwarePaginator $attempts): Collection
    {
        $pageAttempts = $attempts->getCollection();

        return $courses
            ->map(function (Course $course) use ($pageAttempts): array {
                return [
                    'course' => $course,
                    'attempts' => $pageAttempts
                        ->filter(fn (QuizAttempt $attempt) => $attempt->quiz?->course_id === $course->id)
                        ->values(),
                ];
            })
            ->values();
    }

    /**
     * @param  array{owned_course_ids: array<int, int>, selected_course: Course|null, selected_quiz: Quiz|null, search: string}  $filters
     */
    private function summary(array $filters): array
    {
        $row = $this->attemptQuery($filters)
            ->toBase()
            ->selectRaw('COUNT(*) as attempt_count, COUNT(score) as graded_attempt_count, AVG(score) as average_score, MAX(score) as highest_score, MIN(score) as lowest_score')
            ->first();

        $attemptCount = (int) ($row->attempt_count ?? 0);
        $gradedAttemptCount = (int) ($row->graded_attempt_count ?? 0);

        return [
            'attempt_count' => $attemptCount,
            'graded_attempt_count' => $gradedAttemptCount,
            'ungraded_attempt_count' => $attemptCount - $gradedAttemptCount,
            'average_score' => $row?->average_score !== null
                ? (int) round((float) $row->average_score)
                : null,
            'highest_score' => $row?->highest_score !== null
                ? (int) $row->highest_score
                : null,
            'lowest_score' => $row?->lowest_score !== null
                ? (int) $row->lowest_score
                : null,
        ];
    }

    /**
     * @param  array{owned_course_ids: array<int, int>, selected_course: Course|null, selected_quiz: Quiz|null, search: string}  $filters
     * @return Collection<int, Answer>
     */
    private function wrongQuestions(array $filters): Collection
    {
        return Answer::query()
            ->join('quiz_attempts', 'quiz_attempts.id', '=', 'answers.quiz_attempt_id')
            ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->join('courses', 'courses.id', '=', 'quizzes.course_id')
            ->join('questions', 'questions.id', '=', 'answers.question_id')
            ->when(
                $filters['selected_course'] !== null,
                fn (Builder $query) => $query->where('courses.id', $filters['selected_course']->id),
                fn (Builder $query) => $query->whereIn('courses.id', $filters['owned_course_ids'])
            )
            ->when(
                $filters['selected_quiz'] !== null,
                fn (Builder $query) => $query->where('quiz_attempts.quiz_id', $filters['selected_quiz']->id)
            )
            ->when(
                $filters['search'] !== '',
                fn (Builder $query) => $query
                    ->join('users', 'users.id', '=', 'quiz_attempts.student_id')
                    ->where('users.name', 'like', '%'.$filters['search'].'%')
            )
            ->where('answers.is_correct', false)
            ->selectRaw('questions.id as question_id, questions.question, quizzes.title as quiz_title, courses.name as course_name, COUNT(*) as wrong_count')
            ->groupBy('questions.id', 'questions.question', 'quizzes.title', 'courses.name')
            ->orderByDesc('wrong_count')
            ->orderBy('questions.id')
            ->limit(5)
            ->get();
    }

    /**
     * @return array{owned_course_ids: array<int, int>, courses: Collection<int, Course>, selected_course: Course|null, selected_quiz: Quiz|null, search: string}
     */
    private function filters(Request $request): array
    {
        $courses = Course::query()
            ->where('lecturer_id', Auth::id())
            ->orderBy('name')
            ->get();

        $selectedCourse = null;

        if ($request->filled('course')) {
            $selectedCourse = $courses->firstWhere('id', $request->integer('course'));

            abort_if($selectedCourse === null, 404);
        }

        $selectedQuiz = null;

        if ($request->filled('quiz')) {
            $selectedQuiz = Quiz::query()
                ->whereKey($request->integer('quiz'))
                ->whereIn('course_id', $courses->pluck('id'))
                ->first();

            abort_if($selectedQuiz === null, 404);
        }

        return [
            'owned_course_ids' => $courses->pluck('id')->map(fn ($id) => (int) $id)->all(),
            'courses' => $courses,
            'selected_course' => $selectedCourse,
            'selected_quiz' => $selectedQuiz,
            'search' => trim((string) $request->query('q', '')),
        ];
    }

    /**
     * @param  array{owned_course_ids: array<int, int>, selected_course: Course|null, selected_quiz: Quiz|null, search: string}  $filters
     */
    private function attemptQuery(array $filters): Builder
    {
        return QuizAttempt::query()
            ->when(
                $filters['selected_course'] !== null,
                fn (Builder $query) => $query->whereHas(
                    'quiz',
                    fn (Builder $quizQuery) => $quizQuery->where('course_id', $filters['selected_course']->id)
                ),
                fn (Builder $query) => $query->whereHas(
                    'quiz',
                    fn (Builder $quizQuery) => $quizQuery->whereIn('course_id', $filters['owned_course_ids'])
                )
            )
            ->when(
                $filters['selected_quiz'] !== null,
                fn (Builder $query) => $query->where('quiz_id', $filters['selected_quiz']->id)
            )
            ->when(
                $filters['search'] !== '',
                fn (Builder $query) => $query->whereHas(
                    'student',
                    fn (Builder $studentQuery) => $studentQuery->where('name', 'like', '%'.$filters['search'].'%')
                )
            );
    }

    private function statusFor(QuizAttempt $attempt): string
    {
        if ($attempt->score === null) {
            return self::UNGRADED_LABEL;
        }

        return $this->analysis->statusFor((int) $attempt->score);
    }

    private function csvCell(?string $value): string
    {
        $value = (string) $value;

        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'".$value;
        }

        return $value;
    }
}
