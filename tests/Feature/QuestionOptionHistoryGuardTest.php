<?php

use App\Models\Course;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Str;

function historyGuardCourse(User $dosen, string $label): array
{
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => "Mata Kuliah Guard {$label}",
        'code' => 'GRD-'.Str::upper(Str::random(8)),
        'description' => "Mata kuliah uji guard riwayat {$label}.",
    ]);

    $competency = $course->competencies()->create([
        'name' => "Kompetensi Guard {$label}",
    ]);

    $quiz = $course->quizzes()->create([
        'title' => "Kuis Guard {$label}",
    ]);

    return [$course, $competency, $quiz];
}

function historyGuardQuestion(Quiz $quiz, int $competencyId, string $label): array
{
    $question = $quiz->questions()->create([
        'competency_id' => $competencyId,
        'question' => "Soal guard {$label}?",
    ]);

    $correct = $question->options()->create([
        'option' => "Jawaban benar {$label}",
        'is_correct' => true,
    ]);

    $wrong = $question->options()->create([
        'option' => "Jawaban salah {$label}",
        'is_correct' => false,
    ]);

    return [$question, $correct, $wrong];
}

function historyGuardAttempt(User $student, Quiz $quiz, Question $question, Option $chosen): QuizAttempt
{
    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => $chosen->is_correct ? 100 : 0,
    ]);

    $attempt->answers()->create([
        'question_id' => $question->id,
        'option_id' => $chosen->id,
        'is_correct' => $chosen->is_correct,
    ]);

    return $attempt;
}

it('rejects changing is_correct after a quiz has attempts', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'A');
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'A');
    historyGuardAttempt($student, $quiz, $question, $wrong);

    $this->actingAs($dosen)
        ->from(route('courses.quizzes.questions.options.edit', [$course, $quiz, $question, $correct]))
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $correct]), [
            'option' => $correct->option,
        ])
        ->assertSessionHasErrors([
            'is_correct' => 'Status jawaban benar tidak dapat diubah karena kuis sudah memiliki riwayat pengerjaan mahasiswa.',
        ]);

    expect($correct->fresh()->is_correct)->toBeTrue();
});

it('allows editing option text after a quiz has attempts', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'B');
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'B');
    historyGuardAttempt($student, $quiz, $question, $wrong);

    $this->actingAs($dosen)
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $correct]), [
            'option' => 'Teks pilihan diperbarui',
            'is_correct' => '1',
        ])
        ->assertRedirect(route('courses.quizzes.questions.options.index', [$course, $quiz, $question]));

    expect($correct->fresh())
        ->option->toBe('Teks pilihan diperbarui')
        ->is_correct->toBeTrue();
});

it('rejects adding an option after a quiz has attempts', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'C');
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'C');
    historyGuardAttempt($student, $quiz, $question, $wrong);

    $before = $question->options()->count();

    $this->actingAs($dosen)
        ->from(route('courses.quizzes.questions.options.create', [$course, $quiz, $question]))
        ->post(route('courses.quizzes.questions.options.store', [$course, $quiz, $question]), [
            'option' => 'Pilihan baru',
        ])
        ->assertSessionHasErrors([
            'option' => 'Pilihan jawaban tidak dapat ditambahkan karena kuis sudah memiliki riwayat pengerjaan mahasiswa.',
        ]);

    expect($question->options()->count())->toBe($before);
});

it('rejects deleting an option after a quiz has attempts even if it was never chosen', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'D');
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'D');
    historyGuardAttempt($student, $quiz, $question, $wrong);

    $unused = $question->options()->create([
        'option' => 'Pilihan tidak dipakai',
        'is_correct' => false,
    ]);

    $this->actingAs($dosen)
        ->delete(route('courses.quizzes.questions.options.destroy', [$course, $quiz, $question, $unused]))
        ->assertSessionHas('error', 'Pilihan jawaban tidak dapat dihapus karena kuis sudah memiliki riwayat pengerjaan mahasiswa.');

    expect(Option::find($unused->id))->not->toBeNull();
});

