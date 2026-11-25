<?php

use App\Http\Controllers\QuizController;
use App\Models\Answer;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Tests\TestCase;

function makeQuizIdempotencyCourse(User $dosen, string $label): array
{
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => "Mata Kuliah Idempoten {$label}",
        'code' => 'IDP-'.Str::upper(Str::random(8)),
        'description' => "Mata kuliah uji submit idempoten {$label}.",
    ]);

    $competency = $course->competencies()->create([
        'name' => "Kompetensi Idempoten {$label}",
    ]);

    $quiz = $course->quizzes()->create([
        'title' => "Kuis Idempoten {$label}",
    ]);

    [$firstQuestion, $firstCorrect, $firstWrong] = addQuizIdempotencyQuestion($quiz, $competency->id, 'Pertama');
    [$secondQuestion, $secondCorrect, $secondWrong] = addQuizIdempotencyQuestion($quiz, $competency->id, 'Kedua');

    return [$course, $competency, $quiz, $firstQuestion, $firstCorrect, $firstWrong, $secondQuestion, $secondCorrect, $secondWrong];
}

function addQuizIdempotencyQuestion(Quiz $quiz, int $competencyId, string $label): array
{
    $question = $quiz->questions()->create([
        'competency_id' => $competencyId,
        'question' => "Soal {$label}?",
    ]);

    $correct = $question->options()->create([
        'option' => "Jawaban benar {$label}",
        'is_correct' => true,
    ]);

    $wrong = $question->options()->create([
        'option' => "Jawaban salah {$label}",
        'is_correct' => false,
    ]);

    return [$question, $correct, $wrong];
}

function enrollQuizIdempotencyStudent(User $student, Course $course): void
{
    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);
}

function quizIdempotencyAnswers($firstQuestion, $firstOption, $secondQuestion, $secondOption): array
{
    return [
        'question_'.$firstQuestion->id => $firstOption->id,
        'question_'.$secondQuestion->id => $secondOption->id,
    ];
}

function startQuizIdempotencySubmission(TestCase $test, User $student, Quiz $quiz): string
{
    $response = $test->actingAs($student)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk();

    $token = quizSubmissionToken($quiz);

    $response->assertSee('name="submission_token"', false)
        ->assertSee('value="'.$token.'"', false);

    return $token;
}

it('creates one scored attempt and stores each answer once for a valid submission', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, , $quiz, $firstQuestion, $firstCorrect, , $secondQuestion, $secondCorrect] = makeQuizIdempotencyCourse($dosen, 'A');

    enrollQuizIdempotencyStudent($student, $quiz->course);

    $token = startQuizIdempotencySubmission($this, $student, $quiz);
    $payload = array_merge(quizIdempotencyAnswers($firstQuestion, $firstCorrect, $secondQuestion, $secondCorrect), [
        'submission_token' => $token,
    ]);

    $response = $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertRedirect();

    $attempt = QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->firstOrFail();

    $response->assertRedirect(route('mahasiswa.quizzes.result', $attempt));

    expect($attempt->score)->toBe(100)
        ->and($attempt->submission_token)->toBe($token);

    $this->assertDatabaseCount('quiz_attempts', 1);
    $this->assertDatabaseCount('answers', 2);
});

it('keeps the existing score formula', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, , $quiz, $firstQuestion, $firstCorrect, , $secondQuestion, , $secondWrong] = makeQuizIdempotencyCourse($dosen, 'B');

    enrollQuizIdempotencyStudent($student, $quiz->course);

    $token = startQuizIdempotencySubmission($this, $student, $quiz);
    $payload = array_merge(quizIdempotencyAnswers($firstQuestion, $firstCorrect, $secondQuestion, $secondWrong), [
        'submission_token' => $token,
    ]);

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertRedirect();

    $attempt = QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->firstOrFail();

    expect($attempt->score)->toBe(50);
});

it('returns the existing result without duplicating attempts or answers when the same token is submitted twice', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, , $quiz, $firstQuestion, $firstCorrect, , $secondQuestion, $secondCorrect] = makeQuizIdempotencyCourse($dosen, 'C');

    enrollQuizIdempotencyStudent($student, $quiz->course);

    $token = startQuizIdempotencySubmission($this, $student, $quiz);
    $payload = array_merge(quizIdempotencyAnswers($firstQuestion, $firstCorrect, $secondQuestion, $secondCorrect), [
        'submission_token' => $token,
    ]);

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertRedirect();

    $attempt = QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->firstOrFail();

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertRedirect(route('mahasiswa.quizzes.result', $attempt));

    $this->assertDatabaseCount('quiz_attempts', 1);
    $this->assertDatabaseCount('answers', 2);
});

