<?php

use App\Models\Competency;
use App\Models\Course;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('lists only materials and quizzes from the lecturers own courses', function () {
    $lecturer = User::factory()->dosen()->create();
    $otherLecturer = User::factory()->dosen()->create();

    $course = lecturerContentMakeCourse($lecturer, 'CNT-01', 'Mata Kuliah Konten');
    $otherCourse = lecturerContentMakeCourse($otherLecturer, 'CNT-02', 'Mata Kuliah Konten Lain');

    $material = Material::create([
        'course_id' => $course->id,
        'title' => 'Materi Milik Dosen',
    ]);
    $otherMaterial = Material::create([
        'course_id' => $otherCourse->id,
        'title' => 'Materi Dosen Lain',
    ]);
    $quiz = Quiz::create([
        'course_id' => $course->id,
        'title' => 'Kuis Milik Dosen',
    ]);
    $otherQuiz = Quiz::create([
        'course_id' => $otherCourse->id,
        'title' => 'Kuis Dosen Lain',
    ]);

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index'))
        ->assertOk()
        ->assertSee($material->title)
        ->assertDontSee($otherMaterial->title)
        ->assertSee(route('courses.materials.edit', [$course, $material]), false)
        ->assertSee(route('courses.materials.destroy', [$course, $material]), false);

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', ['tab' => 'kuis']))
        ->assertOk()
        ->assertSee($quiz->title)
        ->assertDontSee($otherQuiz->title)
        ->assertSee(route('courses.quizzes.questions.index', [$course, $quiz]), false)
        ->assertSee(route('courses.quizzes.edit', [$course, $quiz]), false)
        ->assertSee(route('courses.quizzes.destroy', [$course, $quiz]), false);

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', ['course' => $otherCourse->id]))
        ->assertNotFound();
});

it('filters materials and quizzes by owned course and title', function () {
    $lecturer = User::factory()->dosen()->create();
    $firstCourse = lecturerContentMakeCourse($lecturer, 'CNT-03', 'Mata Kuliah Pertama');
    $secondCourse = lecturerContentMakeCourse($lecturer, 'CNT-04', 'Mata Kuliah Kedua');

    $targetMaterial = Material::create([
        'course_id' => $firstCourse->id,
        'title' => 'Materi Algoritma Pencarian',
    ]);
    $otherMaterial = Material::create([
        'course_id' => $secondCourse->id,
        'title' => 'Materi Struktur Data',
    ]);
    $targetQuiz = Quiz::create([
        'course_id' => $firstCourse->id,
        'title' => 'Kuis Algoritma Pencarian',
    ]);
    $otherQuiz = Quiz::create([
        'course_id' => $secondCourse->id,
        'title' => 'Kuis Struktur Data',
    ]);

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', [
            'course' => $firstCourse->id,
            'q' => 'Pencarian',
        ]))
        ->assertOk()
        ->assertSee($targetMaterial->title)
        ->assertDontSee($otherMaterial->title);

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', [
            'course' => $firstCourse->id,
            'tab' => 'kuis',
            'q' => 'Pencarian',
        ]))
        ->assertOk()
        ->assertSee($targetQuiz->title)
        ->assertDontSee($otherQuiz->title);
});

it('shows nullable material competencies and quiz statistics', function () {
    $lecturer = User::factory()->dosen()->create();
    $course = lecturerContentMakeCourse($lecturer, 'CNT-05', 'Mata Kuliah Statistik');
    $competency = Competency::create([
        'course_id' => $course->id,
        'name' => 'Kompetensi Konten',
    ]);

    $materialWithCompetency = Material::create([
        'course_id' => $course->id,
        'competency_id' => $competency->id,
        'title' => 'Materi Berkompetensi',
    ]);
    $materialWithoutCompetency = Material::create([
        'course_id' => $course->id,
        'title' => 'Materi Tanpa Kompetensi',
    ]);

    $quiz = Quiz::create([
        'course_id' => $course->id,
        'title' => 'Kuis Statistik',
    ]);

    foreach (range(1, 2) as $index) {
        Question::create([
            'quiz_id' => $quiz->id,
            'competency_id' => $competency->id,
            'question' => 'Soal Statistik '.$index,
        ]);
    }

    $student = User::factory()->mahasiswa()->create();
    QuizAttempt::create(['quiz_id' => $quiz->id, 'student_id' => $student->id, 'score' => 80]);
    QuizAttempt::create(['quiz_id' => $quiz->id, 'student_id' => $student->id, 'score' => 90]);

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', ['course' => $course->id]))
        ->assertOk()
        ->assertViewHas('materials', function ($materials) use ($materialWithCompetency, $materialWithoutCompetency, $competency) {
            return $materials->firstWhere('id', $materialWithCompetency->id)->competency?->name === $competency->name
                && $materials->firstWhere('id', $materialWithoutCompetency->id)->competency === null;
        });

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', ['course' => $course->id, 'tab' => 'kuis']))
        ->assertOk()
        ->assertViewHas('quizzes', function ($quizzes) use ($quiz) {
            $row = $quizzes->firstWhere('id', $quiz->id);

            return $row->questions_count === 2
                && $row->attempts_count === 2
                && (int) round((float) $row->average_score) === 85;
        });
});

