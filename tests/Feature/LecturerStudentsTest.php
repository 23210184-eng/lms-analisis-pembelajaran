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

it('lists only students from the lecturers own courses and links their detail pages', function () {
    $lecturer = User::factory()->dosen()->create();
    $otherLecturer = User::factory()->dosen()->create();

    $firstCourse = lecturerStudentsMakeCourse($lecturer, 'MHS-01', 'Mata Kuliah Satu');
    $secondCourse = lecturerStudentsMakeCourse($lecturer, 'MHS-02', 'Mata Kuliah Dua');
    $otherCourse = lecturerStudentsMakeCourse($otherLecturer, 'MHS-03', 'Mata Kuliah Lain');

    $firstStudent = User::factory()->mahasiswa()->create([
        'name' => 'Mahasiswa Mata Kuliah Satu',
        'email' => 'mahasiswa.satu@lms.test',
    ]);
    $secondStudent = User::factory()->mahasiswa()->create([
        'name' => 'Mahasiswa Mata Kuliah Dua',
        'email' => 'mahasiswa.dua@lms.test',
    ]);
    $otherStudent = User::factory()->mahasiswa()->create([
        'name' => 'Mahasiswa Mata Kuliah Lain',
        'email' => 'mahasiswa.lain@lms.test',
    ]);

    Enrollment::create(['student_id' => $firstStudent->id, 'course_id' => $firstCourse->id]);
    Enrollment::create(['student_id' => $secondStudent->id, 'course_id' => $secondCourse->id]);
    Enrollment::create(['student_id' => $otherStudent->id, 'course_id' => $otherCourse->id]);

    $this->actingAs($lecturer)
        ->get(route('dosen.students.index'))
        ->assertOk()
        ->assertSee($firstStudent->name)
        ->assertSee($secondStudent->name)
        ->assertDontSee($otherStudent->name)
        ->assertDontSee($otherCourse->name)
        ->assertSee(route('courses.students.show', [$firstCourse, $firstStudent]), false)
        ->assertSee(route('courses.students.show', [$secondCourse, $secondStudent]), false);

    $this->actingAs($lecturer)
        ->get(route('courses.students.show', [$firstCourse, $firstStudent]))
        ->assertOk();

    $this->actingAs($lecturer)
        ->get(route('courses.students.show', [$firstCourse, $otherStudent]))
        ->assertNotFound();
});

it('filters the student list by owned course', function () {
    $lecturer = User::factory()->dosen()->create();
    $otherLecturer = User::factory()->dosen()->create();

    $course = lecturerStudentsMakeCourse($lecturer, 'MHS-04', 'Mata Kuliah Dipilih');
    $otherCourse = lecturerStudentsMakeCourse($otherLecturer, 'MHS-05', 'Mata Kuliah Dosen Lain');
    $student = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Dipilih']);
    $otherStudent = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Dosen Lain']);

    Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
    Enrollment::create(['student_id' => $otherStudent->id, 'course_id' => $otherCourse->id]);

    $this->actingAs($lecturer)
        ->get(route('dosen.students.index', ['course' => $course->id]))
        ->assertOk()
        ->assertSee($student->name)
        ->assertDontSee($otherStudent->name);

    $this->actingAs($lecturer)
        ->get(route('dosen.students.index', ['course' => $otherCourse->id]))
        ->assertNotFound();
});

it('forbids students from accessing the lecturer student list', function () {
    $student = User::factory()->mahasiswa()->create();

    $this->actingAs($student)
        ->get(route('dosen.students.index'))
        ->assertForbidden();
});

it('filters students by name or email', function () {
    $lecturer = User::factory()->dosen()->create();
    $course = lecturerStudentsMakeCourse($lecturer, 'MHS-06', 'Mata Kuliah Pencarian');
    $target = User::factory()->mahasiswa()->create([
        'name' => 'Nama Pencarian Khusus',
        'email' => 'pencarian.khusus@lms.test',
    ]);
    $other = User::factory()->mahasiswa()->create([
        'name' => 'Mahasiswa Lain',
        'email' => 'mahasiswa.lain@lms.test',
    ]);

    Enrollment::create(['student_id' => $target->id, 'course_id' => $course->id]);
    Enrollment::create(['student_id' => $other->id, 'course_id' => $course->id]);

    $this->actingAs($lecturer)
        ->get(route('dosen.students.index', ['q' => 'Pencarian Khusus']))
        ->assertOk()
        ->assertSee($target->name)
        ->assertDontSee($other->name);

    $this->actingAs($lecturer)
        ->get(route('dosen.students.index', ['q' => 'pencarian.khusus@']))
        ->assertOk()
        ->assertSee($target->name)
        ->assertDontSee($other->name);
});

