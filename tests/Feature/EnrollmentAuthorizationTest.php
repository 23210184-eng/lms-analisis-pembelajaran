<?php

use App\Models\Answer;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Str;

function stage5MakeCourse(User $lecturer, string $label): Course
{
    return Course::create([
        'lecturer_id' => $lecturer->id,
        'name' => "Mata Kuliah {$label}",
        'code' => 'S5-'.Str::upper($label).'-'.Str::random(6),
        'description' => "Mata kuliah uji otorisasi {$label}.",
    ]);
}

function stage5MakeLearningData(Course $course, string $label): array
{
    $competency = $course->competencies()->create([
        'name' => "Kompetensi {$label}",
    ]);

    $material = $course->materials()->create([
        'competency_id' => $competency->id,
        'title' => "Materi {$label}",
        'description' => "Deskripsi materi {$label}.",
        'content' => "Konten materi {$label}.",
    ]);

    $quiz = $course->quizzes()->create([
        'title' => "Kuis {$label}",
    ]);

    $question = $quiz->questions()->create([
        'competency_id' => $competency->id,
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

    return compact('competency', 'quiz', 'question', 'correct', 'wrong', 'material');
}

function stage5MakeAttempt(User $student, Quiz $quiz, Question $question, Option $option): QuizAttempt
{
    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => 100,
    ]);

    Answer::create([
        'quiz_attempt_id' => $attempt->id,
        'question_id' => $question->id,
        'option_id' => $option->id,
        'is_correct' => true,
    ]);

    return $attempt;
}

it('forbids a student from opening another students quiz result', function () {
    $lecturer = User::factory()->dosen()->create();
    $owner = User::factory()->mahasiswa()->create();
    $otherStudent = User::factory()->mahasiswa()->create();
    $course = stage5MakeCourse($lecturer, 'Hasil');
    ['quiz' => $quiz, 'question' => $question, 'correct' => $correct] = stage5MakeLearningData($course, 'Hasil');
    $attempt = stage5MakeAttempt($owner, $quiz, $question, $correct);

    $this->actingAs($otherStudent)
        ->get(route('mahasiswa.quizzes.result', $attempt))
        ->assertForbidden();
});

it('denies the view ability for another students attempt while allowing its owner', function () {
    $lecturer = User::factory()->dosen()->create();
    $owner = User::factory()->mahasiswa()->create();
    $otherStudent = User::factory()->mahasiswa()->create();
    $course = stage5MakeCourse($lecturer, 'Attempt');
    ['quiz' => $quiz, 'question' => $question, 'correct' => $correct] = stage5MakeLearningData($course, 'Attempt');
    $attempt = stage5MakeAttempt($owner, $quiz, $question, $correct);

    expect($owner->can('view', $attempt))->toBeTrue()
        ->and($otherStudent->can('view', $attempt))->toBeFalse()
        ->and($lecturer->can('view', $attempt))->toBeFalse();
});

it('forbids an unenrolled student from opening course material and quiz', function () {
    $lecturer = User::factory()->dosen()->create();
    $outsider = User::factory()->mahasiswa()->create();
    $course = stage5MakeCourse($lecturer, 'Luar');
    ['quiz' => $quiz, 'material' => $material] = stage5MakeLearningData($course, 'Luar');

    $this->actingAs($outsider);

    $this->get(route('mahasiswa.courses.show', $course))->assertForbidden();
    $this->get(route('mahasiswa.materials.show', $material))->assertForbidden();
    $this->get(route('mahasiswa.quizzes.take', $quiz))->assertForbidden();
    $this->post(route('mahasiswa.quizzes.submit', $quiz))->assertForbidden();
});

