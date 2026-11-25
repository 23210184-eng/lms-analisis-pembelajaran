<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Str;

function makeProfileAcademicCourse(User $dosen): array
{
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => 'Mata Kuliah Profil',
        'code' => 'PRF-'.Str::upper(Str::random(8)),
        'description' => 'Mata kuliah uji penghapusan akun.',
    ]);

    $quiz = $course->quizzes()->create([
        'title' => 'Kuis Profil',
    ]);

    return [$course, $quiz];
}

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('mahasiswa account with quiz attempt history cannot be deleted', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, $quiz] = makeProfileAcademicCourse($dosen);

    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => 100,
    ]);

    $this->actingAs($student)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'password',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasErrorsIn('userDeletion', [
            'account' => 'Akun mahasiswa tidak dapat dihapus karena masih memiliki riwayat pengerjaan kuis atau data akademik.',
        ]);

    $this->assertAuthenticatedAs($student);
    $this->assertNotNull($student->fresh());
    $this->assertDatabaseHas('quiz_attempts', ['id' => $attempt->id]);
});

test('mahasiswa account with enrollment cannot be deleted', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course] = makeProfileAcademicCourse($dosen);

    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $this->actingAs($student)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'password',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasErrorsIn('userDeletion', 'account');

    $this->assertNotNull($student->fresh());
    $this->assertDatabaseHas('enrollments', [
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);
});

test('dosen account with courses cannot be deleted', function () {
    $dosen = User::factory()->dosen()->create();

    [$course] = makeProfileAcademicCourse($dosen);

    $this->actingAs($dosen)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'password',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasErrorsIn('userDeletion', [
            'account' => 'Akun dosen tidak dapat dihapus karena masih memiliki mata kuliah.',
        ]);

    $this->assertAuthenticatedAs($dosen);
    $this->assertNotNull($dosen->fresh());
    $this->assertDatabaseHas('courses', ['id' => $course->id]);
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