it('orders students by risk and filters by risk status', function () {
    $lecturer = User::factory()->dosen()->create();
    $course = lecturerStudentsMakeCourse($lecturer, 'MHS-07', 'Mata Kuliah Risiko');
    [$competency, $quiz, $question, $correctOption, $wrongOption] = lecturerStudentsMakeQuiz($course, 'Kompetensi Risiko');

    $highRisk = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Risiko Tinggi']);
    $warning = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Waspada']);
    $safe = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Baik']);

    foreach ([$highRisk, $warning, $safe] as $student) {
        Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
    }

    lecturerStudentsCreateAttempt($highRisk, $quiz, $question, $wrongOption, false, 40);
    lecturerStudentsCreateAttempt($warning, $quiz, $question, $correctOption, true, 70);
    lecturerStudentsCreateAttempt($safe, $quiz, $question, $correctOption, true, 90);

    $this->actingAs($lecturer)
        ->get(route('dosen.students.index'))
        ->assertOk()
        ->assertViewHas('students', function ($students) use ($highRisk, $warning, $safe) {
            return $students->getCollection()->pluck('student.name')->all() === [
                $highRisk->name,
                $warning->name,
                $safe->name,
            ];
        });

    $this->actingAs($lecturer)
        ->get(route('dosen.students.index', ['status' => 'waspada']))
        ->assertOk()
        ->assertSee($warning->name)
        ->assertDontSee($highRisk->name)
        ->assertDontSee($safe->name)
        ->assertViewHas('students', fn ($students) => $students->total() === 1);
});

it('paginates students fifteen per page while keeping the query string', function () {
    $lecturer = User::factory()->dosen()->create();
    $course = lecturerStudentsMakeCourse($lecturer, 'MHS-08', 'Mata Kuliah Paginasi');
    $students = User::factory()->mahasiswa()->count(16)->create();

    foreach ($students as $student) {
        Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
    }

    $this->actingAs($lecturer)
        ->get(route('dosen.students.index', ['status' => 'baik', 'page' => 2]))
        ->assertOk()
        ->assertViewHas('students', function ($paginator) {
            return $paginator->total() === 16
                && $paginator->count() === 1
                && $paginator->currentPage() === 2
                && str_contains($paginator->url(1), 'status=baik');
        });
});

it('does not increase queries when the number of students grows', function () {
    $lecturer = User::factory()->dosen()->create();
    $course = lecturerStudentsMakeCourse($lecturer, 'MHS-09', 'Mata Kuliah Query');
    [$competency, $quiz, $question, $correctOption] = lecturerStudentsMakeQuiz($course, 'Kompetensi Query');
    $service = app(LearningAnalysisService::class);

    $firstStudent = User::factory()->mahasiswa()->create();
    Enrollment::create(['student_id' => $firstStudent->id, 'course_id' => $course->id]);
    lecturerStudentsCreateAttempt($firstStudent, $quiz, $question, $correctOption, true, 80);

    $service->lecturerStudents(collect([$course]));

    DB::enableQueryLog();
    DB::flushQueryLog();
    $service->lecturerStudents(collect([$course]));
    $baselineQueryCount = count(DB::getQueryLog());

    foreach (range(2, 6) as $index) {
        $student = User::factory()->mahasiswa()->create(['name' => 'Mahasiswa Query '.$index]);
        Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
        lecturerStudentsCreateAttempt($student, $quiz, $question, $correctOption, true, 80);
    }

    DB::flushQueryLog();
    $service->lecturerStudents(collect([$course]));
    $expandedQueryCount = count(DB::getQueryLog());
    DB::disableQueryLog();

    expect($expandedQueryCount)->toBe($baselineQueryCount);
});

function lecturerStudentsMakeCourse(User $lecturer, string $code, string $name): Course
{
    return Course::create([
        'lecturer_id' => $lecturer->id,
        'name' => $name,
        'code' => $code,
        'description' => 'Mata kuliah untuk pengujian daftar mahasiswa.',
    ]);
}

function lecturerStudentsMakeQuiz(Course $course, string $competencyName): array
{
    $competency = Competency::create([
        'course_id' => $course->id,
        'name' => $competencyName,
    ]);

    $quiz = Quiz::create([
        'course_id' => $course->id,
        'title' => 'Kuis '.$competencyName,
        'description' => 'Kuis untuk pengujian daftar mahasiswa.',
    ]);

    $question = Question::create([
        'quiz_id' => $quiz->id,
        'competency_id' => $competency->id,
        'question' => 'Soal '.$competencyName,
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

    return [$competency, $quiz, $question, $correctOption, $wrongOption];
}

function lecturerStudentsCreateAttempt(
    User $student,
    Quiz $quiz,
    Question $question,
    Option $option,
    bool $isCorrect,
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
        'option_id' => $option->id,
        'is_correct' => $isCorrect,
    ]);

    return $attempt;
}
