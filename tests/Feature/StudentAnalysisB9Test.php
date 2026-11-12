<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\LearningAnalysisService;
use Database\Seeders\DosenDemoSeeder;
use Illuminate\Support\Facades\DB;

function createB9StudentData(User $student, User $lecturer, string $suffix = 'B9'): array
{
    $course = Course::create([
        'lecturer_id' => $lecturer->id,
        'name' => "Mata Kuliah {$suffix}",
        'code' => 'B9-'.strtoupper($suffix),
    ]);
    $competency = $course->competencies()->create(['name' => "Kompetensi {$suffix}"]);
    $quiz = $course->quizzes()->create(['title' => "Kuis {$suffix}"]);
    $question = $quiz->questions()->create(['competency_id' => $competency->id, 'question' => "Soal {$suffix}"]);
    $correct = $question->options()->create(['option' => "Benar {$suffix}", 'is_correct' => true]);
    $wrong = $question->options()->create(['option' => "Salah {$suffix}", 'is_correct' => false]);
    Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);

    return [$course, $competency, $quiz, $question, $correct, $wrong];
}

it('summarizes student trends, null scores, and recommendation thresholds', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [, $competency, $quiz, $question, $correct] = createB9StudentData($student, $lecturer);

    foreach ([40, 70, 55] as $index => $score) {
        $isCorrect = $index > 0;
        $attempt = QuizAttempt::create(['quiz_id' => $quiz->id, 'student_id' => $student->id, 'score' => $score]);
        $attempt->answers()->create(['question_id' => $question->id, 'option_id' => $correct->id, 'is_correct' => $isCorrect]);
    }
    QuizAttempt::create(['quiz_id' => $quiz->id, 'student_id' => $student->id, 'score' => null]);

    config(['lms.mastery.mastered' => 91]);
    $service = app(LearningAnalysisService::class);
    $trend = $service->attemptTrend($student)->first();

    expect($trend['nilai_terbaru'])->toBeNull()
        ->and($trend['nilai_tertinggi'])->toBe(70)
        ->and($trend['selisih_terhadap_sebelumnya'])->toBeNull()
        ->and($service->recommendationReasons($student)->first()['text'])->toBe("Penguasaan {$competency->name} 67%, di bawah ambang 91%")
        ->and($service->quizPerformance($student)->first()['nilai_terbaru'])->toBeNull()
        ->and($service->dashboardMetrics($student)['rata_rata_nilai_kuis'])->toBe(55)
        ->and($service->dashboardMetrics($student)['penguasaan_kompetensi'])->toBe(0);

    $correct->update(['is_correct' => false]);
    expect($service->attemptCompetencySummary($attempt)->first()['jawaban_benar'])->toBe(1);
});

it('keeps dashboard metrics null when the student has no assessed data', function () {
    $student = User::factory()->mahasiswa()->create();

    expect(app(LearningAnalysisService::class)->dashboardMetrics($student))->toBe([
        'rata_rata_nilai_kuis' => null,
        'penguasaan_kompetensi' => null,
    ]);
});

it('denies another student access to an attempt result and rejects lecturer and guest access', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    $otherStudent = User::factory()->mahasiswa()->create();
    [, , $quiz] = createB9StudentData($otherStudent, $lecturer, 'Privat');
    $attempt = QuizAttempt::create(['quiz_id' => $quiz->id, 'student_id' => $otherStudent->id, 'score' => 60]);

    $this->actingAs($student)->get(route('mahasiswa.quizzes.result', $attempt))->assertForbidden();
    $this->actingAs($lecturer)->get(route('mahasiswa.progress'))->assertForbidden();
    auth()->logout();
    $this->get(route('mahasiswa.quizzes.history'))->assertRedirect(route('login'));
});

it('returns the expected latest, highest, and difference for three scored attempts', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [, , $quiz] = createB9StudentData($student, $lecturer, 'Urutan');

    foreach ([40, 70, 55] as $score) {
        QuizAttempt::create(['quiz_id' => $quiz->id, 'student_id' => $student->id, 'score' => $score]);
    }

    $trend = app(LearningAnalysisService::class)->attemptTrend($student)->first();

    expect($trend['nilai_terbaru'])->toBe(55)
        ->and($trend['nilai_tertinggi'])->toBe(70)
        ->and($trend['selisih_terhadap_sebelumnya'])->toBe(-15);
});

