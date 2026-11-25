<?php

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;

beforeEach(function () {
    $this->seed();

    $this->student = User::where('email', 'andi@lms.test')->firstOrFail();

    $this->quiz = Quiz::whereHas('course', fn ($query) => $query->where('code', 'PW101'))
        ->with('questions.options')
        ->firstOrFail();
});

function validQuizAnswers(Quiz $quiz): array
{
    $answers = [];

    foreach ($quiz->questions as $question) {
        $answers['question_'.$question->id] = $question->options
            ->firstWhere('is_correct', true)->id;
    }

    return $answers;
}

it('accepts a valid submission and grades the quiz', function () {
    $this->actingAs($this->student)
        ->get(route('mahasiswa.quizzes.take', $this->quiz))
        ->assertOk();

    $this->actingAs($this->student)
        ->post(route('mahasiswa.quizzes.submit', $this->quiz), array_merge(validQuizAnswers($this->quiz), [
            'submission_token' => quizSubmissionToken($this->quiz),
        ]))
        ->assertRedirect();

    $attempt = QuizAttempt::where('student_id', $this->student->id)
        ->where('quiz_id', $this->quiz->id)
        ->latest('id')
        ->firstOrFail();

    expect($attempt->score)->toBe(100)
        ->and($attempt->answers()->count())->toBe($this->quiz->questions->count());
});

it('rejects an option that belongs to another question', function () {
    $answers = validQuizAnswers($this->quiz);

    $questions = $this->quiz->questions->values();
    $first = $questions[0];
    $second = $questions[1];

    $answers['question_'.$first->id] = $second->options->first()->id;

    $before = QuizAttempt::where('student_id', $this->student->id)
        ->where('quiz_id', $this->quiz->id)
        ->count();

    $this->actingAs($this->student)
        ->get(route('mahasiswa.quizzes.take', $this->quiz))
        ->assertOk();

    $this->actingAs($this->student)
        ->post(route('mahasiswa.quizzes.submit', $this->quiz), array_merge($answers, [
            'submission_token' => quizSubmissionToken($this->quiz),
        ]))
        ->assertSessionHasErrors('question_'.$first->id);

    expect(QuizAttempt::where('student_id', $this->student->id)
        ->where('quiz_id', $this->quiz->id)
        ->count())->toBe($before);
});

it('rejects an option that does not exist', function () {
    $answers = validQuizAnswers($this->quiz);

    $question = $this->quiz->questions->first();
    $answers['question_'.$question->id] = 999999;

    $before = QuizAttempt::where('student_id', $this->student->id)
        ->where('quiz_id', $this->quiz->id)
        ->count();

    $this->actingAs($this->student)
        ->get(route('mahasiswa.quizzes.take', $this->quiz))
        ->assertOk();

    $this->actingAs($this->student)
        ->post(route('mahasiswa.quizzes.submit', $this->quiz), array_merge($answers, [
            'submission_token' => quizSubmissionToken($this->quiz),
        ]))
        ->assertSessionHasErrors('question_'.$question->id);

    expect(QuizAttempt::where('student_id', $this->student->id)
        ->where('quiz_id', $this->quiz->id)
        ->count())->toBe($before);
});

it('rejects an option taken from a question of another quiz', function () {
    $answers = validQuizAnswers($this->quiz);

    $otherOption = Quiz::whereHas('course', fn ($query) => $query->where('code', 'BD201'))
        ->with('questions.options')
        ->firstOrFail()
        ->questions->first()->options->first();

    $question = $this->quiz->questions->first();
    $answers['question_'.$question->id] = $otherOption->id;

    $before = QuizAttempt::where('student_id', $this->student->id)
        ->where('quiz_id', $this->quiz->id)
        ->count();

    $this->actingAs($this->student)
        ->get(route('mahasiswa.quizzes.take', $this->quiz))
        ->assertOk();

    $this->actingAs($this->student)
        ->post(route('mahasiswa.quizzes.submit', $this->quiz), array_merge($answers, [
            'submission_token' => quizSubmissionToken($this->quiz),
        ]))
        ->assertSessionHasErrors('question_'.$question->id);

    expect(QuizAttempt::where('student_id', $this->student->id)
        ->where('quiz_id', $this->quiz->id)
        ->count())->toBe($before);
});