it('lets an enrolled student study, submit a quiz, and review analysis', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    $course = stage5MakeCourse($lecturer, 'Terdaftar');
    ['quiz' => $quiz, 'question' => $question, 'correct' => $correct, 'material' => $material] = stage5MakeLearningData($course, 'Terdaftar');

    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $this->actingAs($student);

    $this->get(route('mahasiswa.courses.show', $course))->assertOk();
    $this->get(route('mahasiswa.materials.show', $material))->assertOk();
    $this->get(route('mahasiswa.quizzes.take', $quiz))->assertOk();

    $token = quizSubmissionToken($quiz);

    $this->post(route('mahasiswa.quizzes.submit', $quiz), [
        'submission_token' => $token,
        'question_'.$question->id => $correct->id,
    ])->assertRedirect();

    $attempt = QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->firstOrFail();

    expect($attempt->score)->toBe(100)
        ->and($attempt->submission_token)->toBe($token)
        ->and($attempt->answers)->toHaveCount(1);

    $this->assertDatabaseCount('quiz_attempts', 1);
    $this->assertDatabaseCount('answers', 1);
    $this->assertDatabaseHas('answers', [
        'quiz_attempt_id' => $attempt->id,
        'question_id' => $question->id,
        'option_id' => $correct->id,
        'is_correct' => 1,
    ]);

    $this->get(route('mahasiswa.quizzes.result', $attempt))->assertOk()->assertSee('Review Jawaban');
    $this->get(route('mahasiswa.analysis'))->assertOk();
    $this->get(route('mahasiswa.progress', ['course' => $course->id]))->assertOk();
});

it('forbids a lecturer from updating another lecturers course', function () {
    $owner = User::factory()->dosen()->create();
    $otherLecturer = User::factory()->dosen()->create();
    $course = stage5MakeCourse($owner, 'Update');
    $originalName = $course->name;

    $this->actingAs($otherLecturer)
        ->put(route('courses.update', $course), [
            'name' => 'Mata Kuliah Disusupi',
            'code' => $course->code,
            'description' => 'Perubahan tanpa izin.',
        ])
        ->assertForbidden();

    expect($course->fresh()->name)->toBe($originalName);
});

it('forbids a lecturer from viewing another lecturers private reports', function () {
    $owner = User::factory()->dosen()->create();
    $otherLecturer = User::factory()->dosen()->create();
    $course = stage5MakeCourse($owner, 'Laporan');
    stage5MakeLearningData($course, 'Laporan');

    $this->actingAs($otherLecturer);

    foreach ([
        route('dosen.grades.index', ['course' => $course->id]),
        route('dosen.grades.export', ['course' => $course->id]),
        route('dosen.analysis.index', ['course' => $course->id]),
        route('dosen.students.index', ['course' => $course->id]),
        route('dosen.content.index', ['course' => $course->id]),
    ] as $url) {
        $this->get($url)->assertNotFound();
    }

    $this->get(route('courses.students.index', $course))->assertForbidden();
});

it('lets the owning lecturer manage and analyse their course', function () {
    $owner = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    $course = stage5MakeCourse($owner, 'Pemilik');
    ['quiz' => $quiz, 'question' => $question, 'correct' => $correct] = stage5MakeLearningData($course, 'Pemilik');

    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);

    stage5MakeAttempt($student, $quiz, $question, $correct);

    $this->actingAs($owner);

    $this->get(route('courses.edit', $course))->assertOk();
    $this->get(route('courses.materials.index', $course))->assertOk();
    $this->get(route('courses.students.index', $course))->assertOk();
    $this->get(route('dosen.grades.index', ['course' => $course->id]))->assertOk();
    $this->get(route('dosen.analysis.index', ['course' => $course->id]))->assertOk();
});

it('forbids a lecturer from student-only learning routes', function () {
    $lecturer = User::factory()->dosen()->create();

    $this->actingAs($lecturer);

    $this->get(route('mahasiswa.dashboard'))->assertForbidden();
    $this->get(route('mahasiswa.courses.index'))->assertForbidden();
    $this->get(route('mahasiswa.quizzes.history'))->assertForbidden();
    $this->get(route('mahasiswa.analysis'))->assertForbidden();
});

it('forbids a student from lecturer-only management and report routes', function () {
    $student = User::factory()->mahasiswa()->create();
    $course = stage5MakeCourse(User::factory()->dosen()->create(), 'Role');

    $this->actingAs($student);

    $this->get(route('courses.edit', $course))->assertForbidden();
    $this->get(route('dosen.grades.index'))->assertForbidden();
    $this->get(route('dosen.analysis.index'))->assertForbidden();
    $this->get(route('courses.students.index', $course))->assertForbidden();
});
