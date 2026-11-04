<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

beforeEach(function () {
    $this->seed();
});

it('shows owned course cards with only the course detail shortcut', function () {
    $budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $course = Course::where('code', 'PW101')->firstOrFail();
    $otherCourse = Course::where('code', 'SD301')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('dosen.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Dosen')
        ->assertSee('Selamat datang, '.$budi->name)
        ->assertSee('Mata Kuliah yang Saya Ampu')
        ->assertSee($course->name)
        ->assertSee($course->code)
        ->assertSee('Mahasiswa')
        ->assertSee('Materi')
        ->assertSee('Kuis')
        ->assertSee('Buka Mata Kuliah')
        ->assertSee(route('courses.show', $course), false)
        ->assertDontSee('Rata-rata Nilai')
        ->assertDontSee('Kompetensi Terlemah')
        ->assertDontSee('Aksi Cepat')
        ->assertDontSee(route('courses.students.index', $course), false)
        ->assertDontSee(route('courses.materials.index', $course), false)
        ->assertDontSee(route('courses.quizzes.index', $course), false)
        ->assertDontSee(route('dosen.grades.index', ['course' => $course->id]), false)
        ->assertDontSee(route('dosen.analysis.index', ['course' => $course->id]), false)
        ->assertDontSee($otherCourse->name)
        ->assertDontSee(route('courses.show', $otherCourse), false);
});

it('shows enrollment material and quiz counts for each owned course', function () {
    $dosen = User::factory()->dosen()->create();
    $students = User::factory()->mahasiswa()->count(2)->create();

    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => 'Mata Kuliah Ringkas',
        'code' => 'RINGKAS-01',
        'description' => 'Mata kuliah untuk menguji kartu dashboard.',
    ]);

    $course->materials()->createMany([
        ['title' => 'Materi Satu'],
        ['title' => 'Materi Dua'],
    ]);

    $course->quizzes()->create([
        'title' => 'Kuis Ringkas',
        'description' => 'Kuis untuk menguji kartu dashboard.',
    ]);

    foreach ($students as $student) {
        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    $this->actingAs($dosen)
        ->get(route('dosen.dashboard'))
        ->assertOk()
        ->assertSee('Mata Kuliah Ringkas')
        ->assertViewHas('courses', function ($courses) {
            $course = $courses->first();

            return $courses->count() === 1
                && $course->enrollments_count === 2
                && $course->materials_count === 2
                && $course->quizzes_count === 1;
        });
});

it('shows material and quiz shortcuts only for the lecturer own courses', function () {
    $budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $course = Course::where('code', 'PW101')->firstOrFail();
    $otherCourse = Course::where('code', 'SD301')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee(route('courses.materials.index', $course), false)
        ->assertSee(route('courses.quizzes.index', $course), false)
        ->assertDontSee($otherCourse->name)
        ->assertDontSee(route('courses.materials.index', $otherCourse), false)
        ->assertDontSee(route('courses.quizzes.index', $otherCourse), false);
});

it('links the course detail grade recap to that specific course', function () {
    $budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $course = Course::where('code', 'PW101')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee('Lihat Rekap Nilai Mata Kuliah')
        ->assertSee(route('dosen.grades.index', ['course' => $course->id]), false);
});

it('filters the grade recap and class analysis to an owned course', function () {
    $budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $course = Course::where('code', 'PW101')->firstOrFail();
    $otherCourse = Course::where('code', 'SD301')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('dosen.grades.index', ['course' => $course->id]))
        ->assertOk()
        ->assertSee('Menampilkan rekap nilai untuk '.$course->name)
        ->assertDontSee('BD201');

    $this->actingAs($budi)
        ->get(route('dosen.analysis.index', ['course' => $course->id]))
        ->assertOk()
        ->assertSee('Menampilkan analisis untuk '.$course->name)
        ->assertDontSee('BD201');

    $this->actingAs($budi)
        ->get(route('dosen.grades.index', ['course' => $otherCourse->id]))
        ->assertNotFound();

    $this->actingAs($budi)
        ->get(route('dosen.analysis.index', ['course' => $otherCourse->id]))
        ->assertNotFound();
});

it('shows an empty state when the lecturer has no courses', function () {
    $dosen = User::factory()->dosen()->create();

    $this->actingAs($dosen)
        ->get(route('dosen.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Dosen')
        ->assertSee('Selamat datang, '.$dosen->name)
        ->assertSee('Mata Kuliah yang Saya Ampu')
        ->assertSee('Belum ada mata kuliah')
        ->assertSee('Anda belum memiliki mata kuliah yang diampu.')
        ->assertViewHas('courses', fn ($courses) => $courses->isEmpty())
        ->assertDontSee('Buka Mata Kuliah');

    $this->actingAs($dosen)
        ->get(route('dosen.grades.index'))
        ->assertOk()
        ->assertSee('Belum ada mata kuliah');

    $this->actingAs($dosen)
        ->get(route('dosen.analysis.index'))
        ->assertOk()
        ->assertSee('Belum ada kelas untuk dianalisis');
});
