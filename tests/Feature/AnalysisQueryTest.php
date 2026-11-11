<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\LearningAnalysisService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

function buildAnalysisQueryCourse(User $dosen, User $student, string $label): void
{
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => "Mata Kuliah Query {$label}",
        'code' => 'QRY-'.Str::upper(Str::random(8)),
        'description' => "Mata kuliah uji query {$label}.",
    ]);

    $competency = $course->competencies()->create([
        'name' => "Kompetensi Query {$label}",
    ]);

    $course->materials()->create([
        'competency_id' => $competency->id,
        'title' => "Materi Query {$label}",
        'description' => "Deskripsi materi query {$label}.",
        'content' => "Konten materi query {$label}.",
    ]);

    $quiz = $course->quizzes()->create([
        'title' => "Kuis Query {$label}",
    ]);

    $question = $quiz->questions()->create([
        'competency_id' => $competency->id,
        'question' => "Soal query {$label}?",
    ]);

    $option = $question->options()->create([
        'option' => 'Jawaban salah',
        'is_correct' => false,
    ]);

    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => 0,
    ]);

    $attempt->answers()->create([
        'question_id' => $question->id,
        'option_id' => $option->id,
        'is_correct' => false,
    ]);
}

function countAnalysisQueries(callable $callback): int
{
    DB::enableQueryLog();
    DB::flushQueryLog();

    $callback();

    $count = count(DB::getQueryLog());

    DB::disableQueryLog();

    return $count;
}

it('keeps competency breakdown query count constant as competencies grow', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    $service = app(LearningAnalysisService::class);

    buildAnalysisQueryCourse($dosen, $student, 'Satu');

    $single = countAnalysisQueries(fn () => $service->competencyBreakdown($student));

    buildAnalysisQueryCourse($dosen, $student, 'Dua');
    buildAnalysisQueryCourse($dosen, $student, 'Tiga');
    buildAnalysisQueryCourse($dosen, $student, 'Empat');

    $many = countAnalysisQueries(fn () => $service->competencyBreakdown($student));

    expect($many)->toBe($single);
});

it('keeps course breakdown query count constant as courses grow', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    $service = app(LearningAnalysisService::class);

    buildAnalysisQueryCourse($dosen, $student, 'Satu');

    $single = countAnalysisQueries(fn () => $service->breakdownByCourse($student));

    buildAnalysisQueryCourse($dosen, $student, 'Dua');
    buildAnalysisQueryCourse($dosen, $student, 'Tiga');
    buildAnalysisQueryCourse($dosen, $student, 'Empat');

    $many = countAnalysisQueries(fn () => $service->breakdownByCourse($student));

    expect($many)->toBe($single);
});

it('uses the latest quiz with an id tie-breaker for remedial recommendations', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => 'Mata Kuliah Remedial',
        'code' => 'REM-'.Str::upper(Str::random(8)),
    ]);

    $competency = $course->competencies()->create([
        'name' => 'Kompetensi Remedial',
    ]);

    $firstQuiz = $course->quizzes()->create(['title' => 'Kuis Remedial Lama']);
    $firstQuestion = $firstQuiz->questions()->create([
        'competency_id' => $competency->id,
        'question' => 'Soal remedial lama?',
    ]);
    $firstOption = $firstQuestion->options()->create([
        'option' => 'Jawaban lama',
        'is_correct' => false,
    ]);

    $latestQuiz = $course->quizzes()->create(['title' => 'Kuis Remedial Baru']);
    $latestQuiz->questions()->create([
        'competency_id' => $competency->id,
        'question' => 'Soal remedial baru?',
    ]);

    $attempt = QuizAttempt::create([
        'quiz_id' => $firstQuiz->id,
        'student_id' => $student->id,
        'score' => 0,
    ]);

    $attempt->answers()->create([
        'question_id' => $firstQuestion->id,
        'option_id' => $firstOption->id,
        'is_correct' => false,
    ]);

    $item = app(LearningAnalysisService::class)
        ->competencyBreakdown($student)
        ->firstWhere('competency.id', $competency->id);

    expect($item)->not->toBeNull()
        ->and($item['remedial_quiz'])->not->toBeNull()
        ->and($item['remedial_quiz']->is($latestQuiz))->toBeTrue();
});
