<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Str;

function makeStudentDashboardCourse(User $lecturer, string $label): array
{
    $course = Course::create([
        'lecturer_id' => $lecturer->id,
        'name' => "Mata Kuliah Dashboard {$label}",
        'code' => 'DSH-'.Str::upper(Str::random(8)),
        'description' => "Mata kuliah uji dashboard {$label}.",
    ]);

    $competency = $course->competencies()->create([
        'name' => "Kompetensi Dashboard {$label}",
        'description' => "Kompetensi uji dashboard {$label}.",
    ]);

    $material = $course->materials()->create([
        'competency_id' => $competency->id,
        'title' => "Materi Dashboard {$label}",
        'description' => "Deskripsi materi dashboard {$label}.",
        'content' => "Konten materi dashboard {$label}.",
    ]);

    $quiz = $course->quizzes()->create([
        'title' => "Kuis Dashboard {$label}",
        'description' => "Kuis uji dashboard {$label}.",
    ]);

    $question = $quiz->questions()->create([
        'competency_id' => $competency->id,
        'question' => "Soal dashboard {$label}?",
    ]);

    $correctOption = $question->options()->create([
        'option' => 'Jawaban benar',
        'is_correct' => true,
    ]);

    $wrongOption = $question->options()->create([
        'option' => 'Jawaban salah',
        'is_correct' => false,
    ]);

    return [$course, $competency, $material, $quiz, $question, $correctOption, $wrongOption];
}

function addStudentDashboardCompetency(Course $course, Quiz $quiz, string $label, int $questionCount = 5): array
{
    $competency = $course->competencies()->create([
        'name' => "Kompetensi Dashboard {$label}",
        'description' => "Kompetensi uji dashboard {$label}.",
    ]);

    $material = $course->materials()->create([
        'competency_id' => $competency->id,
        'title' => "Materi Dashboard {$label}",
        'description' => "Deskripsi materi dashboard {$label}.",
        'content' => "Konten materi dashboard {$label}.",
    ]);

    $questions = [];

    for ($index = 1; $index <= $questionCount; $index++) {
        $question = $quiz->questions()->create([
            'competency_id' => $competency->id,
            'question' => "Soal dashboard {$label} nomor {$index}?",
        ]);

        $questions[] = [
            'question' => $question,
            'correct' => $question->options()->create([
                'option' => 'Jawaban benar',
                'is_correct' => true,
            ]),
            'wrong' => $question->options()->create([
                'option' => 'Jawaban salah',
                'is_correct' => false,
            ]),
        ];
    }

    return [$competency, $material, $questions];
}

function enrollStudentDashboardCourse(User $student, Course $course): void
{
    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);
}

function recordStudentDashboardAttempt(User $student, Quiz $quiz, int $questionId, int $optionId, int $score): QuizAttempt
{
    return recordStudentDashboardAttemptWithAnswers($student, $quiz, [
        [$questionId, $optionId, true],
    ], $score);
}

function recordStudentDashboardAttemptWithAnswers(User $student, Quiz $quiz, array $answers, int $score): QuizAttempt
{
    $attempt = QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => $score,
    ]);

    foreach ($answers as [$questionId, $optionId, $isCorrect]) {
        $attempt->answers()->create([
            'question_id' => $questionId,
            'option_id' => $optionId,
            'is_correct' => $isCorrect,
        ]);
    }

    return $attempt;
}

