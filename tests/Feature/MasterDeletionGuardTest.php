<?php

use App\Models\Competency;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\QueryException;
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

it('blocks deleting a competency that is already used by a quiz question', function () {
    $dosen = User::factory()->dosen()->create();
    [$course, $competency, , $question] = makeStructureWithoutHistory($dosen);

    $this->actingAs($dosen)
        ->delete(route('courses.competencies.destroy', [$course, $competency]))
        ->assertRedirect(route('courses.competencies.index', $course))
        ->assertSessionHas('error', 'Kompetensi tidak dapat dihapus karena sudah digunakan dalam kuis atau materi pembelajaran.');

    $this->assertDatabaseHas('competencies', ['id' => $competency->id]);
    $this->assertDatabaseHas('questions', ['id' => $question->id]);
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

it('blocks deleting a question when its quiz already has an attempt without answers', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, , $quiz, $question] = makeStructureWithoutHistory($dosen);

    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => null,
    ]);

    $this->actingAs($dosen)
        ->delete(route('courses.quizzes.questions.destroy', [$course, $quiz, $question]))
        ->assertRedirect(route('courses.quizzes.questions.index', [$course, $quiz]))
        ->assertSessionHas('error', 'Pertanyaan tidak dapat dihapus karena sudah memiliki riwayat jawaban atau kuis ini sudah dikerjakan mahasiswa.');

    $this->assertDatabaseHas('questions', ['id' => $question->id]);
    $this->assertDatabaseHas('quiz_attempts', ['id' => $attempt->id]);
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

it('blocks deleting a course that already has enrolled students', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course] = makeStructureWithoutHistory($dosen);

    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $this->actingAs($dosen)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'))
        ->assertSessionHas('error', 'Mata kuliah tidak dapat dihapus karena sudah memiliki mahasiswa terdaftar.');

    $this->assertDatabaseHas('courses', ['id' => $course->id]);
    $this->assertDatabaseHas('enrollments', [
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);
});

it('keeps quiz history when a quiz is deleted outside the controller', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [, , $quiz] = makeStructureWithoutHistory($dosen);

    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => 100,
    ]);

    $thrown = null;

    try {
        $quiz->delete();
    } catch (QueryException $exception) {
        $thrown = $exception;
    }

    expect($thrown)->not->toBeNull();

    $this->assertDatabaseHas('quizzes', ['id' => $quiz->id]);
    $this->assertDatabaseHas('quiz_attempts', ['id' => $attempt->id]);
});

it('allows deleting a competency that is not used by any quiz or material', function () {
    $dosen = User::factory()->dosen()->create();
    [$course] = makeStructureWithoutHistory($dosen);

    $competency = $course->competencies()->create([
        'name' => 'Kompetensi Belum Digunakan',
    ]);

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