it('shows course and mastery status in history and renders saved answers in the result review', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, , $quiz, $question, $correct, $wrong] = createB9StudentData($student, $lecturer, 'RiwayatStatus');

    $attempts = collect([85, 65, 50, null])->map(function (?int $score) use ($quiz, $student, $question, $correct, $wrong) {
        $attempt = QuizAttempt::create(['quiz_id' => $quiz->id, 'student_id' => $student->id, 'score' => $score]);
        $attempt->answers()->create([
            'question_id' => $question->id,
            'option_id' => $score === 50 ? $wrong->id : $correct->id,
            'is_correct' => $score !== 50,
        ]);

        return $attempt;
    });

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.history'))
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee('Dikuasai')
        ->assertSee('Perlu Latihan')
        ->assertSee('Belum Dikuasai')
        ->assertSee('Belum dinilai')
        ->assertSee('Lihat hasil');

    $this->actingAs($student)
        ->get(route('mahasiswa.quizzes.result', $attempts->first()))
        ->assertOk()
        ->assertSee('Review Jawaban')
        ->assertSee('Jawabanmu')
        ->assertSee('Jawaban Benar')
        ->assertSee('Benar')
        ->assertSee('Kerjakan Lagi')
        ->assertSee(route('mahasiswa.quizzes.take', $quiz), false);
});

it('filters progress and history by owned courses and rejects other or unknown courses', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    $otherStudent = User::factory()->mahasiswa()->create();
    [$course] = createB9StudentData($student, $lecturer, 'Terdaftar');
    [$otherCourse] = createB9StudentData($otherStudent, $lecturer, 'OrangLain');

    foreach ([route('mahasiswa.progress'), route('mahasiswa.quizzes.history')] as $url) {
        $this->actingAs($student)->get($url.'?course='.$course->id)->assertOk();
        $this->actingAs($student)->get($url.'?course='.$otherCourse->id)->assertForbidden();
        $this->actingAs($student)->get($url.'?course=99999999')->assertNotFound();
    }
});

it('keeps the student analysis query count fixed as attempts increase', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [, , $quiz, $question, $correct] = createB9StudentData($student, $lecturer, 'Kueri');
    $service = app(LearningAnalysisService::class);

    $countQueries = function (callable $callback): int {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $callback();
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    };

    $attempt = QuizAttempt::create(['quiz_id' => $quiz->id, 'student_id' => $student->id, 'score' => 60]);
    $attempt->answers()->create(['question_id' => $question->id, 'option_id' => $correct->id, 'is_correct' => true]);
    $methods = [
        fn () => $service->attemptTrend($student),
        fn () => $service->quizPerformance($student),
        fn () => $service->competencyExtremes($student),
        fn () => $service->recommendationReasons($student),
        fn () => $service->dashboardMetrics($student),
        fn () => $service->attemptCompetencySummary($attempt),
    ];
    $single = array_map($countQueries, $methods);

    $secondAttempt = QuizAttempt::create(['quiz_id' => $quiz->id, 'student_id' => $student->id, 'score' => 70]);
    $secondAttempt->answers()->create(['question_id' => $question->id, 'option_id' => $correct->id, 'is_correct' => true]);
    $many = array_map($countQueries, $methods);

    expect($many)->toBe($single);
});

it('seeds demo records idempotently and refuses production', function () {
    $seeder = app(DosenDemoSeeder::class);
    $seeder->run();
    $counts = [User::count(), Course::count(), QuizAttempt::count()];

    $seeder->run();

    expect([User::count(), Course::count(), QuizAttempt::count()])->toBe($counts);

    $this->app['env'] = 'production';
    expect(fn () => $seeder->run())->toThrow(RuntimeException::class, 'DosenDemoSeeder hanya boleh dijalankan di environment non-production.');
});