it('shows the current student summary, course achievements, and recent attempts', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    $otherStudent = User::factory()->mahasiswa()->create();

    [$course, $competency, $material, $quiz, $question, $correctOption] = makeStudentDashboardCourse($lecturer, 'Utama');
    [$otherCourse, , , $otherQuiz, $otherQuestion, $otherOption] = makeStudentDashboardCourse($lecturer, 'Lain');

    enrollStudentDashboardCourse($student, $course);
    recordStudentDashboardAttempt($student, $quiz, $question->id, $correctOption->id, 100);
    recordStudentDashboardAttempt($otherStudent, $otherQuiz, $otherQuestion->id, $otherOption->id, 42);

    $this->actingAs($student)
        ->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Halo, '.$student->name)
        ->assertSee('Mata Kuliah Diikuti')
        ->assertSee('Kuis Selesai')
        ->assertSee('Rata-rata Nilai')
        ->assertSee('Kompetensi Dikuasai')
        ->assertSee('Rekomendasi Belajar')
        ->assertSee('Capaian Mata Kuliah')
        ->assertSee('Riwayat Kuis Terbaru')
        ->assertSee('Materi Berikutnya')
        ->assertSee($course->name)
        ->assertSee($lecturer->name)
        ->assertSee($quiz->title)
        ->assertSee('Dikuasai')
        ->assertSee(route('mahasiswa.courses.show', $course), false)
        ->assertSee(route('mahasiswa.analysis'), false)
        ->assertSee(route('mahasiswa.quizzes.history'), false)
        ->assertSee(route('mahasiswa.progress'), false)
        ->assertViewHas('enrolledCount', 1)
        ->assertViewHas('completedQuizCount', 1)
        ->assertViewHas('averageScore', 100)
        ->assertViewHas('masteredCount', 1)
        ->assertViewHas('assessedCompetencyCount', 1)
        ->assertViewHas('recommendations', fn ($recommendations) => $recommendations->isEmpty())
        ->assertViewHas('courseCards', function ($cards) use ($course) {
            $card = $cards->first(fn (array $card) => $card['course']->is($course));

            return $card !== null
                && $card['achievement'] === 100
                && $card['achievement_status'] === 'Dikuasai';
        })
        ->assertViewHas('recentAttempts', fn ($attempts) => $attempts->count() === 1 && $attempts->first()->quiz->is($quiz))
        ->assertDontSee($otherCourse->name)
        ->assertDontSee($otherQuiz->title)
        ->assertDontSee('data-chart="scoreChart"', false)
        ->assertDontSee('data-chart="competencyChart"', false);
});

it('prioritizes the weakest competency and links its recommended material', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, $strongCompetency, , $quiz, $question, $correctOption] = makeStudentDashboardCourse($lecturer, 'Kuat');
    [$weakCompetency, $weakMaterial, $weakQuestions] = addStudentDashboardCompetency($course, $quiz, 'Lemah');

    enrollStudentDashboardCourse($student, $course);

    $answers = [
        [$question->id, $correctOption->id, true],
    ];

    foreach (array_slice($weakQuestions, 0, 3) as $item) {
        $answers[] = [$item['question']->id, $item['correct']->id, true];
    }

    foreach (array_slice($weakQuestions, 3) as $item) {
        $answers[] = [$item['question']->id, $item['wrong']->id, false];
    }

    recordStudentDashboardAttemptWithAnswers($student, $quiz, $answers, 67);

    $this->actingAs($student)
        ->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee($weakCompetency->name)
        ->assertSee($weakMaterial->title)
        ->assertSee('Perlu Latihan')
        ->assertSee('60%')
        ->assertSee('Jawaban benar 3 dari 5 soal.')
        ->assertSee(route('mahasiswa.materials.show', $weakMaterial), false)
        ->assertViewHas('masteredCount', 1)
        ->assertViewHas('assessedCompetencyCount', 2)
        ->assertViewHas('recommendations', function ($recommendations) use ($weakCompetency) {
            return $recommendations->count() === 1
                && $recommendations->first()['competency']->is($weakCompetency);
        })
        ->assertViewHas('courseCards', function ($cards) use ($course) {
            $card = $cards->first(fn (array $card) => $card['course']->is($course));

            return $card !== null
                && $card['achievement'] === 80
                && $card['achievement_status'] === 'Dikuasai';
        })
        ->assertViewHas('nextMaterial', fn ($nextMaterial) => $nextMaterial !== null
            && $nextMaterial['material']->is($weakMaterial)
            && $nextMaterial['competency']->is($weakCompetency));
});