it('paginates materials and quizzes fifteen per page with query string', function () {
    $lecturer = User::factory()->dosen()->create();
    $course = lecturerContentMakeCourse($lecturer, 'CNT-06', 'Mata Kuliah Paginasi');

    foreach (range(1, 16) as $index) {
        Material::create([
            'course_id' => $course->id,
            'title' => 'Materi Paginasi '.$index,
        ]);

        Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis Paginasi '.$index,
        ]);
    }

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', [
            'course' => $course->id,
            'tab' => 'materi',
            'page' => 2,
        ]))
        ->assertOk()
        ->assertViewHas('materials', function ($materials) use ($course) {
            return $materials->total() === 16
                && $materials->count() === 1
                && $materials->currentPage() === 2
                && str_contains($materials->url(1), 'course='.$course->id);
        });

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', [
            'course' => $course->id,
            'tab' => 'kuis',
            'page' => 2,
        ]))
        ->assertOk()
        ->assertViewHas('quizzes', function ($quizzes) use ($course) {
            return $quizzes->total() === 16
                && $quizzes->count() === 1
                && $quizzes->currentPage() === 2
                && str_contains($quizzes->url(1), 'course='.$course->id);
        });
});

it('does not increase material queries when the number of materials grows', function () {
    $lecturer = User::factory()->dosen()->create();
    $course = lecturerContentMakeCourse($lecturer, 'CNT-07', 'Mata Kuliah Query Materi');
    $competency = Competency::create([
        'course_id' => $course->id,
        'name' => 'Kompetensi Query Materi',
    ]);

    Material::create([
        'course_id' => $course->id,
        'competency_id' => $competency->id,
        'title' => 'Materi Query Awal',
    ]);

    $this->actingAs($lecturer)->get(route('dosen.content.index', ['course' => $course->id]))->assertOk();

    DB::enableQueryLog();
    DB::flushQueryLog();
    $this->actingAs($lecturer)->get(route('dosen.content.index', ['course' => $course->id]))->assertOk();
    $baselineQueryCount = count(DB::getQueryLog());

    foreach (range(2, 10) as $index) {
        Material::create([
            'course_id' => $course->id,
            'competency_id' => $competency->id,
            'title' => 'Materi Query '.$index,
        ]);
    }

    DB::flushQueryLog();
    $this->actingAs($lecturer)->get(route('dosen.content.index', ['course' => $course->id]))->assertOk();
    $expandedQueryCount = count(DB::getQueryLog());
    DB::disableQueryLog();

    expect($expandedQueryCount)->toBe($baselineQueryCount);
});

it('does not increase quiz queries when the number of quizzes grows', function () {
    $lecturer = User::factory()->dosen()->create();
    $course = lecturerContentMakeCourse($lecturer, 'CNT-08', 'Mata Kuliah Query Kuis');
    $competency = Competency::create([
        'course_id' => $course->id,
        'name' => 'Kompetensi Query Kuis',
    ]);
    $student = User::factory()->mahasiswa()->create();

    lecturerContentMakeQuizWithAttempt($course, $competency, $student, 'Kuis Query Awal');

    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', ['course' => $course->id, 'tab' => 'kuis']))
        ->assertOk();

    DB::enableQueryLog();
    DB::flushQueryLog();
    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', ['course' => $course->id, 'tab' => 'kuis']))
        ->assertOk();
    $baselineQueryCount = count(DB::getQueryLog());

    foreach (range(2, 10) as $index) {
        lecturerContentMakeQuizWithAttempt($course, $competency, $student, 'Kuis Query '.$index);
    }

    DB::flushQueryLog();
    $this->actingAs($lecturer)
        ->get(route('dosen.content.index', ['course' => $course->id, 'tab' => 'kuis']))
        ->assertOk();
    $expandedQueryCount = count(DB::getQueryLog());
    DB::disableQueryLog();

    expect($expandedQueryCount)->toBe($baselineQueryCount);
});

it('forbids students from accessing the lecturer content page', function () {
    $student = User::factory()->mahasiswa()->create();

    $this->actingAs($student)
        ->get(route('dosen.content.index'))
        ->assertForbidden();
});

function lecturerContentMakeCourse(User $lecturer, string $code, string $name): Course
{
    return Course::create([
        'lecturer_id' => $lecturer->id,
        'name' => $name,
        'code' => $code,
        'description' => 'Mata kuliah untuk pengujian materi dan kuis.',
    ]);
}

function lecturerContentMakeQuizWithAttempt(
    Course $course,
    Competency $competency,
    User $student,
    string $title
): Quiz {
    $quiz = Quiz::create([
        'course_id' => $course->id,
        'title' => $title,
    ]);

    Question::create([
        'quiz_id' => $quiz->id,
        'competency_id' => $competency->id,
        'question' => 'Soal '.$title,
    ]);

    QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => 80,
    ]);

    return $quiz;
}
