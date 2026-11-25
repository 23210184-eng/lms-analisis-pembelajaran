<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\LearningAnalysisService;
use Illuminate\Support\Str;

function makeIntegrationAuditCourse(User $dosen, string $label = 'A'): array
{
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => "Mata Kuliah Audit {$label}",
        'code' => 'AUD-'.Str::upper(Str::random(8)),
        'description' => "Mata kuliah uji integrasi {$label}.",
    ]);

    $competency = $course->competencies()->create([
        'name' => "Kompetensi Audit {$label}",
    ]);

    $quiz = $course->quizzes()->create([
        'title' => "Kuis Audit {$label}",
    ]);

    $question = $quiz->questions()->create([
        'competency_id' => $competency->id,
        'question' => "Soal audit {$label}?",
    ]);

    $correctOption = $question->options()->create([
        'option' => 'Jawaban benar',
        'is_correct' => true,
    ]);

    $wrongOption = $question->options()->create([
        'option' => 'Jawaban salah',
        'is_correct' => false,
    ]);

    return [$course, $competency, $quiz, $question, $correctOption, $wrongOption];
}

function enrollIntegrationAuditStudent(User $student, Course $course): void
{
    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);
}

function recordIntegrationAuditAttempt(
    User $student,
    Quiz $quiz,
    Question $question,
    Option $option,
    bool $isCorrect,
    ?int $score
): QuizAttempt {
    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => $score,
    ]);

    $attempt->answers()->create([
        'question_id' => $question->id,
        'option_id' => $option->id,
        'is_correct' => $isCorrect,
    ]);

    return $attempt;
}

it('ignores answers from unscored attempts in student competency analysis', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, $competency, $quiz, $question, $correctOption, $wrongOption] = makeIntegrationAuditCourse($dosen);

    enrollIntegrationAuditStudent($student, $course);
    recordIntegrationAuditAttempt($student, $quiz, $question, $wrongOption, false, null);
    recordIntegrationAuditAttempt($student, $quiz, $question, $correctOption, true, 100);

    $item = app(LearningAnalysisService::class)
        ->competencyBreakdown($student, $course)
        ->firstWhere('competency.id', $competency->id);

    expect($item)->not->toBeNull()
        ->and($item['total_questions'])->toBe(1)
        ->and($item['correct_count'])->toBe(1)
        ->and($item['percentage'])->toBe(100);
});

it('ignores answers from unscored attempts in class competency analysis', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, $competency, $quiz, $question, $correctOption, $wrongOption] = makeIntegrationAuditCourse($dosen, 'B');

    enrollIntegrationAuditStudent($student, $course);
    recordIntegrationAuditAttempt($student, $quiz, $question, $wrongOption, false, null);
    recordIntegrationAuditAttempt($student, $quiz, $question, $correctOption, true, 100);

    $item = app(LearningAnalysisService::class)
        ->classCompetencyBreakdown($course)
        ->firstWhere('competency.id', $competency->id);

    expect($item)->not->toBeNull()
        ->and($item['total'])->toBe(1)
        ->and($item['correct'])->toBe(1)
        ->and($item['percentage'])->toBe(100);
});

it('does not show an unassessed course average as zero percent', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course] = makeIntegrationAuditCourse($dosen, 'C');

    enrollIntegrationAuditStudent($student, $course);

    $courseData = app(LearningAnalysisService::class)
        ->breakdownByCourse($student)
        ->firstWhere('course.id', $course->id);

    expect($courseData)->not->toBeNull()
        ->and($courseData['average'])->toBeNull();

    $this->actingAs($student)
        ->get(route('mahasiswa.analysis'))
        ->assertOk()
        ->assertSee('Belum ada data jawaban kuis untuk mata kuliah ini.')
        ->assertDontSee('&mdash;', false)
        ->assertDontSee('0%');
});

it('shows validation feedback and keeps selections when a quiz submission is incomplete', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, , $quiz, $question] = makeIntegrationAuditCourse($dosen, 'D');

    enrollIntegrationAuditStudent($student, $course);

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk();

    $response = $this->actingAs($student)
        ->from(route('mahasiswa.quizzes.take', $quiz))
        ->followingRedirects()
        ->post(route('mahasiswa.quizzes.submit', $quiz), [
            'submission_token' => quizSubmissionToken($quiz),
        ])
        ->assertOk()
        ->assertSee('Jawaban belum lengkap atau tidak valid.')
        ->assertSee('Jawaban untuk soal nomor 1 wajib dipilih.')
        ->assertSee('Terjawab 0 dari 1');

    expect(substr_count($response->getContent(), 'Jawaban untuk soal nomor 1 wajib dipilih.'))->toBe(2);

    expect(QuizAttempt::where('student_id', $student->id)->count())->toBe(0);
});

it('keeps selected answers when returning to the quiz page', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, , $quiz, $question, $correctOption] = makeIntegrationAuditCourse($dosen, 'D2');
    enrollIntegrationAuditStudent($student, $course);

    $this->actingAs($student)
        ->withSession(['_old_input' => ['question_'.$question->id => $correctOption->id]])
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk()
        ->assertSee('Terjawab 1 dari 1')
        ->assertSee('name="question_'.$question->id.'"', false)
        ->assertSee('checked', false);
});

it('blocks a quiz with an optionless question without creating an attempt', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, , $quiz, $question] = makeIntegrationAuditCourse($dosen, 'E');

    enrollIntegrationAuditStudent($student, $course);
    $question->options()->delete();

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), [])
        ->assertRedirect(route('mahasiswa.quizzes.take', $quiz))
        ->assertSessionHas('error');

    expect(QuizAttempt::where('student_id', $student->id)->count())->toBe(0);

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk()
        ->assertSee('belum siap dikerjakan')
        ->assertSee('Kembali ke mata kuliah')
        ->assertDontSee('Submit Kuis');
});

it('blocks submitting an empty quiz without creating an attempt', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course] = makeIntegrationAuditCourse($dosen, 'F');
    $quiz = $course->quizzes()->create(['title' => 'Kuis Audit Kosong']);

    enrollIntegrationAuditStudent($student, $course);

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), [])
        ->assertRedirect(route('mahasiswa.quizzes.take', $quiz))
        ->assertSessionHas('error');

    expect(QuizAttempt::where('student_id', $student->id)->count())->toBe(0);
});

it('keeps enrollment idempotent when a student enrolls twice', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course] = makeIntegrationAuditCourse($dosen, 'G');

    $this->actingAs($student)->post(route('mahasiswa.courses.enroll', $course))->assertRedirect();
    $this->actingAs($student)->post(route('mahasiswa.courses.enroll', $course))->assertRedirect();

    expect(Enrollment::where('student_id', $student->id)
        ->where('course_id', $course->id)
        ->count())->toBe(1);
});

it('keeps student-only routes closed to lecturers and class analysis closed to students', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, , $quiz] = makeIntegrationAuditCourse($dosen, 'H');

    $this->actingAs($dosen)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertForbidden();

    $this->actingAs($student)
        ->get(route('dosen.analysis.index'))
        ->assertForbidden();

    $this->actingAs($student)
        ->get(route('mahasiswa.courses.show', $course))
        ->assertForbidden();
});