it('creates a new attempt when the student retakes the quiz with a new token', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, , $quiz, $firstQuestion, $firstCorrect, , $secondQuestion, $secondCorrect] = makeQuizIdempotencyCourse($dosen, 'D');

    enrollQuizIdempotencyStudent($student, $quiz->course);

    $firstToken = startQuizIdempotencySubmission($this, $student, $quiz);
    $payload = array_merge(quizIdempotencyAnswers($firstQuestion, $firstCorrect, $secondQuestion, $secondCorrect), [
        'submission_token' => $firstToken,
    ]);

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertRedirect();

    $firstAttempt = QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->firstOrFail();

    $secondToken = startQuizIdempotencySubmission($this, $student, $quiz);

    expect($secondToken)->not->toBe($firstToken);

    $payload['submission_token'] = $secondToken;

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertRedirect();

    $secondAttempt = QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->latest('id')
        ->firstOrFail();

    expect($secondAttempt->id)->not->toBe($firstAttempt->id)
        ->and($secondAttempt->submission_token)->toBe($secondToken);

    $this->assertDatabaseCount('quiz_attempts', 2);
    $this->assertDatabaseCount('answers', 4);
});

it('rejects a submission token that was not generated for the quiz', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, , $quiz, $firstQuestion, $firstCorrect, , $secondQuestion, $secondCorrect] = makeQuizIdempotencyCourse($dosen, 'E');

    enrollQuizIdempotencyStudent($student, $quiz->course);

    startQuizIdempotencySubmission($this, $student, $quiz);

    $payload = array_merge(quizIdempotencyAnswers($firstQuestion, $firstCorrect, $secondQuestion, $secondCorrect), [
        'submission_token' => Str::random(64),
    ]);

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertSessionHasErrors([
            'submission_token' => 'Token pengiriman kuis tidak valid. Buka kembali halaman kuis lalu kirim jawaban dari halaman tersebut.',
        ]);

    $this->assertDatabaseCount('quiz_attempts', 0);
    $this->assertDatabaseCount('answers', 0);
});

it('blocks submitting a quiz from a course the student is not enrolled in', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, , $quiz, $firstQuestion, $firstCorrect, , $secondQuestion, $secondCorrect] = makeQuizIdempotencyCourse($dosen, 'F');

    $token = Str::random(64);
    $payload = array_merge(quizIdempotencyAnswers($firstQuestion, $firstCorrect, $secondQuestion, $secondCorrect), [
        'submission_token' => $token,
    ]);

    $this->actingAs($student)
        ->withSession([QuizController::SUBMISSION_TOKEN_SESSION_PREFIX.$quiz->id => $token])
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertForbidden();

    $this->assertDatabaseCount('quiz_attempts', 0);
    $this->assertDatabaseCount('answers', 0);
});

it('rolls back the attempt and allows a retry after a storage failure', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, , $quiz, $firstQuestion, $firstCorrect, , $secondQuestion, $secondCorrect] = makeQuizIdempotencyCourse($dosen, 'G');

    enrollQuizIdempotencyStudent($student, $quiz->course);

    $token = startQuizIdempotencySubmission($this, $student, $quiz);
    $payload = array_merge(quizIdempotencyAnswers($firstQuestion, $firstCorrect, $secondQuestion, $secondCorrect), [
        'submission_token' => $token,
    ]);

    Answer::creating(function () {
        throw new RuntimeException('Simulasi kegagalan penyimpanan jawaban.');
    });

    $this->withoutExceptionHandling();

    $thrown = null;

    try {
        $this->actingAs($student)->post(route('mahasiswa.quizzes.submit', $quiz), $payload);
    } catch (RuntimeException $exception) {
        $thrown = $exception;
    } finally {
        Answer::flushEventListeners();
    }

    expect($thrown)->not->toBeNull()
        ->and($thrown->getMessage())->toBe('Simulasi kegagalan penyimpanan jawaban.');

    $this->assertDatabaseCount('quiz_attempts', 0);
    $this->assertDatabaseCount('answers', 0);

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertRedirect();

    $this->assertDatabaseCount('quiz_attempts', 1);
    $this->assertDatabaseCount('answers', 2);
});

it('rejects a second answer for the same question in one attempt', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, , $quiz, $firstQuestion, $firstCorrect, , $secondQuestion, $secondCorrect] = makeQuizIdempotencyCourse($dosen, 'H');

    enrollQuizIdempotencyStudent($student, $quiz->course);

    $token = startQuizIdempotencySubmission($this, $student, $quiz);
    $payload = array_merge(quizIdempotencyAnswers($firstQuestion, $firstCorrect, $secondQuestion, $secondCorrect), [
        'submission_token' => $token,
    ]);

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), $payload)
        ->assertRedirect();

    $attempt = QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->firstOrFail();

    $thrown = null;

    try {
        $attempt->answers()->create([
            'question_id' => $firstQuestion->id,
            'option_id' => $firstCorrect->id,
            'is_correct' => true,
        ]);
    } catch (QueryException $exception) {
        $thrown = $exception;
    }

    expect($thrown)->not->toBeNull();

    $this->assertDatabaseCount('answers', 2);
});
