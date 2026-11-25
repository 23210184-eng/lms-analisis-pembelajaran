<?php

use App\Models\Answer;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Str;

function makeQuizSubmitCourse(User $dosen, string $label): array
{
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => "Mata Kuliah Submit {$label}",
        'code' => 'SUB-'.Str::upper(Str::random(8)),
        'description' => "Mata kuliah uji submit {$label}.",
    ]);

    $competency = $course->competencies()->create([
        'name' => "Kompetensi Submit {$label}",
    ]);

    $quiz = $course->quizzes()->create([
        'title' => "Kuis Submit {$label}",
    ]);

    [$question, $correct, $wrong] = addQuizSubmitQuestion($quiz, $competency->id, $label);

    return [$course, $competency, $quiz, $question, $correct, $wrong];
}

function addQuizSubmitQuestion(Quiz $quiz, int $competencyId, string $label): array
{
    $question = $quiz->questions()->create([
        'competency_id' => $competencyId,
        'question' => "Soal submit {$label}?",
    ]);

    $correct = $question->options()->create([
        'option' => 'Jawaban benar',
        'is_correct' => true,
    ]);

    $wrong = $question->options()->create([
        'option' => 'Jawaban salah',
        'is_correct' => false,
    ]);

    return [$question, $correct, $wrong];
}

function enrollQuizSubmitStudent(User $student, Course $course): void
{
    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);
}

it('rejects an option that belongs to another question and keeps old input', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, $competency, $quiz, $firstQuestion, $firstCorrect, $firstWrong] = makeQuizSubmitCourse($dosen, 'A');
    [$secondQuestion, $secondCorrect, $secondWrong] = addQuizSubmitQuestion($quiz, $competency->id, 'A2');

    enrollQuizSubmitStudent($student, $course);

    $answers = [
        'question_'.$firstQuestion->id => $secondWrong->id,
        'question_'.$secondQuestion->id => $secondCorrect->id,
    ];

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk();

    $this->actingAs($student)
        ->from(route('mahasiswa.quizzes.take', $quiz))
        ->post(route('mahasiswa.quizzes.submit', $quiz), array_merge($answers, [
            'submission_token' => quizSubmissionToken($quiz),
        ]))
        ->assertSessionHasErrors('question_'.$firstQuestion->id)
        ->assertSessionHasInput('question_'.$firstQuestion->id, $secondWrong->id)
        ->assertSessionHasInput('question_'.$secondQuestion->id, $secondCorrect->id);

    expect(QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->count())->toBe(0);

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk()
        ->assertSee('checked', false);
});

it('rejects an option from a question outside the quiz and keeps old input', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, $competency, $quiz, $firstQuestion] = makeQuizSubmitCourse($dosen, 'B');
    [$secondQuestion, $secondCorrect] = addQuizSubmitQuestion($quiz, $competency->id, 'B2');
    [, , , , $otherCorrect] = makeQuizSubmitCourse($dosen, 'Lain');

    enrollQuizSubmitStudent($student, $course);

    $answers = [
        'question_'.$firstQuestion->id => $otherCorrect->id,
        'question_'.$secondQuestion->id => $secondCorrect->id,
    ];

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk();

    $this->actingAs($student)
        ->from(route('mahasiswa.quizzes.take', $quiz))
        ->post(route('mahasiswa.quizzes.submit', $quiz), array_merge($answers, [
            'submission_token' => quizSubmissionToken($quiz),
        ]))
        ->assertSessionHasErrors('question_'.$firstQuestion->id)
        ->assertSessionHasInput('question_'.$firstQuestion->id, $otherCorrect->id)
        ->assertSessionHasInput('question_'.$secondQuestion->id, $secondCorrect->id);

    expect(QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->count())->toBe(0);
});

it('rolls back the attempt and answers when an error occurs mid-submit', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, $competency, $quiz, $firstQuestion, $firstCorrect] = makeQuizSubmitCourse($dosen, 'C');
    [$secondQuestion, $secondCorrect] = addQuizSubmitQuestion($quiz, $competency->id, 'C2');

    enrollQuizSubmitStudent($student, $course);

    $answers = [
        'question_'.$firstQuestion->id => $firstCorrect->id,
        'question_'.$secondQuestion->id => $secondCorrect->id,
    ];

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk();

    $submissionToken = quizSubmissionToken($quiz);

    Answer::creating(function () {
        throw new RuntimeException('Simulasi kegagalan penyimpanan jawaban.');
    });

    $this->withoutExceptionHandling();

    $thrown = null;

    try {
        $this->actingAs($student)->post(route('mahasiswa.quizzes.submit', $quiz), array_merge($answers, [
            'submission_token' => $submissionToken,
        ]));
    } catch (RuntimeException $exception) {
        $thrown = $exception;
    } finally {
        Answer::flushEventListeners();
    }

    expect($thrown)->not->toBeNull()
        ->and($thrown->getMessage())->toBe('Simulasi kegagalan penyimpanan jawaban.');

    expect(QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->count())->toBe(0);

    expect(Answer::whereIn('question_id', [$firstQuestion->id, $secondQuestion->id])->count())->toBe(0);
});
