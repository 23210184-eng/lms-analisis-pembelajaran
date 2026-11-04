<?php

use App\Models\Answer;
use App\Models\Competency;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\LearningAnalysisService;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed();
});

it('only loads class analysis for courses owned by the logged in lecturer', function () {
    $budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $otherCourse = Course::where('code', 'SD301')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('dosen.analysis.index'))
        ->assertOk()
        ->assertSee('Pemrograman Web')
        ->assertSee('Basis Data')
        ->assertDontSee('Struktur Data')
        ->assertDontSee('Jaringan Komputer')
        ->assertViewHas('analysis', fn ($analysis) => $analysis->pluck('course.code')->sort()->values()->all() === [
            'BD201',
            'PW101',
        ])
        ->assertViewHas('analyses', fn ($analyses) => $analyses->pluck('course.code')->sort()->values()->all() === [
            'BD201',
            'PW101',
        ]);

    $this->actingAs($budi)
        ->get(route('dosen.analysis.index', ['course' => $otherCourse->id]))
        ->assertNotFound();
});

it('returns null competency cells for enrolled students without attempts', function () {
    $dosen = User::factory()->dosen()->create();
    $course = classAnalysisMakeCourse($dosen, 'NULL');
    $graded = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Dinilai']);
    $withoutAttempt = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Tanpa Attempt']);

    Enrollment::create(['student_id' => $graded->id, 'course_id' => $course->id]);
    Enrollment::create(['student_id' => $withoutAttempt->id, 'course_id' => $course->id]);

    [$competency, $quiz, $questions] = classAnalysisMakeQuiz($course, 'NULL');
    [$question, $correctOption] = $questions[0];

    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $graded->id,
        'score' => 80,
    ]);

    Answer::create([
        'quiz_attempt_id' => $attempt->id,
        'question_id' => $question->id,
        'option_id' => $correctOption->id,
        'is_correct' => true,
    ]);

    $analysis = app(LearningAnalysisService::class)
        ->classAnalysis(collect([$course]))
        ->first();
    $students = $analysis['students']->keyBy(fn (array $row) => $row['student']->id);

    $withoutAttemptCell = $students->get($withoutAttempt->id)['cells']->get($competency->id);

    expect($analysis['summary']['student_count'])->toBe(2)
        ->and($analysis['summary']['graded_student_count'])->toBe(1)
        ->and($analysis['summary']['average_score'])->toBe(80)
        ->and($students->get($withoutAttempt->id)['average_score'])->toBeNull()
        ->and($withoutAttemptCell['percentage'])->toBeNull()
        ->and($withoutAttemptCell['status'])->toBeNull()
        ->and($students->get($graded->id)['cells']->get($competency->id)['percentage'])->toBe(100)
        ->and($analysis['competency_metrics']->first()['total_answers'])->toBe(1)
        ->and($analysis['competency_metrics']->first()['correct_answers'])->toBe(1);
});

it('assigns competency status using the configured thresholds', function () {
    $dosen = User::factory()->dosen()->create();
    $course = classAnalysisMakeCourse($dosen, 'STATUS');
    $students = User::factory()->mahasiswa()->count(3)->create();

    foreach ($students as $student) {
        Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
    }

    [$competency, $quiz, $questions] = classAnalysisMakeQuiz($course, 'STATUS', 5);

    $cases = [
        [$students[0], 4, 80, config('lms.status_labels.mastered')],
        [$students[1], 3, 60, config('lms.status_labels.practice')],
        [$students[2], 2, 40, config('lms.status_labels.not_mastered')],
    ];

    foreach ($cases as [$student, $correctCount, $score]) {
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'score' => $score,
        ]);

        foreach ($questions as $index => [$question, $correctOption, $wrongOption]) {
            $isCorrect = $index < $correctCount;

            Answer::create([
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'option_id' => $isCorrect ? $correctOption->id : $wrongOption->id,
                'is_correct' => $isCorrect,
            ]);
        }
    }

    $analysis = app(LearningAnalysisService::class)
        ->classAnalysis(collect([$course]))
        ->first();
    $rows = $analysis['students']->keyBy(fn (array $row) => $row['student']->id);

    foreach ($cases as [$student, , , $expectedStatus]) {
        $cell = $rows->get($student->id)['cells']->get($competency->id);

        expect($cell['status'])->toBe($expectedStatus);
    }

    expect($analysis['status_distribution'])->toBe([
        'mastered' => 1,
        'practice' => 1,
        'not_mastered' => 1,
    ]);
});

