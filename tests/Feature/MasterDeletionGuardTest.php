<?php

use App\Models\Competency;
use App\Models\Course;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Support\Str;

function makeStructureWithoutHistory(User $dosen): array
{
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => 'Mata Kuliah Tanpa Riwayat',
        'code' => 'UJI-'.Str::upper(Str::random(8)),
        'description' => 'Mata kuliah uji guard penghapusan.',
    ]);

    $competency = $course->competencies()->create([
        'name' => 'Kompetensi Uji',
    ]);

    $quiz = $course->quizzes()->create([
        'title' => 'Kuis Uji',
    ]);

    $question = $quiz->questions()->create([
        'competency_id' => $competency->id,
        'question' => 'Soal uji?',
    ]);

    $option = $question->options()->create([
        'option' => 'Pilihan uji',
        'is_correct' => true,
    ]);

    return [$course, $competency, $quiz, $question, $option];
}

it('blocks deleting a competency that already has answer history', function () {
    $this->seed();

    $budi = User::where('email', 'budi@lms.test')->firstOrFail();

    $competency = Competency::whereHas('questions.answers')
        ->whereHas('course', fn ($query) => $query->where('lecturer_id', $budi->id))
        ->firstOrFail();

    $course = $competency->course;

    $this->actingAs($budi)
        ->delete(route('courses.competencies.destroy', [$course, $competency]))
        ->assertRedirect(route('courses.competencies.index', $course))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('competencies', ['id' => $competency->id]);
});

it('blocks deleting a question that already has answer history', function () {
    $this->seed();

    $budi = User::where('email', 'budi@lms.test')->firstOrFail();

    $question = Question::whereHas('answers')
        ->whereHas('quiz.course', fn ($query) => $query->where('lecturer_id', $budi->id))
        ->firstOrFail();

    $quiz = $question->quiz;
    $course = $quiz->course;

    $this->actingAs($budi)
        ->delete(route('courses.quizzes.questions.destroy', [$course, $quiz, $question]))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('questions', ['id' => $question->id]);
    $this->assertDatabaseHas('answers', ['question_id' => $question->id]);
});

it('blocks deleting an option that already has answer history', function () {
    $this->seed();

    $budi = User::where('email', 'budi@lms.test')->firstOrFail();

    $option = Option::whereHas('answers')
        ->whereHas('question.quiz.course', fn ($query) => $query->where('lecturer_id', $budi->id))
        ->firstOrFail();

    $question = $option->question;
    $quiz = $question->quiz;
    $course = $quiz->course;

    $this->actingAs($budi)
        ->delete(route('courses.quizzes.questions.options.destroy', [$course, $quiz, $question, $option]))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('options', ['id' => $option->id]);
    $this->assertDatabaseHas('answers', ['option_id' => $option->id]);
});

it('blocks deleting a quiz that already has attempt history', function () {
    $this->seed();

    $budi = User::where('email', 'budi@lms.test')->firstOrFail();

    $quiz = Quiz::whereHas('attempts')
        ->whereHas('course', fn ($query) => $query->where('lecturer_id', $budi->id))
        ->firstOrFail();

    $course = $quiz->course;
    $attemptId = $quiz->attempts()->value('id');

    $this->actingAs($budi)
        ->delete(route('courses.quizzes.destroy', [$course, $quiz]))
        ->assertRedirect(route('courses.quizzes.index', $course))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('quizzes', ['id' => $quiz->id]);
    $this->assertDatabaseHas('quiz_attempts', ['id' => $attemptId]);
});

it('blocks deleting a course that already has attempt history', function () {
    $this->seed();

    $budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $course = Course::where('code', 'PW101')->firstOrFail();
    $attemptId = $course->quizzes()->firstOrFail()->attempts()->value('id');

    $this->actingAs($budi)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('courses', ['id' => $course->id]);
    $this->assertDatabaseHas('quiz_attempts', ['id' => $attemptId]);
});

it('allows deleting a competency without answer history', function () {
    $dosen = User::factory()->dosen()->create();
    [$course, $competency] = makeStructureWithoutHistory($dosen);

    $this->actingAs($dosen)
        ->delete(route('courses.competencies.destroy', [$course, $competency]))
        ->assertRedirect(route('courses.competencies.index', $course))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('competencies', ['id' => $competency->id]);
});

it('allows deleting a question without answer history', function () {
    $dosen = User::factory()->dosen()->create();
    [$course, , $quiz, $question] = makeStructureWithoutHistory($dosen);

    $this->actingAs($dosen)
        ->delete(route('courses.quizzes.questions.destroy', [$course, $quiz, $question]))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('questions', ['id' => $question->id]);
});

it('allows deleting an option without answer history', function () {
    $dosen = User::factory()->dosen()->create();
    [$course, , $quiz, $question, $option] = makeStructureWithoutHistory($dosen);

    $this->actingAs($dosen)
        ->delete(route('courses.quizzes.questions.options.destroy', [$course, $quiz, $question, $option]))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('options', ['id' => $option->id]);
});

it('allows deleting a quiz without attempt history', function () {
    $dosen = User::factory()->dosen()->create();
    [$course, , $quiz] = makeStructureWithoutHistory($dosen);

    $this->actingAs($dosen)
        ->delete(route('courses.quizzes.destroy', [$course, $quiz]))
        ->assertRedirect(route('courses.quizzes.index', $course))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
});

it('allows deleting a course without attempt history', function () {
    $dosen = User::factory()->dosen()->create();
    [$course, $competency, $quiz, $question, $option] = makeStructureWithoutHistory($dosen);

    $this->actingAs($dosen)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    $this->assertDatabaseMissing('competencies', ['id' => $competency->id]);
    $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
    $this->assertDatabaseMissing('questions', ['id' => $question->id]);
    $this->assertDatabaseMissing('options', ['id' => $option->id]);
});