it('rejects changing question competency after a quiz has attempts', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'E');
    $otherCompetency = $course->competencies()->create(['name' => 'Kompetensi Lain E']);
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'E');
    historyGuardAttempt($student, $quiz, $question, $wrong);

    $this->actingAs($dosen)
        ->from(route('courses.quizzes.questions.edit', [$course, $quiz, $question]))
        ->put(route('courses.quizzes.questions.update', [$course, $quiz, $question]), [
            'competency_id' => $otherCompetency->id,
            'question' => $question->question,
        ])
        ->assertSessionHasErrors([
            'competency_id' => 'Kompetensi soal tidak dapat diubah karena kuis sudah memiliki riwayat pengerjaan mahasiswa.',
        ]);

    expect($question->fresh()->competency_id)->toBe($competency->id);
});

it('allows editing question text after a quiz has attempts', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'F');
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'F');
    historyGuardAttempt($student, $quiz, $question, $wrong);

    $this->actingAs($dosen)
        ->put(route('courses.quizzes.questions.update', [$course, $quiz, $question]), [
            'competency_id' => $competency->id,
            'question' => 'Teks soal diperbarui',
        ])
        ->assertRedirect(route('courses.quizzes.questions.index', [$course, $quiz]));

    expect($question->fresh()->question)->toBe('Teks soal diperbarui');
});

it('keeps questions without attempts freely editable', function () {
    $dosen = User::factory()->dosen()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'G');
    $otherCompetency = $course->competencies()->create(['name' => 'Kompetensi Lain G']);

    $question = $quiz->questions()->create([
        'competency_id' => $competency->id,
        'question' => 'Soal bebas?',
    ]);

    $option = $question->options()->create([
        'option' => 'Pilihan bebas',
        'is_correct' => false,
    ]);

    $this->actingAs($dosen)
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $option]), [
            'option' => 'Pilihan bebas diubah',
            'is_correct' => '1',
        ])
        ->assertRedirect(route('courses.quizzes.questions.options.index', [$course, $quiz, $question]));

    expect($option->fresh())
        ->option->toBe('Pilihan bebas diubah')
        ->is_correct->toBeTrue();

    $this->actingAs($dosen)
        ->post(route('courses.quizzes.questions.options.store', [$course, $quiz, $question]), [
            'option' => 'Pilihan tambahan',
        ])
        ->assertRedirect(route('courses.quizzes.questions.options.index', [$course, $quiz, $question]));

    $this->actingAs($dosen)
        ->put(route('courses.quizzes.questions.update', [$course, $quiz, $question]), [
            'competency_id' => $otherCompetency->id,
            'question' => 'Soal bebas diubah',
        ])
        ->assertRedirect(route('courses.quizzes.questions.index', [$course, $quiz]));

    $added = $question->options()->where('option', 'Pilihan tambahan')->firstOrFail();

    $this->actingAs($dosen)
        ->delete(route('courses.quizzes.questions.options.destroy', [$course, $quiz, $question, $added]))
        ->assertSessionHas('success');

    expect($question->fresh()->competency_id)->toBe($otherCompetency->id)
        ->and($question->options()->count())->toBe(1)
        ->and(Option::find($added->id))->toBeNull();
});

it('rejects marking a second option correct when one is already correct', function () {
    $dosen = User::factory()->dosen()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'H');
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'H');

    $this->actingAs($dosen)
        ->from(route('courses.quizzes.questions.options.edit', [$course, $quiz, $question, $wrong]))
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $wrong]), [
            'option' => $wrong->option,
            'is_correct' => '1',
        ])
        ->assertSessionHasErrors([
            'is_correct' => 'Soal ini sudah memiliki jawaban benar. Nonaktifkan jawaban benar sebelumnya terlebih dahulu.',
        ]);

    expect($wrong->fresh()->is_correct)->toBeFalse();

    $this->actingAs($dosen)
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $correct]), [
            'option' => 'Teks jawaban benar diperbarui',
            'is_correct' => '1',
        ])
        ->assertRedirect(route('courses.quizzes.questions.options.index', [$course, $quiz, $question]));

    $this->actingAs($dosen)
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $correct]), [
            'option' => 'Teks jawaban benar diperbarui',
        ])
        ->assertRedirect(route('courses.quizzes.questions.options.index', [$course, $quiz, $question]));

    $this->actingAs($dosen)
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $wrong]), [
            'option' => $wrong->option,
            'is_correct' => '1',
        ])
        ->assertRedirect(route('courses.quizzes.questions.options.index', [$course, $quiz, $question]));

    expect($correct->fresh()->is_correct)->toBeFalse()
        ->and($wrong->fresh()->is_correct)->toBeTrue();
});