it('counts distinct scored quizzes and averages all scored attempts', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, , , $quiz, $question, $correctOption] = makeStudentDashboardCourse($lecturer, 'Retake');

    enrollStudentDashboardCourse($student, $course);
    recordStudentDashboardAttempt($student, $quiz, $question->id, $correctOption->id, 100);
    recordStudentDashboardAttempt($student, $quiz, $question->id, $correctOption->id, 60);

    $this->actingAs($student)
        ->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertViewHas('completedQuizCount', 1)
        ->assertViewHas('averageScore', 80)
        ->assertViewHas('recentAttempts', fn ($attempts) => $attempts->count() === 2);
});

it('does not present unscored attempts as zero values', function () {
    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, , , $quiz] = makeStudentDashboardCourse($lecturer, 'Belum Dinilai');

    enrollStudentDashboardCourse($student, $course);

    QuizAttempt::create([
        'quiz_id' => $quiz->id,
        'student_id' => $student->id,
        'score' => null,
    ]);

    $this->actingAs($student)
        ->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee('Belum ada data jawaban kuis untuk mata kuliah ini.')
        ->assertSee('Belum ada rekomendasi belajar')
        ->assertSee('Belum ada riwayat kuis')
        ->assertSee('Belum ada nilai kuis.')
        ->assertViewHas('completedQuizCount', 0)
        ->assertViewHas('averageScore', null)
        ->assertViewHas('masteredCount', 0)
        ->assertViewHas('assessedCompetencyCount', 0)
        ->assertViewHas('recommendations', fn ($recommendations) => $recommendations->isEmpty())
        ->assertViewHas('recentAttempts', fn ($attempts) => $attempts->isEmpty())
        ->assertViewHas('nextMaterial', null)
        ->assertDontSee($quiz->title)
        ->assertDontSee('data-chart=', false)
        ->assertDontSee('—')
        ->assertDontSee('&mdash;', false)
        ->assertDontSee('0%');
});

it('uses the configured mastery threshold for the same dashboard and analysis recommendation reason', function () {
    config(['lms.mastery.mastered' => 70]);

    $lecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    [$course, , , $quiz] = makeStudentDashboardCourse($lecturer, 'Alasan');
    [$competency, , $questions] = addStudentDashboardCompetency($course, $quiz, 'Prioritas');
    enrollStudentDashboardCourse($student, $course);

    $answers = collect($questions)->map(fn (array $question, int $index) => [
        $question['question']->id,
        $index < 3 ? $question['correct']->id : $question['wrong']->id,
        $index < 3,
    ])->all();
    recordStudentDashboardAttemptWithAnswers($student, $quiz, $answers, 60);

    $reason = sprintf('Penguasaan %s 60%%, di bawah ambang 70%%', $competency->name);

    $dashboardResponse = $this->actingAs($student)->get(route('mahasiswa.dashboard'))->assertOk();
    $analysisResponse = $this->actingAs($student)->get(route('mahasiswa.analysis'))->assertOk();

    $dashboardResponse->assertSee($reason);
    $analysisResponse->assertSee($reason);
});

it('shows clear empty states when the student has no courses and attempts', function () {
    $student = User::factory()->mahasiswa()->create();

    $this->actingAs($student)
        ->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Kamu belum mengikuti mata kuliah')
        ->assertSee('Belum ada rekomendasi belajar')
        ->assertSee('Belum ada materi berikutnya')
        ->assertSee('Belum ada riwayat kuis')
        ->assertSee(route('mahasiswa.courses.index'), false)
        ->assertViewHas('enrolledCount', 0)
        ->assertViewHas('completedQuizCount', 0)
        ->assertViewHas('averageScore', null)
        ->assertViewHas('masteredCount', 0)
        ->assertViewHas('assessedCompetencyCount', 0)
        ->assertViewHas('recommendations', fn ($recommendations) => $recommendations->isEmpty())
        ->assertViewHas('recentAttempts', fn ($attempts) => $attempts->isEmpty())
        ->assertViewHas('nextMaterial', null)
        ->assertDontSee('data-chart=', false)
        ->assertDontSee('data-chart="scoreChart"', false)
        ->assertDontSee('data-chart="competencyChart"', false);
});
