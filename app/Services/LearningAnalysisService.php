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
                    'course' => $competency->course,
                    'total_questions' => $total,
                    'correct_count' => $correct,
                    'percentage' => $percentage,
                    'status' => $this->statusFor($percentage),
                    'recommended_materials' => $this->recommendedMaterials($competency, $percentage),
                    'remedial_quiz' => $this->remedialQuizFor($competency),
                ];
            })
            ->sortBy('percentage')
            ->values();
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

        return $courses->map(function (Course $course) use ($student) {
            $competencies = $this->competencyBreakdown($student, $course);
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
            'attempt_trend' => $this->attemptTrend($attempts),
        ];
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
    protected function attemptTrend(Collection $attempts): Collection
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
            ->first();
    }
}
