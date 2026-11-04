<?php

use App\Models\Course;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\User;

beforeEach(function () {
    $this->seed();

    $this->budi = User::where('email', 'budi@lms.test')->firstOrFail();
    $this->siti = User::where('email', 'siti@lms.test')->firstOrFail();
    $this->andi = User::where('email', 'andi@lms.test')->firstOrFail();
});

it('allows a lecturer to manage their own course', function () {
    $course = Course::where('code', 'PW101')->firstOrFail();

    $this->actingAs($this->budi)
        ->get(route('courses.edit', $course))
        ->assertOk();

    $this->actingAs($this->budi)
        ->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee('Kelola Kompetensi')
        ->assertSee('Kelola Materi')
        ->assertSee('Kelola Kuis');
});

it('blocks a lecturer from accessing another lecturer course', function () {
    $otherCourse = Course::where('code', 'SD301')->firstOrFail();

    $this->actingAs($this->budi)
        ->get(route('courses.edit', $otherCourse))
        ->assertForbidden();

    $this->actingAs($this->budi)
        ->get(route('courses.show', $otherCourse))
        ->assertForbidden();

    $this->actingAs($this->budi)
        ->get(route('courses.materials.index', $otherCourse))
        ->assertForbidden();
});

it('allows a student to take a quiz from an enrolled course', function () {
    $quiz = Quiz::whereHas('course', fn ($q) => $q->where('code', 'PW101'))->firstOrFail();

    $this->actingAs($this->andi)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk();
});

it('blocks a student from taking a quiz from a course they are not enrolled in', function () {
    $quiz = Quiz::whereHas('course', fn ($q) => $q->where('code', 'JK401'))->firstOrFail();

    $this->actingAs($this->andi)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertForbidden();

    $this->actingAs($this->andi)
        ->post(route('mahasiswa.quizzes.submit', $quiz))
        ->assertForbidden();
});

it('blocks a student from viewing material of a course they are not enrolled in', function () {
    $material = Material::whereHas('course', fn ($q) => $q->where('code', 'JK401'))->firstOrFail();

    $this->actingAs($this->andi)
        ->get(route('mahasiswa.materials.show', $material))
        ->assertForbidden();
});

it('allows a lecturer to access their own nested resources', function () {
    $course = Course::where('code', 'PW101')->firstOrFail();
    $quiz = $course->quizzes()->first();
    $question = $quiz->questions()->first();

    $this->actingAs($this->budi)->get(route('courses.competencies.index', $course))->assertOk();
    $this->actingAs($this->budi)->get(route('courses.materials.index', $course))->assertOk();
    $this->actingAs($this->budi)->get(route('courses.quizzes.index', $course))->assertOk();
    $this->actingAs($this->budi)->get(route('courses.quizzes.questions.index', [$course, $quiz]))->assertOk();
    $this->actingAs($this->budi)->get(route('courses.quizzes.questions.options.index', [$course, $quiz, $question]))->assertOk();
});

it('blocks a lecturer from accessing another lecturer nested resources', function () {
    $otherCourse = Course::where('code', 'SD301')->firstOrFail();
    $otherQuiz = $otherCourse->quizzes()->first();

    $this->actingAs($this->budi)
        ->get(route('courses.quizzes.questions.index', [$otherCourse, $otherQuiz]))
        ->assertForbidden();
});

it('returns 404 when a nested resource does not belong to its parent', function () {
    $course = Course::where('code', 'PW101')->firstOrFail();
    $foreignQuiz = Course::where('code', 'SD301')->firstOrFail()->quizzes()->first();

    $this->actingAs($this->budi)
        ->get(route('courses.quizzes.questions.index', [$course, $foreignQuiz]))
        ->assertNotFound();
});
