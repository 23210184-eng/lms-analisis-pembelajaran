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

beforeEach(function () {
    $this->lecturer = User::factory()->dosen()->create([
        'name' => 'Dosen Utama',
        'email' => 'dosen.utama@lms.test',
    ]);

    $this->otherLecturer = User::factory()->dosen()->create([
        'name' => 'Dosen Lain',
        'email' => 'dosen.lain@lms.test',
    ]);

    $this->course = Course::create([
        'lecturer_id' => $this->lecturer->id,
        'name' => 'Mata Kuliah Utama',
        'code' => 'STG701',
        'description' => 'Mata kuliah untuk pengujian tahap tujuh.',
    ]);

    $this->otherCourse = Course::create([
        'lecturer_id' => $this->otherLecturer->id,
        'name' => 'Mata Kuliah Lain',
        'code' => 'STG702',
        'description' => 'Mata kuliah milik dosen lain.',
    ]);

    $this->student = User::factory()->mahasiswa()->create([
        'name' => 'Mahasiswa Terdaftar',
        'email' => 'mahasiswa.terdaftar@lms.test',
    ]);

    $this->otherStudent = User::factory()->mahasiswa()->create([
        'name' => 'Mahasiswa Course Lain',
        'email' => 'mahasiswa.lain@lms.test',
    ]);

    $this->outsider = User::factory()->mahasiswa()->create([
        'name' => 'Mahasiswa Tidak Terdaftar',
        'email' => 'mahasiswa.luar@lms.test',
    ]);

    Enrollment::create([
        'student_id' => $this->student->id,
        'course_id' => $this->course->id,
    ]);

    Enrollment::create([
        'student_id' => $this->otherStudent->id,
        'course_id' => $this->otherCourse->id,
    ]);
});

it('allows a lecturer to see students enrolled in their own course', function () {
    $this->actingAs($this->lecturer)
        ->get(route('courses.students.index', $this->course))
        ->assertOk()
        ->assertSee($this->course->name)
        ->assertSee($this->student->name)
        ->assertSee($this->student->email);
});

it('forbids a lecturer from viewing students of another lecturers course', function () {
    $this->actingAs($this->lecturer)
        ->get(route('courses.students.index', $this->otherCourse))
        ->assertForbidden();
});

it('does not list students who are not enrolled in the course', function () {
    $this->actingAs($this->lecturer)
        ->get(route('courses.students.index', $this->course))
        ->assertOk()
        ->assertDontSee($this->outsider->name)
        ->assertDontSee($this->otherStudent->name);
});

it('allows a lecturer to open learning detail for an enrolled student', function () {
    $this->actingAs($this->lecturer)
        ->get(route('courses.students.show', [$this->course, $this->student]))
        ->assertOk()
        ->assertSee($this->student->name)
        ->assertSee($this->student->email)
        ->assertSee($this->course->name);
});

it('does not open learning detail for a student outside the course', function () {
    $this->actingAs($this->lecturer)
        ->get(route('courses.students.show', [$this->course, $this->outsider]))
        ->assertNotFound();

    $this->actingAs($this->lecturer)
        ->get(route('courses.students.show', [$this->course, $this->otherStudent]))
        ->assertNotFound();
});

it('forbids students from accessing lecturer student analysis pages', function () {
    $this->actingAs($this->student)
        ->get(route('courses.students.index', $this->course))
        ->assertForbidden();

    $this->actingAs($this->student)
        ->get(route('courses.students.show', [$this->course, $this->student]))
        ->assertForbidden();
});

it('does not leak one students data to another student through lecturer routes', function () {
    $this->actingAs($this->otherStudent)
        ->get(route('courses.students.show', [$this->course, $this->student]))
        ->assertForbidden();

    $this->actingAs($this->otherStudent)
        ->get(route('courses.students.show', [$this->course, $this->otherStudent]))
        ->assertForbidden();
});