it('forbids students from accessing class analysis', function () {
    $student = User::where('email', 'andi@lms.test')->firstOrFail();

    $this->actingAs($student)
        ->get(route('dosen.analysis.index'))
        ->assertForbidden();
});

it('does not increase queries when the number of students grows', function () {
    $dosen = User::factory()->dosen()->create();
    $course = classAnalysisMakeCourse($dosen, 'QUERY');
    [$competency, $quiz, $questions] = classAnalysisMakeQuiz($course, 'QUERY');
    [$question, $correctOption] = $questions[0];
    $service = app(LearningAnalysisService::class);

    $students = collect([User::factory()->mahasiswa()->create()]);

    foreach ($students as $student) {
        Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
        classAnalysisCreateAttempt($student, $quiz, $question, $correctOption, 80);
    }

    $service->classAnalysis(collect([$course]));

    DB::enableQueryLog();
    DB::flushQueryLog();
    $service->classAnalysis(collect([$course]));
    $baselineQueryCount = count(DB::getQueryLog());

    foreach (range(2, 6) as $index) {
        $student = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Query '.$index]);

        Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
        classAnalysisCreateAttempt($student, $quiz, $question, $correctOption, 80);
    }

    DB::flushQueryLog();
    $service->classAnalysis(collect([$course]));
    $expandedQueryCount = count(DB::getQueryLog());
    DB::disableQueryLog();

    expect($expandedQueryCount)->toBe($baselineQueryCount);
});

function classAnalysisMakeCourse(User $lecturer, string $suffix): Course
{
    return Course::create([
        'lecturer_id' => $lecturer->id,
        'name' => 'Mata Kuliah '.$suffix,
        'code' => 'CA-'.$suffix,
        'description' => 'Mata kuliah untuk pengujian analisis kelas.',
    ]);
}

/**
 * @return array{Competency, Quiz, array<int, array{Question, Option, Option}>}
 */
function classAnalysisMakeQuiz(Course $course, string $suffix, int $questionCount = 1): array
{
    $competency = Competency::create([
        'course_id' => $course->id,
        'name' => 'Kompetensi '.$suffix,
        'description' => 'Kompetensi untuk pengujian analisis kelas.',
    ]);

    $quiz = Quiz::create([
        'course_id' => $course->id,
        'title' => 'Kuis '.$suffix,
        'description' => 'Kuis untuk pengujian analisis kelas.',
    ]);

    $questions = collect(range(1, $questionCount))
        ->map(function (int $index) use ($quiz, $competency, $suffix): array {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'competency_id' => $competency->id,
                'question' => 'Soal '.$suffix.' '.$index,
            ]);

            $correctOption = Option::create([
                'question_id' => $question->id,
                'option' => 'Jawaban benar',
                'is_correct' => true,
            ]);

            $wrongOption = Option::create([
                'question_id' => $question->id,
                'option' => 'Jawaban salah',
                'is_correct' => false,
            ]);

            return [$question, $correctOption, $wrongOption];
        })
        ->all();

    return [$competency, $quiz, $questions];
}

function classAnalysisCreateAttempt(
    User $student,
    Quiz $quiz,
    Question $question,
    Option $correctOption,
    int $score
): QuizAttempt {
    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => $score,
    ]);

    Answer::create([
        'quiz_attempt_id' => $attempt->id,
        'question_id' => $question->id,
        'option_id' => $correctOption->id,
        'is_correct' => true,
    ]);

    return $attempt;
}
