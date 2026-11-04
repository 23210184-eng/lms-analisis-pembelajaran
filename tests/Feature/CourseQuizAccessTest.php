<?php

use App\Models\Course;
use App\Models\User;

beforeEach(function () {
    $this->seed();

    $this->budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $this->siti = User::where('email', 'siti@lms.test')->firstOrFail();
    $this->andi = User::where('email', 'andi@lms.test')->firstOrFail();
    $this->eka = User::where('email', 'eka@lms.test')->firstOrFail();

    $this->course = Course::where('code', 'PW101')->firstOrFail();
    $this->otherCourse = Course::where('code', 'SD301')->firstOrFail();
});

it('redirects guests from course pages to login', function () {
    $this->get(route('courses.index'))->assertRedirect(route('login'));
    $this->get(route('courses.show', $this->course))->assertRedirect(route('login'));
    $this->get(route('courses.quizzes.index', $this->course))->assertRedirect(route('login'));
});

it('shows a lecturer only their own courses on the course index', function () {
    $this->actingAs($this->budi)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Pemrograman Web')
        ->assertSee('Basis Data')
        ->assertDontSee('Struktur Data')
        ->assertDontSee('Jaringan Komputer');
});

it('lets a student browse the course catalog', function () {
    $this->actingAs($this->andi)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Pemrograman Web')
        ->assertSee('Struktur Data')
        ->assertSee('Masuk Kelas')
        ->assertSee('Daftar');
});

it('lets an enrolled student view course details and quizzes', function () {
    $this->actingAs($this->andi)
        ->get(route('courses.show', $this->course))
        ->assertOk()
        ->assertSee('Pemrograman Web');

    $this->actingAs($this->andi)
        ->get(route('courses.quizzes.index', $this->course))
        ->assertOk()
        ->assertSee('Kuis HTML & CSS')
        ->assertSee('Mulai Kuis')
        ->assertDontSee('+ Tambah Kuis')
        ->assertDontSee('Kelola Soal');
});

it('blocks a student from viewing course details and quizzes without enrollment', function () {
    $this->actingAs($this->eka)
        ->get(route('courses.show', $this->course))
        ->assertForbidden();

    $this->actingAs($this->eka)
        ->get(route('courses.quizzes.index', $this->course))
        ->assertForbidden();
});

it('blocks another lecturer from viewing course details and quizzes', function () {
    $this->actingAs($this->siti)
        ->get(route('courses.show', $this->course))
        ->assertForbidden();

    $this->actingAs($this->siti)
        ->get(route('courses.quizzes.index', $this->course))
        ->assertForbidden();
});

it('allows the owning lecturer to manage quizzes on their own course', function () {
    $this->actingAs($this->budi)
        ->get(route('courses.quizzes.index', $this->course))
        ->assertOk()
        ->assertSee('Kuis HTML & CSS')
        ->assertSee('+ Tambah Kuis')
        ->assertSee('Kelola Soal');
});

it('keeps quiz management routes closed to students even when enrolled', function () {
    $this->actingAs($this->andi)
        ->get(route('courses.quizzes.create', $this->course))
        ->assertForbidden();

    $this->actingAs($this->andi)
        ->post(route('courses.quizzes.store', $this->course), [
            'title' => 'Kuis Tidak Sah',
        ])
        ->assertForbidden();
});

it('returns not found for a course that does not exist instead of forbidden', function () {
    $this->actingAs($this->budi)
        ->get('/courses/999999/quizzes')
        ->assertNotFound();
});