it('rejects adding a second correct option when one is already correct', function () {
    $dosen = User::factory()->dosen()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'I');
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'I');

    $before = $question->options()->count();

    $this->actingAs($dosen)
        ->from(route('courses.quizzes.questions.options.create', [$course, $quiz, $question]))
        ->post(route('courses.quizzes.questions.options.store', [$course, $quiz, $question]), [
            'option' => 'Jawaban benar kedua',
            'is_correct' => '1',
        ])
        ->assertSessionHasErrors([
            'is_correct' => 'Soal ini sudah memiliki jawaban benar. Nonaktifkan jawaban benar sebelumnya terlebih dahulu.',
        ]);

    expect($question->options()->count())->toBe($before);
});

it('shows lock errors on the edit pages instead of returning a server error', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'J');
    $otherCompetency = $course->competencies()->create(['name' => 'Kompetensi Lain J']);
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'J');
    historyGuardAttempt($student, $quiz, $question, $wrong);

    $this->actingAs($dosen)
        ->from(route('courses.quizzes.questions.options.edit', [$course, $quiz, $question, $correct]))
        ->followingRedirects()
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $correct]), [
            'option' => $correct->option,
        ])
        ->assertOk()
        ->assertSee('Status jawaban benar tidak dapat diubah karena kuis sudah memiliki riwayat pengerjaan mahasiswa.');

    $this->actingAs($dosen)
        ->from(route('courses.quizzes.questions.edit', [$course, $quiz, $question]))
        ->followingRedirects()
        ->put(route('courses.quizzes.questions.update', [$course, $quiz, $question]), [
            'competency_id' => $otherCompetency->id,
            'question' => $question->question,
        ])
        ->assertOk()
        ->assertSee('Kompetensi soal tidak dapat diubah karena kuis sudah memiliki riwayat pengerjaan mahasiswa.');

    $this->actingAs($dosen)
        ->from(route('courses.quizzes.questions.options.create', [$course, $quiz, $question]))
        ->followingRedirects()
        ->post(route('courses.quizzes.questions.options.store', [$course, $quiz, $question]), [
            'option' => 'Pilihan baru',
        ])
        ->assertOk()
        ->assertSee('Pilihan jawaban tidak dapat ditambahkan karena kuis sudah memiliki riwayat pengerjaan mahasiswa.');
});

it('keeps the student review unchanged after a rejected edit', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, $competency, $quiz] = historyGuardCourse($dosen, 'K');
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'K');
    $attempt = historyGuardAttempt($student, $quiz, $question, $wrong);

    $before = $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.result', $attempt))
        ->assertOk()
        ->getContent();

    $reviewBefore = Str::between($before, 'Review Jawaban', 'Kerjakan Lagi');

    $this->actingAs($dosen)
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $correct]), [
            'option' => $correct->option,
        ])
        ->assertSessionHasErrors('is_correct');

    $this->flushSession();

    $after = $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.result', $attempt))
        ->assertOk()
        ->getContent();

    $reviewAfter = Str::between($after, 'Review Jawaban', 'Kerjakan Lagi');

    expect($reviewAfter)->toBe($reviewBefore)
        ->and($reviewAfter)->toContain($correct->option)
        ->and($reviewAfter)->toContain('Jawaban Benar');
});

it('does not let another lecturer change or delete options on someone else quiz', function () {
    $owner = User::factory()->dosen()->create();
    $otherDosen = User::factory()->dosen()->create();
    [$course, $competency, $quiz] = historyGuardCourse($owner, 'L');
    [$question, $correct, $wrong] = historyGuardQuestion($quiz, $competency->id, 'L');

    $this->actingAs($otherDosen)
        ->put(route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $correct]), [
            'option' => 'Diubah dosen lain',
            'is_correct' => '1',
        ])
        ->assertForbidden();

    $this->actingAs($otherDosen)
        ->delete(route('courses.quizzes.questions.options.destroy', [$course, $quiz, $question, $wrong]))
        ->assertForbidden();

    expect($correct->fresh()->option)->toBe($correct->option)
        ->and(Option::find($wrong->id))->not->toBeNull();
});
