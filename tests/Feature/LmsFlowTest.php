<?php

use App\Models\Answer;
use App\Models\Competency;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;

it('assigns the mahasiswa role by default on registration', function () {
    $this->post('/register', [
        'name' => 'Pengguna Baru',
        'email' => 'baru@lms.test',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    expect(User::where('email', 'baru@lms.test')->value('role'))->toBe('mahasiswa');
});

it('lets a lecturer build a complete course structure', function () {
    $dosen = User::factory()->dosen()->create();

    $this->actingAs($dosen)->post(route('courses.store'), [
        'name' => 'Kecerdasan Buatan',
        'code' => 'AI501',
        'description' => 'Dasar-dasar kecerdasan buatan.',
    ])->assertRedirect(route('courses.index'));

    $course = Course::where('code', 'AI501')->firstOrFail();
    expect($course->lecturer_id)->toBe($dosen->id);

    $this->actingAs($dosen)->post(route('courses.competencies.store', $course), [
        'name' => 'Searching A*',
        'description' => 'Memahami algoritma A*.',
    ])->assertRedirect(route('courses.competencies.index', $course));

    $competency = Competency::where('course_id', $course->id)->firstOrFail();

    $this->actingAs($dosen)->post(route('courses.materials.store', $course), [
        'competency_id' => $competency->id,
        'title' => 'Materi Searching A*',
        'description' => 'Penjelasan A*.',
        'content' => 'Konten A*.',
    ])->assertRedirect(route('courses.materials.index', $course));

    expect(Material::where('course_id', $course->id)->count())->toBe(1);

    $this->actingAs($dosen)->post(route('courses.quizzes.store', $course), [
        'title' => 'Kuis AI',
        'description' => 'Kuis dasar AI.',
    ])->assertRedirect(route('courses.quizzes.index', $course));

    $quiz = Quiz::where('course_id', $course->id)->firstOrFail();

    $this->actingAs($dosen)->post(route('courses.quizzes.questions.store', [$course, $quiz]), [
        'competency_id' => $competency->id,
        'question' => 'Apa itu A*?',
    ])->assertRedirect(route('courses.quizzes.questions.index', [$course, $quiz]));

    $question = Question::where('quiz_id', $quiz->id)->firstOrFail();

    $this->actingAs($dosen)->post(route('courses.quizzes.questions.options.store', [$course, $quiz, $question]), [
        'option' => 'Algoritma pencarian heuristik',
        'is_correct' => '1',
    ])->assertRedirect(route('courses.quizzes.questions.options.index', [$course, $quiz, $question]));

    expect(Option::where('question_id', $question->id)->where('is_correct', true)->count())->toBe(1);
});

it('lets a lecturer edit material and change its competency', function () {
    $dosen = User::factory()->dosen()->create();
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => 'Pemrograman Lanjut',
        'code' => 'PL501',
    ]);
    $firstCompetency = $course->competencies()->create(['name' => 'Dasar Pemrograman']);
    $secondCompetency = $course->competencies()->create(['name' => 'Struktur Data']);
    $material = $course->materials()->create([
        'competency_id' => $firstCompetency->id,
        'title' => 'Materi Awal',
        'description' => 'Deskripsi awal.',
        'content' => 'Isi awal.',
    ]);

    $this->actingAs($dosen)
        ->get(route('courses.materials.edit', [$course, $material]))
        ->assertOk()
        ->assertSee('name="competency_id"', false)
        ->assertSee($secondCompetency->name);

    $this->actingAs($dosen)
        ->put(route('courses.materials.update', [$course, $material]), [
            'competency_id' => $secondCompetency->id,
            'title' => 'Materi Diperbarui',
            'description' => 'Deskripsi baru.',
            'content' => 'Isi baru.',
        ])
        ->assertRedirect(route('courses.materials.index', $course));

    expect($material->fresh())
        ->competency_id->toBe($secondCompetency->id)
        ->title->toBe('Materi Diperbarui');
});

it('lets a student enroll, take a quiz, and see the analysis', function () {
    $this->seed();

    $student = User::where('email', 'eka@lms.test')->firstOrFail();
    $course = Course::where('code', 'PW101')->firstOrFail();
    $quiz = $course->quizzes()->with('questions.options')->firstOrFail();

    $this->actingAs($student)
        ->post(route('mahasiswa.courses.enroll', $course))
        ->assertRedirect(route('mahasiswa.courses.index'));

    expect(Enrollment::where('student_id', $student->id)->where('course_id', $course->id)->exists())
        ->toBeTrue();

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.take', $quiz))
        ->assertOk();

    $submissionToken = quizSubmissionToken($quiz);

    $answers = [];

    foreach ($quiz->questions as $question) {
        $answers['question_'.$question->id] = $question->options->firstWhere('is_correct', true)->id;
    }

    $this->actingAs($student)
        ->post(route('mahasiswa.quizzes.submit', $quiz), array_merge($answers, [
            'submission_token' => $submissionToken,
        ]))
        ->assertRedirect();

    $attempt = QuizAttempt::where('student_id', $student->id)
        ->where('quiz_id', $quiz->id)
        ->latest()
        ->firstOrFail();

    expect($attempt->score)->toBe(100);
    expect(Answer::where('quiz_attempt_id', $attempt->id)->count())->toBe($quiz->questions->count());

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.result', $attempt))
        ->assertOk()
        ->assertSee('Review Jawaban')
        ->assertSee('Jawaban Benar');

    $this->actingAs($student)
        ->get(route('mahasiswa.analysis'))
        ->assertOk()
        ->assertSee($course->name);
});

it('prevents a student from viewing another student quiz attempt', function () {
    $this->seed();

    $attempt = QuizAttempt::firstOrFail();
    $other = User::where('email', 'eka@lms.test')->firstOrFail();

    if ($attempt->student_id === $other->id) {
        $other = User::where('email', 'andi@lms.test')->firstOrFail();
    }

    $this->actingAs($other)
        ->get(route('mahasiswa.quizzes.result', $attempt))
        ->assertForbidden();
});
