<?php

use App\Models\Course;
use App\Models\User;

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

it('forbids a student from viewing the lecturer grade recap', function () {
    $andi = User::where('email', 'andi@lms.test')->firstOrFail();

    $this->actingAs($andi)
        ->get(route('dosen.grades.index'))
        ->assertForbidden();
});