it('excludes attempts without a score from averages and competency analysis', function () {
    $competency = Competency::create([
        'course_id' => $this->course->id,
        'name' => 'Kompetensi Tanpa Nilai',
        'description' => 'Kompetensi untuk menguji attempt tanpa nilai.',
    ]);

    [$quiz, $question, $correctOption, $wrongOption] = stage7MakeQuiz($this->course, $competency);

    stage7CreateAttempt($this->student, $quiz, $question, $correctOption, true, 80);
    stage7CreateAttempt($this->student, $quiz, $question, $wrongOption, false, null);

    $breakdown = app(LearningAnalysisService::class)->competencyBreakdown($this->student, $this->course);

    expect($breakdown)->toHaveCount(1)
        ->and($breakdown->first()['total_questions'])->toBe(1)
        ->and($breakdown->first()['correct_count'])->toBe(1)
        ->and($breakdown->first()['percentage'])->toBe(100);

    $this->actingAs($this->lecturer)
        ->get(route('courses.students.index', $this->course))
        ->assertOk()
        ->assertSee('80');

    $this->actingAs($this->lecturer)
        ->get(route('courses.students.show', [$this->course, $this->student]))
        ->assertOk()
        ->assertSee('80')
        ->assertSee('1 sudah dinilai');
});

it('only includes the selected course in the class competency summary', function () {
    $courseCompetency = Competency::create([
        'course_id' => $this->course->id,
        'name' => 'Kompetensi Course Utama',
    ]);

    [$quiz, $question, $correctOption] = stage7MakeQuiz($this->course, $courseCompetency, 'Kuis Course Utama');
    stage7CreateAttempt($this->student, $quiz, $question, $correctOption, true, 100);

    $otherCompetency = Competency::create([
        'course_id' => $this->otherCourse->id,
        'name' => 'Kompetensi Course Lain',
    ]);

    [$otherQuiz, $otherQuestion, $otherCorrectOption] = stage7MakeQuiz($this->otherCourse, $otherCompetency, 'Kuis Course Lain');
    stage7CreateAttempt($this->otherStudent, $otherQuiz, $otherQuestion, $otherCorrectOption, true, 100);

    $this->actingAs($this->lecturer)
        ->get(route('dosen.analysis.index', ['course' => $this->course->id]))
        ->assertOk()
        ->assertSee($courseCompetency->name)
        ->assertDontSee($otherCompetency->name);
});

it('shows an empty state when the course has no graded data', function () {
    $this->actingAs($this->lecturer)
        ->get(route('dosen.analysis.index', ['course' => $this->course->id]))
        ->assertOk()
        ->assertSee('Belum ada data penilaian')
        ->assertDontSee('0%');
});

it('shows lecturer name and email to enrolled students', function () {
    $this->actingAs($this->student)
        ->get(route('mahasiswa.courses.index'))
        ->assertOk()
        ->assertSee($this->lecturer->name)
        ->assertSee($this->lecturer->email);

    $this->actingAs($this->student)
        ->get(route('mahasiswa.courses.show', $this->course))
        ->assertOk()
        ->assertSee($this->lecturer->name)
        ->assertSee($this->lecturer->email)
        ->assertSee($this->course->name);
});

it('forbids a lecturer without courses from accessing another lecturers course data', function () {
    $newLecturer = User::factory()->dosen()->create([
        'name' => 'Dosen Baru',
        'email' => 'dosen.baru@lms.test',
    ]);

    $this->actingAs($newLecturer)
        ->get(route('courses.students.index', $this->otherCourse))
        ->assertForbidden();

    $this->actingAs($newLecturer)
        ->get(route('courses.students.show', [$this->otherCourse, $this->otherStudent]))
        ->assertForbidden();
});

function stage7MakeQuiz(Course $course, Competency $competency, string $title = 'Kuis Tahap Tujuh'): array
{
    $quiz = Quiz::create([
        'course_id' => $course->id,
        'title' => $title,
        'description' => 'Kuis untuk pengujian tahap tujuh.',
    ]);

    $question = Question::create([
        'quiz_id' => $quiz->id,
        'competency_id' => $competency->id,
        'question' => 'Soal untuk '.$title,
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

    return [$quiz, $question, $correctOption, $wrongOption];
}

function stage7CreateAttempt(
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

    Answer::create([
        'quiz_attempt_id' => $attempt->id,
        'question_id' => $question->id,
        'option_id' => $option->id,
        'is_correct' => $isCorrect,
    ]);

    return $attempt;
}
