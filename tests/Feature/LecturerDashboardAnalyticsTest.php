<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\LearningAnalysisService;

function makeDashboardAnalyticsCourse(User $lecturer, string $code = 'ANALYTICS-01'): array
{
    $course = Course::create([
        'lecturer_id' => $lecturer->id,
        'name' => 'Mata Kuliah Analitik',
        'code' => $code,
        'description' => 'Mata kuliah untuk menguji metrik dashboard dosen.',
    ]);

    $competencyA = $course->competencies()->create(['name' => 'Kompetensi A']);
    $competencyB = $course->competencies()->create(['name' => 'Kompetensi B']);

    $course->materials()->create([
        'competency_id' => $competencyA->id,
        'title' => 'Materi Analitik',
    ]);

    $quiz = $course->quizzes()->create([
        'title' => 'Kuis Analitik',
        'description' => 'Kuis untuk menguji metrik dashboard dosen.',
    ]);

    foreach ([$competencyA, $competencyB] as $competency) {
        for ($number = 1; $number <= 3; $number++) {
            $question = $quiz->questions()->create([
                'competency_id' => $competency->id,
                'question' => 'Soal '.$number.' '.$competency->name,
            ]);

            $question->options()->create([
                'option' => 'Jawaban benar',
                'is_correct' => true,
            ]);

            $question->options()->create([
                'option' => 'Jawaban salah',
                'is_correct' => false,
            ]);
        }
    }

    return [$course, $competencyA, $competencyB, $quiz];
}

function recordDashboardAnalyticsAttempt(User $student, Quiz $quiz, array $correctCompetencyIds, ?int $score): QuizAttempt
{
    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => $score,
    ]);

    if ($score === null) {
        return $attempt;
    }

    $questions = $quiz->questions()->with('options')->get();

    foreach ($questions as $question) {
        $isCorrect = in_array($question->competency_id, $correctCompetencyIds, true);
        $option = $question->options->firstWhere('is_correct', $isCorrect);

        $attempt->answers()->create([
            'question_id' => $question->id,
            'option_id' => $option->id,
            'is_correct' => $isCorrect,
        ]);
    }

    return $attempt;
}

it('applies the documented risk rules at the threshold boundaries', function () {
    $service = app(LearningAnalysisService::class);

    $notMastered = collect([
        ['percentage' => 40, 'status' => config('lms.status_labels.not_mastered')],
    ]);
    $practice = collect([
        ['percentage' => 70, 'status' => config('lms.status_labels.practice')],
    ]);

    expect($service->riskAssessment(59, collect())['level'])->toBe('risiko_tinggi')
        ->and($service->riskAssessment(60, collect())['level'])->toBe('waspada')
        ->and($service->riskAssessment(79, collect())['level'])->toBe('waspada')
        ->and($service->riskAssessment(80, collect())['level'])->toBe('baik')
        ->and($service->riskAssessment(90, $notMastered)['level'])->toBe('risiko_tinggi')
        ->and($service->riskAssessment(90, $practice)['level'])->toBe('waspada')
        ->and($service->riskAssessment(null, collect())['level'])->toBe('baik');
});

it('builds lecturer dashboard metrics from graded attempts and competency answers', function () {
    $lecturer = User::factory()->dosen()->create();
    $studentA = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Baik']);
    $studentB = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Berisiko']);

    [$course, $competencyA, $competencyB, $quiz] = makeDashboardAnalyticsCourse($lecturer);

    foreach ([$studentA, $studentB] as $student) {
        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    recordDashboardAnalyticsAttempt($studentA, $quiz, [$competencyA->id, $competencyB->id], 100);
    recordDashboardAnalyticsAttempt($studentB, $quiz, [$competencyA->id], 50);
    recordDashboardAnalyticsAttempt($studentB, $quiz, [], null);

    $dashboard = app(LearningAnalysisService::class)->lecturerDashboard(collect([$course]));

    expect($dashboard['summary'])->toMatchArray([
        'student_count' => 2,
        'material_count' => 1,
        'quiz_count' => 1,
        'graded_attempt_count' => 2,
        'ungraded_attempt_count' => 1,
        'average_score' => 75,
        'at_risk_student_count' => 1,
        'assessed_student_count' => 2,
    ])
        ->and($dashboard['status_distribution'])->toBe([
            'mastered' => 1,
            'practice' => 0,
            'not_mastered' => 1,
        ])
        ->and($dashboard['attention_students'])->toHaveCount(1)
        ->and($dashboard['attention_students']->first()['student']->is($studentB))->toBeTrue()
        ->and($dashboard['attention_students']->first()['reason'])
        ->toContain('Rata-rata nilai 50 di bawah ambang 60.')
        ->toContain('1 kompetensi berstatus Belum Dikuasai.')
        ->and($dashboard['weakest_competencies']->first()['competency']->is($competencyB))->toBeTrue()
        ->and($dashboard['weakest_competencies']->first()['percentage'])->toBe(50)
        ->and($dashboard['recommendations']->first()['text'])
        ->toBe('1 dari 2 mahasiswa belum menguasai kompetensi Kompetensi B.')
        ->and($dashboard['attempt_trend'])->toHaveCount(14)
        ->and($dashboard['attempt_trend']->sum('count'))->toBe(3);
});

it('limits dashboard metrics to the selected courses', function () {
    $lecturer = User::factory()->dosen()->create();
    $studentA = User::factory()->mahasiswa()->create();
    $studentB = User::factory()->mahasiswa()->create();

    [$courseA, $competencyA, $competencyB, $quizA] = makeDashboardAnalyticsCourse($lecturer, 'ANALYTICS-A');
    [$courseB] = makeDashboardAnalyticsCourse($lecturer, 'ANALYTICS-B');

    foreach ([$studentA, $studentB] as $student) {
        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $courseA->id,
        ]);
    }

    Enrollment::create([
        'student_id' => $studentA->id,
        'course_id' => $courseB->id,
    ]);

    recordDashboardAnalyticsAttempt($studentA, $quizA, [$competencyA->id, $competencyB->id], 100);

    $dashboard = app(LearningAnalysisService::class)->lecturerDashboard(collect([$courseA]));

    expect($dashboard['summary']['student_count'])->toBe(2)
        ->and($dashboard['summary']['graded_attempt_count'])->toBe(1)
        ->and($dashboard['summary']['quiz_count'])->toBe(1);

    $emptyDashboard = app(LearningAnalysisService::class)->lecturerDashboard(collect());

    expect($emptyDashboard['summary']['student_count'])->toBe(0)
        ->and($emptyDashboard['attention_students'])->toBeEmpty()
        ->and($emptyDashboard['attempt_trend'])->toBeEmpty();
});
