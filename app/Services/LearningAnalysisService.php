<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Competency;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class LearningAnalysisService
{
    /**
     * Ambang batas penguasaan yang aktif.
     *
     * @return array{mastered: int, practice: int}
     */
    public function thresholds(): array
    {
        return [
            'mastered' => (int) config('lms.mastery.mastered'),
            'practice' => (int) config('lms.mastery.practice'),
        ];
    }

    /**
     * @return Collection<int, array{course: Course, attempts: Collection<int, array{quiz_title: string, score: int|null, created_at: Carbon|null}>, nilai_terbaru: int|null, nilai_tertinggi: int|null, selisih_terhadap_sebelumnya: int|null}>
     */
    public function attemptTrend(User $student): Collection
    {
        $courses = Course::query()
            ->whereHas('enrollments', fn ($query) => $query->where('student_id', $student->id))
            ->with(['quizzes.attempts' => fn ($query) => $query->where('student_id', $student->id)->orderBy('created_at')])
            ->orderBy('name')
            ->get();

        return $courses->map(function (Course $course): array {
            $attempts = $course->quizzes
                ->flatMap(fn (Quiz $quiz) => $quiz->attempts->map(fn (QuizAttempt $attempt) => [
                    'quiz_title' => $quiz->title,
                    'score' => $attempt->score,
                    'created_at' => $attempt->created_at,
                    '_id' => $attempt->id,
                ]))
                ->sortBy(fn (array $attempt) => [$attempt['created_at']?->timestamp, $attempt['_id']])
                ->values();

            $scores = $attempts->pluck('score');
            $previousScore = $scores->count() >= 2 ? $scores->values()->get($scores->count() - 2) : null;
            $latestScore = $scores->last();
            $gradedScores = $scores->filter(fn ($score) => $score !== null);

            return [
                'course' => $course,
                'attempts' => $attempts->map(fn (array $attempt) => collect($attempt)->except('_id')),
                'nilai_terbaru' => $latestScore,
                'nilai_tertinggi' => $gradedScores->isNotEmpty() ? $gradedScores->max() : null,
                'selisih_terhadap_sebelumnya' => $previousScore !== null && $latestScore !== null ? $latestScore - $previousScore : null,
            ];
        });
    }

    /** @return Collection<int, array{quiz: Quiz, nilai_terbaik: int|null, nilai_terbaru: int|null, jumlah_percobaan: int}> */
    public function quizPerformance(User $student): Collection
    {
        $attempts = QuizAttempt::query()
            ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->join('enrollments', function ($join) use ($student) {
                $join->on('enrollments.course_id', '=', 'quizzes.course_id')
                    ->where('enrollments.student_id', '=', $student->id);
            })
            ->where('quiz_attempts.student_id', $student->id)
            ->orderBy('quiz_attempts.created_at')
            ->orderBy('quiz_attempts.id')
            ->get([
                'quiz_attempts.id',
                'quiz_attempts.quiz_id',
                'quiz_attempts.score',
                'quiz_attempts.created_at',
                'quizzes.title as quiz_title',
                'quizzes.course_id as quiz_course_id',
            ]);

        return $attempts->groupBy('quiz_id')->map(function (Collection $items): array {
            $scores = $items->pluck('score')->filter(fn ($score) => $score !== null);

            return [
                'quiz' => $this->quizFromAttemptRow($items->first()),
                'nilai_terbaik' => $scores->isNotEmpty() ? $scores->max() : null,
                'nilai_terbaru' => $items->last()->score,
                'jumlah_percobaan' => $items->count(),
            ];
        })->values();
    }

    protected function quizFromAttemptRow(object $attempt): Quiz
    {
        $quiz = new Quiz;
        $quiz->setRawAttributes([
            'id' => $attempt->quiz_id,
            'title' => $attempt->quiz_title,
            'course_id' => $attempt->quiz_course_id,
        ]);

        return $quiz;
    }

    /** @return array{terkuat: array|null, terlemah: array|null} */
    public function competencyExtremes(User $student, ?Course $course = null): array
    {
        $items = $this->competencyBreakdown($student, $course)->sortBy(fn (array $item) => [$item['percentage'], $item['competency']->name])->values();

        if ($items->isEmpty()) {
            return ['terkuat' => null, 'terlemah' => null];
        }

        $terlemah = $items->first();
        $terkuat = $items->sortBy(fn (array $item) => [-$item['percentage'], $item['competency']->name])->first();

        return ['terkuat' => $terkuat, 'terlemah' => $terlemah];
    }

    /** @return Collection<int, array{competency: Competency, text: string}> */
    public function recommendationReasons(User $student): Collection
    {
        $threshold = (int) config('lms.mastery.mastered');

        return $this->competencyBreakdown($student)
            ->filter(fn (array $item) => $item['percentage'] < $threshold)
            ->map(fn (array $item) => [
                'competency' => $item['competency'],
                'text' => sprintf('Penguasaan %s %d%%, di bawah ambang %d%%', $item['competency']->name, $item['percentage'], $threshold),
            ])
            ->values();
    }

    /** @return array{rata_rata_nilai_kuis: int|null, penguasaan_kompetensi: int|null} */
    public function dashboardMetrics(User $student): array
    {
        $scores = QuizAttempt::query()
            ->where('student_id', $student->id)
            ->whereNotNull('score')
            ->whereHas('quiz.course.enrollments', fn ($query) => $query->where('student_id', $student->id))
            ->pluck('score');
        $breakdown = $this->competencyBreakdown($student);
        $masteredCount = $breakdown
            ->where('status', config('lms.status_labels.mastered'))
            ->count();

        return [
            'rata_rata_nilai_kuis' => $scores->isNotEmpty() ? (int) round($scores->avg()) : null,
            'penguasaan_kompetensi' => $breakdown->isNotEmpty() ? $masteredCount : null,
        ];
    }

    /** @return Collection<int, array{competency: Competency, jumlah_jawaban: int, jawaban_benar: int, persentase: int}> */
    public function attemptCompetencySummary(QuizAttempt $attempt): Collection
    {
        $answers = Answer::query()
            ->with('question.competency')
            ->where('quiz_attempt_id', $attempt->id)
            ->get()
            ->filter(fn (Answer $answer) => $answer->question?->competency !== null);

        return $answers->groupBy(fn (Answer $answer) => $answer->question->competency->id)
            ->map(function (Collection $items): array {
                $total = $items->count();
                $correct = $items->where('is_correct', true)->count();

                return [
                    'competency' => $items->first()->question->competency,
                    'jumlah_jawaban' => $total,
                    'jawaban_benar' => $correct,
                    'persentase' => (int) round(($correct / $total) * 100),
                ];
            })->values();
    }

    /**
     * Tentukan status penguasaan dari persentase (0-100).
     */
    public function statusFor(int $percentage): string
    {
        $thresholds = $this->thresholds();

        return match (true) {
            $percentage >= $thresholds['mastered'] => config('lms.status_labels.mastered'),
            $percentage >= $thresholds['practice'] => config('lms.status_labels.practice'),
            default => config('lms.status_labels.not_mastered'),
        };
    }

    /**
     * Analisis penguasaan per kompetensi untuk satu mahasiswa.
     *
     * Mengagregasi seluruh percobaan kuis (bukan hanya yang terakhir) dan
     * mengurutkan hasilnya dari kompetensi terlemah ke terkuat.
     */
    public function competencyBreakdown(User $student, ?Course $course = null): Collection
    {
        $answers = Answer::query()
            ->with(['question.competency.course'])
            ->whereHas('quizAttempt', function ($query) use ($student, $course) {
                $query->where('student_id', $student->id)
                    ->whereNotNull('score');

                if ($course) {
                    $query->whereHas('quiz', fn ($quiz) => $quiz->where('course_id', $course->id));
                }
            })
            ->get();

        [$materials, $quizzes] = $this->recommendationDataForAnswers($answers);

        return $this->buildCompetencyBreakdown($answers, $materials, $quizzes);
    }

    /**
     * Kelompokkan analisis mahasiswa per mata kuliah yang diikuti.
     */
    public function breakdownByCourse(User $student): Collection
    {
        $courses = Course::query()
            ->where(function ($query) use ($student) {
                $query->whereHas('enrollments', fn ($q) => $q->where('student_id', $student->id))
                    ->orWhereHas('quizzes.attempts', fn ($q) => $q->where('student_id', $student->id));
            })
            ->orderBy('name')
            ->get();

        $answers = Answer::query()
            ->with(['question.competency.course'])
            ->whereHas('quizAttempt', function ($query) use ($student) {
                $query->where('student_id', $student->id)
                    ->whereNotNull('score');
            })
            ->get();

        [$materials, $quizzes] = $this->recommendationDataForAnswers($answers);

        $answersByCourse = $answers
            ->filter(fn (Answer $answer) => $answer->question?->competency)
            ->groupBy(fn (Answer $answer) => $answer->question->competency->course_id);

        return $courses->map(function (Course $course) use ($answersByCourse, $materials, $quizzes) {
            $competencies = $this->buildCompetencyBreakdown(
                $answersByCourse->get($course->id, collect()),
                $materials,
                $quizzes
            );

            $average = $competencies->avg('percentage');

            return [
                'course' => $course,
                'competencies' => $competencies,
                'average' => $average !== null ? (int) round($average) : null,
                'weakest' => $competencies->first(),
            ];
        });
    }

    /**
     * Muat materi rekomendasi dan kuis remedial sekali untuk semua kompetensi.
     *
     * @param  Collection<int, Answer>  $answers
     * @return array{0: Collection<int, Collection<int, Material>>, 1: Collection<int, Quiz>}
     */
    protected function recommendationDataForAnswers(Collection $answers): array
    {
        $competencies = $answers
            ->map(fn (Answer $answer) => $answer->question?->competency)
            ->filter()
            ->unique('id')
            ->keyBy('id');

        if ($competencies->isEmpty()) {
            return [collect(), collect()];
        }

        $competencyIds = $competencies->keys()->all();

        $materials = Material::query()
            ->whereIn('competency_id', $competencyIds)
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('competency_id');

        $quizzes = collect();

        Quiz::query()
            ->whereHas('questions', fn ($query) => $query->whereIn('competency_id', $competencyIds))
            ->with(['questions:id,quiz_id,competency_id'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->each(function (Quiz $quiz) use ($competencies, $quizzes) {
                foreach ($quiz->questions as $question) {
                    $competency = $competencies->get($question->competency_id);

                    if ($competency === null || $quizzes->has($competency->id)) {
                        continue;
                    }

                    if ($quiz->course_id !== $competency->course_id) {
                        continue;
                    }

                    $quizzes->put($competency->id, $quiz);
                }
            });

        return [$materials, $quizzes];
    }

    /**
     * Bentuk analisis penguasaan per kompetensi dari jawaban yang sudah dimuat.
     *
     * @param  Collection<int, Answer>  $answers
     * @param  Collection<int, Collection<int, Material>>  $materials
     * @param  Collection<int, Quiz>  $quizzes
     * @return Collection<int, array{competency: Competency, course: Course|null, total_questions: int, correct_count: int, percentage: int, status: string, recommended_materials: Collection<int, Material>, remedial_quiz: Quiz|null}>
     */
    protected function buildCompetencyBreakdown(Collection $answers, Collection $materials, Collection $quizzes): Collection
    {
        $masteredThreshold = $this->thresholds()['mastered'];

        return $answers
            ->filter(fn (Answer $answer) => $answer->question?->competency)
            ->groupBy(fn (Answer $answer) => $answer->question->competency->id)
            ->map(function (Collection $items) use ($materials, $quizzes, $masteredThreshold) {
                /** @var Competency $competency */
                $competency = $items->first()->question->competency;

                $total = $items->count();
                $correct = $items->where('is_correct', true)->count();
                $percentage = $total > 0 ? (int) round(($correct / $total) * 100) : 0;

                $recommendedMaterials = $percentage >= $masteredThreshold
                    ? collect()
                    : $materials->get($competency->id, collect())
                        ->filter(fn (Material $material) => $material->course_id === $competency->course_id)
                        ->values();

                return [
                    'competency' => $competency,
                    'course' => $competency->course,
                    'total_questions' => $total,
                    'correct_count' => $correct,
                    'percentage' => $percentage,
                    'status' => $this->statusFor($percentage),
                    'recommended_materials' => $recommendedMaterials,
                    'remedial_quiz' => $quizzes->get($competency->id),
                ];
            })
            ->sortBy('percentage')
            ->values();
    }

    /**
     * Analisis penguasaan seluruh kelas pada satu mata kuliah.
     */
    public function classCompetencyBreakdown(Course $course): Collection
    {
        $studentIds = $course->enrollments()->pluck('student_id');

        $answers = Answer::query()
            ->with(['question.competency'])
            ->whereHas('quizAttempt', function ($query) use ($course, $studentIds) {
                $query->whereIn('student_id', $studentIds)
                    ->whereNotNull('score')
                    ->whereHas('quiz', fn ($quiz) => $quiz->where('course_id', $course->id));
            })
            ->get();

        return $answers
            ->filter(fn (Answer $answer) => $answer->question?->competency)
            ->groupBy(fn (Answer $answer) => $answer->question->competency->id)
            ->map(function (Collection $items) {
                /** @var Competency $competency */
                $competency = $items->first()->question->competency;

                $total = $items->count();
                $correct = $items->where('is_correct', true)->count();
                $percentage = $total > 0 ? (int) round(($correct / $total) * 100) : 0;

                return [
                    'competency' => $competency,
                    'total' => $total,
                    'correct' => $correct,
                    'percentage' => $percentage,
                    'status' => $this->statusFor($percentage),
                ];
            })
            ->sortBy('percentage')
            ->values();
    }

    /**
     * Rangkuman jumlah mahasiswa per status penguasaan untuk setiap kompetensi.
     *
     * Hanya mahasiswa yang terdaftar pada mata kuliah dan memiliki jawaban
     * pada attempt yang sudah dinilai yang ikut dihitung.
     */
    public function classStudentCompetencySummary(Course $course): Collection
    {
        $studentIds = $course->enrollments()->pluck('student_id');

        if ($studentIds->isEmpty()) {
            return collect();
        }

        $answers = Answer::query()
            ->with(['question.competency', 'quizAttempt'])
            ->whereHas('quizAttempt', function ($query) use ($course, $studentIds) {
                $query->whereIn('student_id', $studentIds)
                    ->whereNotNull('score')
                    ->whereHas('quiz', fn ($quiz) => $quiz->where('course_id', $course->id));
            })
            ->get()
            ->filter(fn (Answer $answer) => $answer->question?->competency !== null);

        $masteredLabel = config('lms.status_labels.mastered');
        $practiceLabel = config('lms.status_labels.practice');

        return $answers
            ->groupBy(fn (Answer $answer) => $answer->question->competency->id)
            ->map(function (Collection $items) use ($masteredLabel, $practiceLabel) {
                /** @var Competency $competency */
                $competency = $items->first()->question->competency;

                $studentStatuses = $items
                    ->groupBy(fn (Answer $answer) => $answer->quizAttempt->student_id)
                    ->map(function (Collection $studentAnswers) {
                        $total = $studentAnswers->count();
                        $correct = $studentAnswers->where('is_correct', true)->count();
                        $percentage = $total > 0 ? (int) round(($correct / $total) * 100) : 0;

                        return $this->statusFor($percentage);
                    });

                return [
                    'competency' => $competency,
                    'assessed_students' => $studentStatuses->count(),
                    'mastered_count' => $studentStatuses->filter(fn ($status) => $status === $masteredLabel)->count(),
                    'practice_count' => $studentStatuses->filter(fn ($status) => $status === $practiceLabel)->count(),
                    'not_mastered_count' => $studentStatuses->filter(fn ($status) => $status !== $masteredLabel && $status !== $practiceLabel)->count(),
                ];
            })
            ->sortBy(fn (array $item) => $item['assessed_students'] > 0
                ? $item['mastered_count'] / $item['assessed_students']
                : 0)
            ->values();
    }

    /**
     * Data lengkap dashboard dosen untuk satu atau beberapa mata kuliah.
     *
     * Semua agregasi dilakukan dalam satu alur dengan eager loading agar tidak
     * menimbulkan query berulang per mahasiswa atau per kompetensi.
     *
     * @param  Collection<int, Course>  $courses
     * @return array{
     *     summary: array{student_count: int, material_count: int, quiz_count: int, graded_attempt_count: int, ungraded_attempt_count: int, average_score: int|null, at_risk_student_count: int, assessed_student_count: int},
     *     attention_students: Collection<int, array{student: User, course: Course|null, average_score: int|null, graded_attempt_count: int, risk_level: string, risk_label: string, reason: string}>,
     *     weakest_competencies: Collection<int, array{competency: Competency, course: Course|null, total_questions: int, correct_count: int, percentage: int, status: string, assessed_students: int, mastered_count: int, practice_count: int, not_mastered_count: int}>,
     *     recommendations: Collection<int, array{competency: Competency, course: Course|null, text: string}>,
     *     status_distribution: array{mastered: int, practice: int, not_mastered: int},
     *     attempt_trend: Collection<int, array{label: string, count: int}>
     * }
     */
    public function lecturerDashboard(Collection $courses): array
    {
        $courses = $courses->filter()->values();
        $courseIds = $courses->pluck('id')->all();

        $empty = [
            'summary' => [
                'student_count' => 0,
                'material_count' => 0,
                'quiz_count' => 0,
                'graded_attempt_count' => 0,
                'ungraded_attempt_count' => 0,
                'average_score' => null,
                'at_risk_student_count' => 0,
                'assessed_student_count' => 0,
            ],
            'attention_students' => collect(),
            'weakest_competencies' => collect(),
            'recommendations' => collect(),
            'status_distribution' => [
                'mastered' => 0,
                'practice' => 0,
                'not_mastered' => 0,
            ],
            'attempt_trend' => collect(),
        ];

        if ($courseIds === []) {
            return $empty;
        }

        $coursesById = $courses->keyBy('id');

        $enrollments = Enrollment::query()
            ->whereIn('course_id', $courseIds)
            ->with('student:id,name,email')
            ->get();

        $students = $enrollments
            ->pluck('student')
            ->filter()
            ->unique('id')
            ->values()
            ->keyBy('id');

        $studentIds = $students->keys()->all();

        $studentCourseIds = $enrollments
            ->groupBy('student_id')
            ->map(fn (Collection $rows) => $rows->pluck('course_id')->unique()->values());

        $materialCount = Material::query()->whereIn('course_id', $courseIds)->count();
        $quizCount = Quiz::query()->whereIn('course_id', $courseIds)->count();

        $attempts = QuizAttempt::query()
            ->with('quiz:id,course_id')
            ->whereIn('student_id', $studentIds)
            ->whereHas('quiz', fn ($query) => $query->whereIn('course_id', $courseIds))
            ->get(['id', 'quiz_id', 'student_id', 'score', 'created_at']);

        $gradedAttempts = $attempts->whereNotNull('score');
        $ungradedAttemptCount = $attempts->whereNull('score')->count();
        $averageScore = $gradedAttempts->isNotEmpty()
            ? (int) round((float) $gradedAttempts->avg('score'))
            : null;

        $answers = Answer::query()
            ->with(['question.competency', 'quizAttempt'])
            ->whereHas('quizAttempt', function ($query) use ($studentIds, $courseIds) {
                $query->whereIn('student_id', $studentIds)
                    ->whereNotNull('score')
                    ->whereHas('quiz', fn ($quiz) => $quiz->whereIn('course_id', $courseIds));
            })
            ->get()
            ->filter(fn (Answer $answer) => $answer->question?->competency !== null);

        $competencyMetrics = $this->competencyMetricsForCourses($answers, $coursesById);
        $studentCompetencyStatuses = $this->studentCompetencyStatuses($answers);
        $gradedAttemptsByStudent = $gradedAttempts->groupBy('student_id');

        $studentRows = $students->map(function (User $student) use ($gradedAttemptsByStudent, $studentCompetencyStatuses, $studentCourseIds, $coursesById) {
            $studentAttempts = $gradedAttemptsByStudent->get($student->id, collect());
            $average = $studentAttempts->isNotEmpty()
                ? (int) round((float) $studentAttempts->avg('score'))
                : null;
            $competencyStatuses = $studentCompetencyStatuses->get($student->id, collect());
            $risk = $this->riskAssessment($average, $competencyStatuses);
            $courseId = $studentCourseIds->get($student->id)?->first();

            return [
                'student' => $student,
                'course' => $courseId ? $coursesById->get($courseId) : null,
                'average_score' => $average,
                'graded_attempt_count' => $studentAttempts->count(),
                'risk_level' => $risk['level'],
                'risk_label' => $risk['label'],
                'reason' => $risk['reason'],
            ];
        })->values();

        $statusDistribution = ['mastered' => 0, 'practice' => 0, 'not_mastered' => 0];

        foreach ($studentRows as $row) {
            if ($row['average_score'] === null) {
                continue;
            }

            $statusDistribution[$this->statusKey($this->statusFor($row['average_score']))]++;
        }

        $atRiskStudentCount = $studentRows
            ->filter(fn (array $row) => $row['risk_level'] !== 'baik')
            ->count();

        $attentionStudents = $studentRows
            ->filter(fn (array $row) => $row['risk_level'] !== 'baik')
            ->sortBy(fn (array $row) => sprintf(
                '%d-%04d-%s',
                $this->riskPriority($row['risk_level']),
                1000 - ($row['average_score'] ?? 1000),
                $row['student']->name
            ))
            ->take(3)
            ->values();

        $weakestCompetencies = $competencyMetrics->sortBy('percentage')->values();

        $recommendations = $weakestCompetencies
            ->filter(fn (array $item) => $item['not_mastered_count'] > 0)
            ->take(3)
            ->map(fn (array $item) => [
                'competency' => $item['competency'],
                'course' => $item['course'],
                'text' => sprintf(
                    '%d dari %d mahasiswa belum menguasai kompetensi %s.',
                    $item['not_mastered_count'],
                    $item['assessed_students'],
                    $item['competency']->name
                ),
            ])
            ->values();

        return [
            'summary' => [
                'student_count' => $students->count(),
                'material_count' => $materialCount,
                'quiz_count' => $quizCount,
                'graded_attempt_count' => $gradedAttempts->count(),
                'ungraded_attempt_count' => $ungradedAttemptCount,
                'average_score' => $averageScore,
                'at_risk_student_count' => $atRiskStudentCount,
                'assessed_student_count' => $studentRows
                    ->filter(fn (array $row) => $row['average_score'] !== null)
                    ->count(),
            ],
            'attention_students' => $attentionStudents,
            'weakest_competencies' => $weakestCompetencies,
            'recommendations' => $recommendations,
            'status_distribution' => $statusDistribution,
            'attempt_trend' => $this->lecturerAttemptTrend($attempts),
        ];
    }

    /**
     * Ringkasan agregat untuk daftar dan detail mata kuliah dosen.
     *
     * Seluruh data dimuat sekaligus untuk semua mata kuliah agar tidak ada
     * query tambahan per kartu mata kuliah.
     *
     * @param  Collection<int, Course>  $courses
     * @return Collection<int, array{course: Course, student_count: int, material_count: int, quiz_count: int, average_score: int|null, at_risk_student_count: int, status_distribution: array{mastered: int, practice: int, not_mastered: int}, has_attempt_history: bool}>
     */
    public function lecturerCourseSummaries(Collection $courses): Collection
    {
        $courses = $courses->filter()->unique('id')->values();
        $courseIds = $courses->pluck('id')->all();

        if ($courseIds === []) {
            return collect();
        }

        $enrollments = Enrollment::query()
            ->whereIn('course_id', $courseIds)
            ->with('student:id,name,email')
            ->get()
            ->groupBy('course_id');

        $materialCounts = Material::query()
            ->whereIn('course_id', $courseIds)
            ->selectRaw('course_id, count(*) as aggregate')
            ->groupBy('course_id')
            ->pluck('aggregate', 'course_id');

        $quizCounts = Quiz::query()
            ->whereIn('course_id', $courseIds)
            ->selectRaw('course_id, count(*) as aggregate')
            ->groupBy('course_id')
            ->pluck('aggregate', 'course_id');

        $attempts = QuizAttempt::query()
            ->with('quiz:id,course_id')
            ->whereHas('quiz', fn ($query) => $query->whereIn('course_id', $courseIds))
            ->get(['id', 'quiz_id', 'student_id', 'score']);

        $attemptsByCourse = $attempts->groupBy(
            fn (QuizAttempt $attempt) => $attempt->quiz?->course_id
        );
        $gradedAttempts = $attempts->whereNotNull('score');

        $answers = Answer::query()
            ->with(['question.competency', 'quizAttempt'])
            ->whereIn('quiz_attempt_id', $gradedAttempts->pluck('id'))
            ->get()
            ->filter(fn (Answer $answer) => $answer->question?->competency !== null);

        $answersByCourse = $answers->groupBy(
            fn (Answer $answer) => $answer->question->competency->course_id
        );

        return $courses->map(function (Course $course) use ($enrollments, $attemptsByCourse, $answersByCourse, $materialCounts, $quizCounts) {
            $courseEnrollments = $enrollments->get($course->id, collect());
            $students = $courseEnrollments
                ->pluck('student')
                ->filter()
                ->unique('id')
                ->values()
                ->keyBy('id');

            $courseAttempts = $attemptsByCourse->get($course->id, collect());
            $courseGradedAttempts = $courseAttempts
                ->whereNotNull('score')
                ->filter(fn (QuizAttempt $attempt) => $students->has($attempt->student_id))
                ->values();

            $courseAnswers = $answersByCourse->get($course->id, collect())
                ->filter(fn (Answer $answer) => $students->has($answer->quizAttempt->student_id))
                ->values();

            $competencyStatuses = $this->studentCompetencyStatuses($courseAnswers);
            $gradedAttemptsByStudent = $courseGradedAttempts->groupBy('student_id');

            $studentRows = $students->map(function (User $student) use ($gradedAttemptsByStudent, $competencyStatuses) {
                $studentAttempts = $gradedAttemptsByStudent->get($student->id, collect());
                $average = $studentAttempts->isNotEmpty()
                    ? (int) round((float) $studentAttempts->avg('score'))
                    : null;
                $risk = $this->riskAssessment(
                    $average,
                    $competencyStatuses->get($student->id, collect())
                );

                return [
                    'average_score' => $average,
                    'risk_level' => $risk['level'],
                ];
            });

            $statusDistribution = ['mastered' => 0, 'practice' => 0, 'not_mastered' => 0];

            foreach ($studentRows as $row) {
                if ($row['average_score'] === null) {
                    continue;
                }

                $statusDistribution[$this->statusKey($this->statusFor($row['average_score']))]++;
            }

            return [
                'course' => $course,
                'student_count' => $students->count(),
                'material_count' => (int) $materialCounts->get($course->id, 0),
                'quiz_count' => (int) $quizCounts->get($course->id, 0),
                'average_score' => $courseGradedAttempts->isNotEmpty()
                    ? (int) round((float) $courseGradedAttempts->avg('score'))
                    : null,
                'at_risk_student_count' => $studentRows
                    ->filter(fn (array $row) => $row['risk_level'] !== 'baik')
                    ->count(),
                'status_distribution' => $statusDistribution,
                'has_attempt_history' => $courseAttempts->isNotEmpty(),
            ];
        })->values();
    }

    /**
     * Analisis kelas lengkap untuk halaman Analisis Kelas.
     *
     * Seluruh data dimuat per kumpulan mata kuliah agar tidak ada query
     * tambahan per mahasiswa atau per kompetensi.
     *
     * @param  Collection<int, Course>  $courses
     * @return Collection<int, array{
     *     course: Course,
     *     has_graded_attempts: bool,
     *     summary: array{student_count: int, graded_student_count: int, average_score: int|null, at_risk_student_count: int, assessed_student_count: int},
     *     students: Collection<int, array{student: User, average_score: int|null, risk_level: string, risk_label: string, cells: Collection<int, array{percentage: int|null, status: string|null}>}>,
     *     competencies: Collection<int, Competency>,
     *     competency_metrics: Collection<int, array{competency: Competency, total_answers: int, correct_answers: int, percentage: int, status: string, assessed_students: int, mastered_count: int, practice_count: int, not_mastered_count: int, materials: Collection<int, Material>, remedial_quiz: Quiz|null}>,
     *     recommendations: Collection<int, array{competency: Competency, text: string, affected_students: int, assessed_students: int, materials: Collection<int, Material>, remedial_quiz: Quiz|null}>,
     *     status_distribution: array{mastered: int, practice: int, not_mastered: int}
     * }>
     */
    public function classAnalysis(Collection $courses): Collection
    {
        $courses = $courses->filter()->unique('id')->values();
        $courseIds = $courses->pluck('id')->all();

        if ($courseIds === []) {
            return collect();
        }

        $enrollments = Enrollment::query()
            ->whereIn('course_id', $courseIds)
            ->with('student:id,name,email')
            ->get()
            ->groupBy('course_id');

        $competencies = Competency::query()
            ->whereIn('course_id', $courseIds)
            ->orderBy('name')
            ->get()
            ->groupBy('course_id');

        $attempts = QuizAttempt::query()
            ->whereNotNull('score')
            ->whereHas('quiz', fn ($query) => $query->whereIn('course_id', $courseIds))
            ->with([
                'quiz:id,course_id,title',
                'answers:id,quiz_attempt_id,question_id,is_correct',
                'answers.question:id,competency_id',
                'answers.question.competency:id,course_id,name',
            ])
            ->get(['id', 'quiz_id', 'student_id', 'score']);

        $attemptsByCourse = $attempts->groupBy(
            fn (QuizAttempt $attempt) => $attempt->quiz?->course_id
        );

        $materials = Material::query()
            ->whereIn('course_id', $courseIds)
            ->orderBy('title')
            ->get(['id', 'course_id', 'competency_id', 'title'])
            ->groupBy('course_id');

        $quizzes = Quiz::query()
            ->whereIn('course_id', $courseIds)
            ->with('questions:id,quiz_id,competency_id')
            ->orderBy('title')
            ->get(['id', 'course_id', 'title'])
            ->groupBy('course_id');

        $masteredThreshold = $this->thresholds()['mastered'];
        $masteredLabel = config('lms.status_labels.mastered');
        $practiceLabel = config('lms.status_labels.practice');
        $notMasteredLabel = config('lms.status_labels.not_mastered');

        return $courses->map(function (Course $course) use (
            $enrollments,
            $competencies,
            $attemptsByCourse,
            $materials,
            $quizzes,
            $masteredThreshold,
            $masteredLabel,
            $practiceLabel,
            $notMasteredLabel
        ) {
            $courseEnrollments = $enrollments->get($course->id, collect());
            $students = $courseEnrollments
                ->pluck('student')
                ->filter()
                ->unique('id')
                ->sortBy('name')
                ->values();

            $studentsById = $students->keyBy('id');
            $courseCompetencies = $competencies->get($course->id, collect())->values();
            $courseAttempts = $attemptsByCourse->get($course->id, collect())
                ->filter(fn (QuizAttempt $attempt) => $studentsById->has($attempt->student_id))
                ->values();
            $courseAttemptsByStudent = $courseAttempts->groupBy('student_id');
            $courseMaterials = $materials->get($course->id, collect())->groupBy('competency_id');
            $courseQuizzes = $quizzes->get($course->id, collect());
            $competencyAnswerTotals = $courseAttempts
                ->flatMap(fn (QuizAttempt $attempt) => $attempt->answers)
                ->filter(fn (Answer $answer) => $answer->question?->competency !== null)
                ->groupBy(fn (Answer $answer) => $answer->question->competency_id)
                ->map(fn (Collection $answers) => [
                    'total' => $answers->count(),
                    'correct' => $answers->where('is_correct', true)->count(),
                ]);

            $studentRows = $students->map(function (User $student) use (
                $courseAttemptsByStudent,
                $courseCompetencies
            ) {
                $studentAttempts = $courseAttemptsByStudent->get($student->id, collect());
                $scores = $studentAttempts->pluck('score')->filter(fn ($score) => $score !== null);
                $averageScore = $scores->isNotEmpty()
                    ? (int) round((float) $scores->avg())
                    : null;

                $answers = $studentAttempts
                    ->flatMap(fn (QuizAttempt $attempt) => $attempt->answers)
                    ->filter(fn (Answer $answer) => $answer->question?->competency !== null);

                $answersByCompetency = $answers->groupBy(
                    fn (Answer $answer) => $answer->question->competency_id
                );

                $cells = $courseCompetencies->mapWithKeys(function (Competency $competency) use ($answersByCompetency) {
                    $items = $answersByCompetency->get($competency->id, collect());

                    if ($items->isEmpty()) {
                        return [$competency->id => [
                            'percentage' => null,
                            'status' => null,
                        ]];
                    }

                    $total = $items->count();
                    $correct = $items->where('is_correct', true)->count();
                    $percentage = $total > 0 ? (int) round(($correct / $total) * 100) : 0;

                    return [$competency->id => [
                        'percentage' => $percentage,
                        'status' => $this->statusFor($percentage),
                    ]];
                });

                $competencyStatuses = $cells
                    ->filter(fn (array $cell) => $cell['status'] !== null)
                    ->map(fn (array $cell) => [
                        'percentage' => $cell['percentage'],
                        'status' => $cell['status'],
                    ])
                    ->values();

                $risk = $this->riskAssessment($averageScore, $competencyStatuses);

                return [
                    'student' => $student,
                    'average_score' => $averageScore,
                    'risk_level' => $risk['level'],
                    'risk_label' => $risk['label'],
                    'cells' => $cells,
                ];
            })->values();

            $statusDistribution = ['mastered' => 0, 'practice' => 0, 'not_mastered' => 0];

            foreach ($studentRows as $row) {
                if ($row['average_score'] === null) {
                    continue;
                }

                $statusDistribution[$this->statusKey($this->statusFor($row['average_score']))]++;
            }

            $competencyMetrics = $courseCompetencies->map(function (Competency $competency) use (
                $studentRows,
                $courseMaterials,
                $courseQuizzes,
                $competencyAnswerTotals,
                $masteredLabel,
                $practiceLabel,
                $notMasteredLabel
            ) {
                $assessedCells = $studentRows
                    ->map(fn (array $row) => $row['cells']->get($competency->id))
                    ->filter(fn ($cell) => $cell !== null && $cell['percentage'] !== null)
                    ->values();

                $assessedCount = $assessedCells->count();
                $percentage = $assessedCount > 0
                    ? (int) round((float) $assessedCells->avg('percentage'))
                    : null;
                $answerTotals = $competencyAnswerTotals->get($competency->id, [
                    'total' => 0,
                    'correct' => 0,
                ]);

                $materials = $courseMaterials->get($competency->id, collect())->values();
                $remedialQuiz = $courseQuizzes->first(fn (Quiz $quiz) => $quiz->questions->contains(
                    fn ($question) => $question->competency_id === $competency->id
                ));

                return [
                    'competency' => $competency,
                    'total_answers' => $answerTotals['total'],
                    'correct_answers' => $answerTotals['correct'],
                    'percentage' => $percentage ?? 0,
                    'status' => $this->statusFor($percentage ?? 0),
                    'assessed_students' => $assessedCount,
                    'mastered_count' => $assessedCells->filter(fn (array $cell) => $cell['status'] === $masteredLabel)->count(),
                    'practice_count' => $assessedCells->filter(fn (array $cell) => $cell['status'] === $practiceLabel)->count(),
                    'not_mastered_count' => $assessedCells->filter(fn (array $cell) => $cell['status'] === $notMasteredLabel)->count(),
                    'materials' => $materials,
                    'remedial_quiz' => $remedialQuiz,
                ];
            })->filter(fn (array $metric) => $metric['assessed_students'] > 0)
                ->sortBy('percentage')
                ->values();

            $recommendations = $competencyMetrics
                ->filter(fn (array $metric) => $metric['percentage'] < $masteredThreshold)
                ->take(3)
                ->map(function (array $metric) {
                    $affectedStudents = $metric['assessed_students'] - $metric['mastered_count'];

                    return [
                        'competency' => $metric['competency'],
                        'affected_students' => $affectedStudents,
                        'assessed_students' => $metric['assessed_students'],
                        'text' => sprintf(
                            '%d dari %d mahasiswa belum mencapai target %s pada kompetensi %s.',
                            $affectedStudents,
                            $metric['assessed_students'],
                            config('lms.status_labels.mastered'),
                            $metric['competency']->name
                        ),
                        'materials' => $metric['materials'],
                        'remedial_quiz' => $metric['remedial_quiz'],
                    ];
                })
                ->values();

            return [
                'course' => $course,
                'has_graded_attempts' => $courseAttempts->isNotEmpty(),
                'summary' => [
                    'student_count' => $students->count(),
                    'graded_student_count' => $studentRows
                        ->filter(fn (array $row) => $row['average_score'] !== null)
                        ->count(),
                    'average_score' => $courseAttempts->isNotEmpty()
                        ? (int) round((float) $courseAttempts->avg('score'))
                        : null,
                    'at_risk_student_count' => $studentRows
                        ->filter(fn (array $row) => $row['risk_level'] !== 'baik')
                        ->count(),
                    'assessed_student_count' => $studentRows
                        ->filter(fn (array $row) => $row['average_score'] !== null)
                        ->count(),
                ],
                'students' => $studentRows,
                'competencies' => $courseCompetencies,
                'competency_metrics' => $competencyMetrics,
                'recommendations' => $recommendations,
                'status_distribution' => $statusDistribution,
            ];
        })->values();
    }

    /**
     * Daftar mahasiswa pada mata kuliah milik dosen.
     *
     * @param  Collection<int, Course>  $courses
     * @return LengthAwarePaginator<int, array{student: User, average_score: int|null, risk_level: string, risk_label: string, reason: string, courses: Collection<int, Course>}>
     */
    public function lecturerStudents(Collection $courses, string $search = '', ?string $status = null): LengthAwarePaginator
    {
        $courses = $courses->filter()->unique('id')->values();
        $courseIds = $courses->pluck('id')->all();

        if ($courseIds === []) {
            return $this->paginateStudentRows(collect());
        }

        $students = User::query()
            ->whereHas('enrollments', fn ($query) => $query->whereIn('course_id', $courseIds))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        if ($students->isEmpty()) {
            return $this->paginateStudentRows(collect());
        }

        $studentIds = $students->pluck('id')->all();
        $coursesById = $courses->keyBy('id');

        $statusesByStudent = $this->studentCompetencyStatusesFor($students, $courses);

        $averages = QuizAttempt::query()
            ->whereIn('student_id', $studentIds)
            ->whereNotNull('score')
            ->whereHas('quiz', fn ($query) => $query->whereIn('course_id', $courseIds))
            ->selectRaw('student_id, AVG(score) as average_score')
            ->groupBy('student_id')
            ->get()
            ->keyBy('student_id');

        $enrollmentsByStudent = Enrollment::query()
            ->whereIn('student_id', $studentIds)
            ->whereIn('course_id', $courseIds)
            ->get(['student_id', 'course_id'])
            ->groupBy('student_id');

        $rows = $students->map(function (User $student) use (
            $statusesByStudent,
            $averages,
            $enrollmentsByStudent,
            $coursesById
        ) {
            $statuses = $statusesByStudent->get($student->id, collect());
            $average = $averages->get($student->id)?->average_score;
            $averageScore = $average !== null ? (int) round((float) $average) : null;
            $risk = $this->riskAssessment($averageScore, $statuses);

            $studentCourses = $enrollmentsByStudent
                ->get($student->id, collect())
                ->map(fn (Enrollment $enrollment) => $coursesById->get($enrollment->course_id))
                ->filter()
                ->unique('id')
                ->sortBy('name')
                ->values();

            return [
                'student' => $student,
                'average_score' => $averageScore,
                'risk_level' => $risk['level'],
                'risk_label' => $risk['label'],
                'reason' => $this->riskReason($averageScore, $statuses),
                'courses' => $studentCourses,
                'risk_priority' => $this->riskPriority($risk['level']),
            ];
        });

        if (in_array($status, ['risiko_tinggi', 'waspada', 'baik'], true)) {
            $rows = $rows->where('risk_level', $status)->values();
        }

        $rows = $rows
            ->sort(function (array $left, array $right): int {
                $risk = $left['risk_priority'] <=> $right['risk_priority'];

                if ($risk !== 0) {
                    return $risk;
                }

                $average = ($left['average_score'] ?? PHP_INT_MAX) <=> ($right['average_score'] ?? PHP_INT_MAX);

                if ($average !== 0) {
                    return $average;
                }

                return $left['student']->name <=> $right['student']->name;
            })
            ->values()
            ->map(function (array $row): array {
                unset($row['risk_priority']);

                return $row;
            });

        return $this->paginateStudentRows($rows);
    }

    /**
     * Status penguasaan per kompetensi untuk sekumpulan mahasiswa.
     *
     * @param  Collection<int, User>  $students
     * @param  Collection<int, Course>  $courses
     * @return Collection<int, Collection<int, array{percentage: int, status: string}>>
     */
    public function studentCompetencyStatusesFor(Collection $students, Collection $courses): Collection
    {
        $studentIds = $students->pluck('id')->filter()->unique()->values();
        $courseIds = $courses->pluck('id')->filter()->unique()->values();

        if ($studentIds->isEmpty() || $courseIds->isEmpty()) {
            return collect();
        }

        return Answer::query()
            ->join('quiz_attempts', 'quiz_attempts.id', '=', 'answers.quiz_attempt_id')
            ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->join('questions', 'questions.id', '=', 'answers.question_id')
            ->whereIn('quiz_attempts.student_id', $studentIds)
            ->whereNotNull('quiz_attempts.score')
            ->whereNotNull('questions.competency_id')
            ->whereIn('quizzes.course_id', $courseIds)
            ->get([
                'quiz_attempts.student_id as student_id',
                'questions.competency_id as competency_id',
                'answers.is_correct',
            ])
            ->groupBy('student_id')
            ->map(function (Collection $answers): Collection {
                return $answers
                    ->groupBy('competency_id')
                    ->map(function (Collection $items): array {
                        $total = $items->count();
                        $correct = $items->where('is_correct', true)->count();
                        $percentage = $total > 0 ? (int) round(($correct / $total) * 100) : 0;

                        return [
                            'percentage' => $percentage,
                            'status' => $this->statusFor($percentage),
                        ];
                    })
                    ->values();
            });
    }

    /**
     * Tentukan tingkat risiko mahasiswa dari rata-rata nilai dan status kompetensi.
     *
     * Aturan ini tidak disimpan ke basis data; nilainya dihitung ulang setiap
     * dashboard dimuat.
     *
     * @param  Collection<int, array{percentage: int, status: string}>  $competencyStatuses
     * @return array{level: string, label: string, reason: string}
     */
    public function riskAssessment(?int $averageScore, Collection $competencyStatuses): array
    {
        $thresholds = $this->thresholds();
        $masteredLabel = config('lms.status_labels.mastered');
        $practiceLabel = config('lms.status_labels.practice');
        $notMasteredLabel = config('lms.status_labels.not_mastered');

        $notMasteredCount = $competencyStatuses->where('status', $notMasteredLabel)->count();
        $practiceCount = $competencyStatuses->where('status', $practiceLabel)->count();

        $reasons = [];

        if ($averageScore !== null && $averageScore < $thresholds['practice']) {
            $reasons[] = sprintf(
                'Rata-rata nilai %d di bawah ambang %d.',
                $averageScore,
                $thresholds['practice']
            );
        } elseif ($averageScore !== null && $averageScore < $thresholds['mastered']) {
            $reasons[] = sprintf(
                'Rata-rata nilai %d di bawah ambang %d.',
                $averageScore,
                $thresholds['mastered']
            );
        }

        if ($notMasteredCount > 0) {
            $reasons[] = sprintf('%d kompetensi berstatus %s.', $notMasteredCount, $notMasteredLabel);
        }

        if ($practiceCount > 0) {
            $reasons[] = sprintf('%d kompetensi berstatus %s.', $practiceCount, $practiceLabel);
        }

        if (($averageScore !== null && $averageScore < $thresholds['practice']) || $notMasteredCount > 0) {
            return [
                'level' => 'risiko_tinggi',
                'label' => 'Risiko tinggi',
                'reason' => implode(' ', $reasons),
            ];
        }

        if (($averageScore !== null && $averageScore < $thresholds['mastered']) || $practiceCount > 0) {
            return [
                'level' => 'waspada',
                'label' => 'Waspada',
                'reason' => implode(' ', $reasons),
            ];
        }

        return [
            'level' => 'baik',
            'label' => 'Baik',
            'reason' => 'Rata-rata nilai dan penguasaan kompetensi berada pada ambang aman.',
        ];
    }

    /**
     * Agregasi penguasaan per kompetensi untuk kumpulan jawaban yang sudah dimuat.
     *
     * @param  Collection<int, Answer>  $answers
     * @param  Collection<int, Course>  $coursesById
     * @return Collection<int, array{competency: Competency, course: Course|null, total_questions: int, correct_count: int, percentage: int, status: string, assessed_students: int, mastered_count: int, practice_count: int, not_mastered_count: int}>
     */
    protected function competencyMetricsForCourses(Collection $answers, Collection $coursesById): Collection
    {
        $masteredLabel = config('lms.status_labels.mastered');
        $practiceLabel = config('lms.status_labels.practice');

        return $answers
            ->groupBy(fn (Answer $answer) => $answer->question->competency_id)
            ->map(function (Collection $items) use ($coursesById, $masteredLabel, $practiceLabel) {
                /** @var Competency $competency */
                $competency = $items->first()->question->competency;

                $total = $items->count();
                $correct = $items->where('is_correct', true)->count();
                $percentage = $total > 0 ? (int) round(($correct / $total) * 100) : 0;

                $studentStatuses = $items
                    ->groupBy(fn (Answer $answer) => $answer->quizAttempt->student_id)
                    ->map(function (Collection $studentAnswers) {
                        $studentTotal = $studentAnswers->count();
                        $studentCorrect = $studentAnswers->where('is_correct', true)->count();
                        $studentPercentage = $studentTotal > 0
                            ? (int) round(($studentCorrect / $studentTotal) * 100)
                            : 0;

                        return $this->statusFor($studentPercentage);
                    });

                return [
                    'competency' => $competency,
                    'course' => $coursesById->get($competency->course_id),
                    'total_questions' => $total,
                    'correct_count' => $correct,
                    'percentage' => $percentage,
                    'status' => $this->statusFor($percentage),
                    'assessed_students' => $studentStatuses->count(),
                    'mastered_count' => $studentStatuses->filter(fn (string $status) => $status === $masteredLabel)->count(),
                    'practice_count' => $studentStatuses->filter(fn (string $status) => $status === $practiceLabel)->count(),
                    'not_mastered_count' => $studentStatuses
                        ->filter(fn (string $status) => $status !== $masteredLabel && $status !== $practiceLabel)
                        ->count(),
                ];
            })
            ->sortBy('percentage')
            ->values();
    }

    /**
     * Status penguasaan per kompetensi untuk setiap mahasiswa.
     *
     * @param  Collection<int, Answer>  $answers
     * @return Collection<int, Collection<int, array{percentage: int, status: string}>>
     */
    protected function studentCompetencyStatuses(Collection $answers): Collection
    {
        return $answers
            ->groupBy(fn (Answer $answer) => $answer->quizAttempt->student_id)
            ->map(function (Collection $studentAnswers) {
                return $studentAnswers
                    ->groupBy(fn (Answer $answer) => $answer->question->competency_id)
                    ->map(function (Collection $items) {
                        $total = $items->count();
                        $correct = $items->where('is_correct', true)->count();
                        $percentage = $total > 0 ? (int) round(($correct / $total) * 100) : 0;

                        return [
                            'percentage' => $percentage,
                            'status' => $this->statusFor($percentage),
                        ];
                    })
                    ->values();
            });
    }

    /**
     * Tren jumlah percobaan kuis dalam 14 hari terakhir.
     *
     * @param  Collection<int, QuizAttempt>  $attempts
     * @return Collection<int, array{label: string, count: int}>
     */
    protected function lecturerAttemptTrend(Collection $attempts): Collection
    {
        $start = now()->subDays(13)->startOfDay();

        return collect(range(0, 13))
            ->map(function (int $offset) use ($start, $attempts) {
                $date = $start->copy()->addDays($offset);

                return [
                    'label' => $date->format('d M'),
                    'count' => $attempts
                        ->filter(fn (QuizAttempt $attempt) => $attempt->created_at?->isSameDay($date))
                        ->count(),
                ];
            });
    }

    /**
     * Petakan label status ke kunci distribusi.
     */
    protected function statusKey(string $status): string
    {
        $masteredLabel = config('lms.status_labels.mastered');
        $practiceLabel = config('lms.status_labels.practice');

        return match ($status) {
            $masteredLabel => 'mastered',
            $practiceLabel => 'practice',
            default => 'not_mastered',
        };
    }

    /**
     * Ringkasan penyebab risiko dalam satu kalimat.
     *
     * @param  Collection<int, array{percentage: int, status: string}>  $competencyStatuses
     */
    protected function riskReason(?int $averageScore, Collection $competencyStatuses): string
    {
        $thresholds = $this->thresholds();
        $notMasteredCount = $competencyStatuses
            ->where('status', config('lms.status_labels.not_mastered'))
            ->count();
        $practiceCount = $competencyStatuses
            ->where('status', config('lms.status_labels.practice'))
            ->count();

        if ($averageScore === null) {
            return 'Belum ada nilai kuis yang tercatat.';
        }

        if ($averageScore < $thresholds['practice']) {
            return $notMasteredCount > 0
                ? sprintf(
                    'Rata-rata nilai %d di bawah ambang %d dan %d kompetensi belum dikuasai.',
                    $averageScore,
                    $thresholds['practice'],
                    $notMasteredCount
                )
                : sprintf('Rata-rata nilai %d di bawah ambang %d.', $averageScore, $thresholds['practice']);
        }

        if ($averageScore < $thresholds['mastered']) {
            return $practiceCount > 0
                ? sprintf(
                    'Rata-rata nilai %d di bawah ambang %d dan %d kompetensi masih perlu latihan.',
                    $averageScore,
                    $thresholds['mastered'],
                    $practiceCount
                )
                : sprintf('Rata-rata nilai %d di bawah ambang %d.', $averageScore, $thresholds['mastered']);
        }

        if ($notMasteredCount > 0) {
            return sprintf('%d kompetensi belum dikuasai.', $notMasteredCount);
        }

        if ($practiceCount > 0) {
            return sprintf('%d kompetensi masih perlu latihan.', $practiceCount);
        }

        return 'Rata-rata nilai dan penguasaan kompetensi berada pada ambang aman.';
    }

    /**
     * @param  Collection<int, array{student: User, average_score: int|null, risk_level: string, risk_label: string, reason: string, courses: Collection<int, Course>}>  $rows
     * @return LengthAwarePaginator<int, array{student: User, average_score: int|null, risk_level: string, risk_label: string, reason: string, courses: Collection<int, Course>}>
     */
    protected function paginateStudentRows(Collection $rows): LengthAwarePaginator
    {
        $perPage = 15;
        $page = Paginator::resolveCurrentPage();

        return (new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath()]
        ))->withQueryString();
    }

    /**
     * Prioritas urutan tingkat risiko.
     */
    protected function riskPriority(string $riskLevel): int
    {
        return match ($riskLevel) {
            'risiko_tinggi' => 0,
            'waspada' => 1,
            default => 2,
        };
    }

    /**
     * Jumlah mahasiswa terdaftar yang memiliki attempt kuis bernilai.
     */
    public function gradedStudentCount(Course $course): int
    {
        return QuizAttempt::query()
            ->whereNotNull('score')
            ->whereIn('student_id', $course->enrollments()->select('student_id'))
            ->whereHas('quiz', fn ($query) => $query->where('course_id', $course->id))
            ->distinct('student_id')
            ->count('student_id');
    }

    /**
     * Materi rekomendasi untuk kompetensi yang belum dikuasai.
     */
    protected function recommendedMaterials(Competency $competency, int $percentage): Collection
    {
        if ($percentage >= $this->thresholds()['mastered']) {
            return collect();
        }

        return Material::query()
            ->where('competency_id', $competency->id)
            ->where('course_id', $competency->course_id)
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Kuis remedial (kuis pada mata kuliah yang sama) untuk kompetensi tertentu.
     */
    protected function remedialQuizFor(Competency $competency): ?Quiz
    {
        return Quiz::query()
            ->where('course_id', $competency->course_id)
            ->whereHas('questions', fn ($query) => $query->where('competency_id', $competency->id))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();
    }
}
