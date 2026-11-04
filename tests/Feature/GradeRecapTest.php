<?php

use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

beforeEach(function () {
    $this->seed();
});

it('shows a grade recap only for the courses owned by the logged in lecturer', function () {
    $budi = User::where('email', 'budi@lms.test')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('dosen.grades.index'))
        ->assertOk()
        ->assertSee('Pemrograman Web')
        ->assertSee('Basis Data')
        ->assertDontSee('Struktur Data')
        ->assertDontSee('Jaringan Komputer');
});

it('does not expose attempts from another lecturer courses', function () {
    $budi = User::where('email', 'budi@lms.test')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('dosen.grades.index'))
        ->assertOk()
        ->assertDontSee('Eka Wulandari')
        ->assertDontSee('Kuis Struktur Data Dasar')
        ->assertDontSee('Kuis Subnetting & Routing');
});

it('ties every score to the correct course and quiz', function () {
    $budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $course = Course::where('code', 'PW101')->firstOrFail();
    $quiz = $course->quizzes()->orderBy('title')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('dosen.grades.index'))
        ->assertOk()
        ->assertSeeText($course->name)
        ->assertSeeText($quiz->title);
});

it('returns 404 for another lecturer course or quiz on recap and export', function () {
    $budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $otherCourse = Course::where('code', 'SD301')->firstOrFail();
    $otherQuiz = $otherCourse->quizzes()->firstOrFail();

    $routeNames = ['dosen.grades.index', 'dosen.grades.export'];

    foreach ($routeNames as $routeName) {
        $this->actingAs($budi)
            ->get(route($routeName, ['course' => $otherCourse->id]))
            ->assertNotFound();

        $this->actingAs($budi)
            ->get(route($routeName, ['quiz' => $otherQuiz->id]))
            ->assertNotFound();
    }
});

it('filters the recap by course, quiz, and student name', function () {
    $dosen = User::factory()->dosen()->create();
    $courseA = gradeRecapCourse($dosen, 'FILTER-A');
    $courseB = gradeRecapCourse($dosen, 'FILTER-B');
    $quizA = gradeRecapQuiz($courseA, 'FILTER-A');
    $quizB = gradeRecapQuiz($courseB, 'FILTER-B');
    $alice = User::factory()->mahasiswa()->create(['name' => 'Alice Filter']);
    $bob = User::factory()->mahasiswa()->create(['name' => 'Bob Filter']);

    $attemptA = gradeRecapAttempt($quizA, $alice, 80);
    gradeRecapAttempt($quizA, $bob, 90);
    $attemptB = gradeRecapAttempt($quizB, $alice, 60);

    $this->actingAs($dosen)
        ->get(route('dosen.grades.index', [
            'course' => $courseA->id,
            'quiz' => $quizA->id,
            'q' => 'Alice',
        ]))
        ->assertOk()
        ->assertViewHas('selectedCourse', fn (Course $course) => $course->is($courseA))
        ->assertViewHas('selectedQuiz', fn (Quiz $quiz) => $quiz->is($quizA))
        ->assertViewHas('attempts', fn (LengthAwarePaginator $attempts) => $attempts->total() === 1
            && $attempts->first()->is($attemptA))
        ->assertViewHas('summary', fn (array $summary) => $summary === [
            'attempt_count' => 1,
            'graded_attempt_count' => 1,
            'ungraded_attempt_count' => 0,
            'average_score' => 80,
            'highest_score' => 80,
            'lowest_score' => 80,
        ]);

    $this->actingAs($dosen)
        ->get(route('dosen.grades.index', ['q' => 'Alice']))
        ->assertOk()
        ->assertViewHas('selectedCourse', null)
        ->assertViewHas('attempts', fn (LengthAwarePaginator $attempts) => $attempts->total() === 2
            && $attempts->pluck('student.name')->unique()->all() === ['Alice Filter'])
        ->assertViewHas('summary', fn (array $summary) => $summary['attempt_count'] === 2
            && $summary['average_score'] === 70
            && $summary['highest_score'] === 80
            && $summary['lowest_score'] === 60);

    expect($attemptB->student->is($alice))->toBeTrue();
});

it('paginates the recap at fifteen rows and keeps the active query string', function () {
    $dosen = User::factory()->dosen()->create();
    $course = gradeRecapCourse($dosen, 'PAGINATION');
    $quiz = gradeRecapQuiz($course, 'PAGINATION');
    $student = User::factory()->mahasiswa()->create(['name' => 'PaginationStudent']);

    foreach (range(1, 16) as $index) {
        gradeRecapAttempt($quiz, $student, 80);
    }

    $this->actingAs($dosen)
        ->get(route('dosen.grades.index', ['q' => 'PaginationStudent']))
        ->assertOk()
        ->assertViewHas('attempts', fn (LengthAwarePaginator $attempts) => $attempts->total() === 16
            && $attempts->perPage() === 15
            && $attempts->count() === 15
            && $attempts->hasMorePages()
            && str_contains($attempts->url(2), 'q=PaginationStudent'))
        ->assertViewHas('summary', fn (array $summary) => $summary['attempt_count'] === 16);

    $this->actingAs($dosen)
        ->get(route('dosen.grades.index', ['q' => 'PaginationStudent', 'page' => 2]))
        ->assertOk()
        ->assertViewHas('attempts', fn (LengthAwarePaginator $attempts) => $attempts->count() === 1
            && $attempts->currentPage() === 2);
});

