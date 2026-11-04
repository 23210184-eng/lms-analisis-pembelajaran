<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\User;

it('lists only the lecturer own courses with aggregate metrics', function () {
    $dosen = User::factory()->dosen()->create();
    $otherDosen = User::factory()->dosen()->create();
    $students = User::factory()->mahasiswa()->count(2)->create();

    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => 'Mata Kuliah Metrik',
        'code' => 'METRIK-01',
        'description' => 'Mata kuliah untuk menguji kartu dosen.',
    ]);

    $otherCourse = Course::create([
        'lecturer_id' => $otherDosen->id,
        'name' => 'Mata Kuliah Dosen Lain',
        'code' => 'METRIK-02',
        'description' => 'Tidak boleh terlihat oleh dosen lain.',
    ]);

    foreach ($students as $student) {
        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    $course->materials()->createMany([
        ['title' => 'Materi Metrik Satu'],
        ['title' => 'Materi Metrik Dua'],
    ]);

    $quiz = $course->quizzes()->create(['title' => 'Kuis Metrik']);
    $otherQuiz = $otherCourse->quizzes()->create(['title' => 'Kuis Dosen Lain']);

    QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $students[0]->id,
        'score' => 100,
    ]);

    QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $students[1]->id,
        'score' => 50,
    ]);

    QuizAttempt::create([
        'quiz_id' => $otherQuiz->id,
        'student_id' => $students[0]->id,
        'score' => 30,
    ]);

    $this->actingAs($dosen)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Mata Kuliah Metrik')
        ->assertDontSee('Mata Kuliah Dosen Lain')
        ->assertViewHas('summaries', function ($summaries) use ($course) {
            $summary = $summaries->first(
                fn (array $item) => $item['course']->is($course)
            );

            return $summary !== null
                && $summary['student_count'] === 2
                && $summary['material_count'] === 2
                && $summary['quiz_count'] === 1
                && $summary['average_score'] === 75
                && $summary['at_risk_student_count'] === 1
                && $summary['status_distribution'] === [
                    'mastered' => 1,
                    'practice' => 0,
                    'not_mastered' => 1,
                ]
                && $summary['has_attempt_history'] === true;
        });
});

it('validates that the course code is unique', function () {
    $dosen = User::factory()->dosen()->create();

    Course::create([
        'lecturer_id' => $dosen->id,
        'name' => 'Mata Kuliah Pertama',
        'code' => 'UNIK-01',
    ]);

    $this->actingAs($dosen)
        ->post(route('courses.store'), [
            'name' => 'Mata Kuliah Duplikat',
            'code' => 'UNIK-01',
            'description' => 'Kode sudah dipakai.',
        ])
        ->assertSessionHasErrors([
            'code' => 'Kode mata kuliah sudah digunakan.',
        ]);

    $this->assertDatabaseMissing('courses', ['name' => 'Mata Kuliah Duplikat']);

    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => 'Mata Kuliah Kedua',
        'code' => 'UNIK-02',
    ]);

    $this->actingAs($dosen)
        ->put(route('courses.update', $course), [
            'name' => 'Mata Kuliah Kedua',
            'code' => 'UNIK-01',
            'description' => 'Mencoba memakai kode milik mata kuliah lain.',
        ])
        ->assertSessionHasErrors([
            'code' => 'Kode mata kuliah sudah digunakan.',
        ]);

    $this->actingAs($dosen)
        ->put(route('courses.update', $course), [
            'name' => 'Mata Kuliah Kedua Diperbarui',
            'code' => 'UNIK-02',
            'description' => 'Kode sendiri tetap boleh dipakai.',
        ])
        ->assertRedirect(route('courses.index'));

    expect($course->fresh())
        ->name->toBe('Mata Kuliah Kedua Diperbarui')
        ->code->toBe('UNIK-02');
});

it('blocks students from every lecturer course CRUD route', function () {
    $this->seed();

    $student = User::where('email', 'andi@lms.test')->firstOrFail();
    $course = Course::where('code', 'PW101')->firstOrFail();

    $this->actingAs($student)->get(route('courses.create'))->assertForbidden();
    $this->actingAs($student)->post(route('courses.store'), [
        'name' => 'Mata Kuliah Tidak Sah',
        'code' => 'TIDAK-SAH',
    ])->assertForbidden();
    $this->actingAs($student)->get(route('courses.edit', $course))->assertForbidden();
    $this->actingAs($student)->put(route('courses.update', $course), [
        'name' => 'Diubah Mahasiswa',
        'code' => 'PW101',
    ])->assertForbidden();
    $this->actingAs($student)->delete(route('courses.destroy', $course))->assertForbidden();

    $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Pemrograman Web']);
});

it('disables the delete action when a course has quiz attempt history', function () {
    $this->seed();

    $budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $course = Course::where('code', 'PW101')->firstOrFail();

    $this->actingAs($budi)
        ->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee('Mata kuliah ini sudah memiliki riwayat pengerjaan kuis dan tidak dapat dihapus')
        ->assertSee('Hapus Mata Kuliah')
        ->assertSee('disabled', false)
        ->assertSee('Lihat Rekap Nilai Mata Kuliah')
        ->assertDontSee('value="DELETE"', false);
});

it('shows an active delete form for a course without quiz attempt history', function () {
    $dosen = User::factory()->dosen()->create();
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => 'Mata Kuliah Tanpa Riwayat',
        'code' => 'TANPA-RIWAYAT',
        'description' => 'Belum memiliki pengerjaan kuis.',
    ]);

    $this->actingAs($dosen)
        ->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee(route('courses.destroy', $course), false)
        ->assertSee('value="DELETE"', false)
        ->assertDontSee('Mata kuliah ini sudah memiliki riwayat pengerjaan kuis dan tidak dapat dihapus');
});