it('adds the configured status to every attempt', function () {
    $dosen = User::factory()->dosen()->create();
    $course = gradeRecapCourse($dosen, 'STATUS');
    $quiz = gradeRecapQuiz($course, 'STATUS');
    $student = User::factory()->mahasiswa()->create();

    $mastered = gradeRecapAttempt($quiz, $student, 80);
    $practice = gradeRecapAttempt($quiz, $student, 60);
    $notMastered = gradeRecapAttempt($quiz, $student, 40);
    $ungraded = gradeRecapAttempt($quiz, $student, null);

    $this->actingAs($dosen)
        ->get(route('dosen.grades.index', ['quiz' => $quiz->id]))
        ->assertOk()
        ->assertViewHas('attempts', function (LengthAwarePaginator $attempts) use (
            $mastered,
            $practice,
            $notMastered,
            $ungraded
        ) {
            $rows = $attempts->getCollection()->keyBy('id');

            return $rows->get($mastered->id)->status === config('lms.status_labels.mastered')
                && $rows->get($practice->id)->status === config('lms.status_labels.practice')
                && $rows->get($notMastered->id)->status === config('lms.status_labels.not_mastered')
                && $rows->get($ungraded->id)->status === 'Belum dinilai';
        })
        ->assertViewHas('summary', fn (array $summary) => $summary === [
            'attempt_count' => 4,
            'graded_attempt_count' => 3,
            'ungraded_attempt_count' => 1,
            'average_score' => 60,
            'highest_score' => 80,
            'lowest_score' => 40,
        ]);
});

it('exports only attempts that match the active filters', function () {
    $dosen = User::factory()->dosen()->create();
    $courseA = gradeRecapCourse($dosen, 'CSV-A');
    $courseB = gradeRecapCourse($dosen, 'CSV-B');
    $quizA = gradeRecapQuiz($courseA, 'CSV-A');
    $quizB = gradeRecapQuiz($courseB, 'CSV-B');
    $alice = User::factory()->mahasiswa()->create(['name' => 'Alice CSV']);
    $bob = User::factory()->mahasiswa()->create(['name' => 'Bob CSV']);

    gradeRecapAttempt($quizA, $alice, 80);
    gradeRecapAttempt($quizA, $bob, 70);
    gradeRecapAttempt($quizB, $alice, 60);

    $response = $this->actingAs($dosen)
        ->get(route('dosen.grades.export', [
            'course' => $courseA->id,
            'quiz' => $quizA->id,
            'q' => 'Alice',
        ]))
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $csv = $response->streamedContent();

    expect($csv)->toStartWith("\xEF\xBB\xBF")
        ->toContain($courseA->name)
        ->toContain($quizA->title)
        ->toContain($alice->name)
        ->toContain('Dikuasai')
        ->not->toContain($courseB->name)
        ->not->toContain($quizB->title)
        ->not->toContain($bob->name);
});

it('prefixes formula-like cells in the csv export', function () {
    $dosen = User::factory()->dosen()->create();
    $course = gradeRecapCourse($dosen, 'FORMULA');
    $course->update(['name' => '=Mata Kuliah Formula']);
    $quiz = gradeRecapQuiz($course, 'FORMULA');
    $quiz->update(['title' => '+Kuis Formula']);

    $students = collect(['-Negatif', '@At', '=Sama', '+Plus'])
        ->map(fn (string $name) => User::factory()->mahasiswa()->create(['name' => $name]));

    foreach ($students as $student) {
        gradeRecapAttempt($quiz, $student, 80);
    }

    $csv = $this->actingAs($dosen)
        ->get(route('dosen.grades.export'))
        ->assertOk()
        ->streamedContent();

    foreach (['=Mata Kuliah Formula', '+Kuis Formula', '-Negatif', '@At', '=Sama', '+Plus'] as $value) {
        expect($csv)->toContain("'".$value);
    }
});

it('forbids a student from viewing or exporting the lecturer grade recap', function () {
    $andi = User::where('email', 'andi@lms.test')->firstOrFail();

    $this->actingAs($andi)
        ->get(route('dosen.grades.index'))
        ->assertForbidden();

    $this->actingAs($andi)
        ->get(route('dosen.grades.export'))
        ->assertForbidden();
});

function gradeRecapCourse(User $lecturer, string $suffix): Course
{
    return Course::create([
        'lecturer_id' => $lecturer->id,
        'name' => 'Mata Kuliah '.$suffix,
        'code' => 'GR-'.$suffix,
        'description' => 'Mata kuliah untuk pengujian rekap nilai.',
    ]);
}

function gradeRecapQuiz(Course $course, string $suffix): Quiz
{
    return Quiz::create([
        'course_id' => $course->id,
        'title' => 'Kuis '.$suffix,
        'description' => 'Kuis untuk pengujian rekap nilai.',
    ]);
}

function gradeRecapAttempt(Quiz $quiz, User $student, ?int $score): QuizAttempt
{
    return QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => $score,
    ]);
}
