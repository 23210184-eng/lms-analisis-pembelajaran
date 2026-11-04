<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\LearningAnalysisService;
use Illuminate\Support\Str;

function makeLearningRecommendationCourse(User $dosen, string $label): array
{
    $course = Course::create([
        'lecturer_id' => $dosen->id,
        'name' => "Mata Kuliah {$label}",
        'code' => 'REC-'.Str::upper(Str::random(8)),
        'description' => "Mata kuliah uji rekomendasi {$label}.",
    ]);

    $competency = $course->competencies()->create([
        'name' => "Kompetensi {$label}",
        'description' => "Kompetensi uji rekomendasi {$label}.",
    ]);

    $material = $course->materials()->create([
        'competency_id' => $competency->id,
        'title' => "Materi {$label}",
        'description' => "Deskripsi materi {$label}.",
        'content' => "Konten materi {$label}.",
    ]);

    $quiz = $course->quizzes()->create([
        'title' => "Kuis {$label}",
        'description' => "Kuis uji rekomendasi {$label}.",
    ]);

    $question = $quiz->questions()->create([
        'competency_id' => $competency->id,
        'question' => "Soal uji rekomendasi {$label}?",
    ]);

    $option = $question->options()->create([
        'option' => 'Jawaban benar',
        'is_correct' => true,
    ]);

    return [$course, $competency, $material, $quiz, $question, $option];
}

function recordLearningRecommendationAnswers(
    User $student,
    Quiz $quiz,
    Question $question,
    Option $option,
    int $total,
    int $correct
): void {
    for ($index = 1; $index <= $total; $index++) {
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'score' => (int) round(($correct / $total) * 100),
        ]);

        $attempt->answers()->create([
            'question_id' => $question->id,
            'option_id' => $option->id,
            'is_correct' => $index <= $correct,
        ]);
    }
}

function enrollLearningRecommendationStudent(User $student, Course $course): void
{
    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);
}

it('recommends the matching material for a competency below 80 percent', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, $competency, $material, $quiz, $question, $option] = makeLearningRecommendationCourse($dosen, 'A');

    recordLearningRecommendationAnswers($student, $quiz, $question, $option, 4, 3);

    $item = app(LearningAnalysisService::class)
        ->competencyBreakdown($student)
        ->first(fn (array $item) => $item['competency']->is($competency));

    expect($item)->not->toBeNull()
        ->and($item['percentage'])->toBe(75)
        ->and($item['recommended_materials']->pluck('id')->all())->toBe([$material->id]);
});

it('does not recommend materials at or above 80 percent', function (int $percentage) {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, $competency, , $quiz, $question, $option] = makeLearningRecommendationCourse($dosen, 'B');

    recordLearningRecommendationAnswers($student, $quiz, $question, $option, 5, (int) ($percentage / 20));

    $item = app(LearningAnalysisService::class)
        ->competencyBreakdown($student)
        ->first(fn (array $item) => $item['competency']->is($competency));

    expect($item)->not->toBeNull()
        ->and($item['percentage'])->toBe($percentage)
        ->and($item['recommended_materials'])->toBeEmpty();
})->with([80, 100]);

it('renders clickable links to recommended materials on the analysis page', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, , $material, $quiz, $question, $option] = makeLearningRecommendationCourse($dosen, 'C');

    enrollLearningRecommendationStudent($student, $course);
    recordLearningRecommendationAnswers($student, $quiz, $question, $option, 4, 3);

    $this->actingAs($student)
        ->get(route('mahasiswa.analysis'))
        ->assertOk()
        ->assertSee('Rekomendasi Materi', false)
        ->assertSee($material->title)
        ->assertSee(route('mahasiswa.materials.show', $material), false);
});

it('shows a clear message when a below-mastery competency has no material', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, , $material, $quiz, $question, $option] = makeLearningRecommendationCourse($dosen, 'D');

    enrollLearningRecommendationStudent($student, $course);
    recordLearningRecommendationAnswers($student, $quiz, $question, $option, 4, 3);
    $material->delete();

    $this->actingAs($student)
        ->get(route('mahasiswa.analysis'))
        ->assertOk()
        ->assertSee('Belum ada materi rekomendasi untuk kompetensi ini.');
});

it('allows an enrolled student to open a recommended material', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, , $material] = makeLearningRecommendationCourse($dosen, 'E');

    enrollLearningRecommendationStudent($student, $course);

    $this->actingAs($student)
        ->get(route('mahasiswa.materials.show', $material))
        ->assertOk()
        ->assertSee($material->title);
});

it('forbids a student who is not enrolled from opening the material', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [, , $material] = makeLearningRecommendationCourse($dosen, 'F');

    $this->actingAs($student)
        ->get(route('mahasiswa.materials.show', $material))
        ->assertForbidden();
});

it('matches seeded material access to the student enrollments', function () {
    $this->seed();

    $student = User::where('email', 'andi@lms.test')->firstOrFail();
    $enrolledCourseIds = $student->enrollments()->pluck('course_id');

    $enrolledMaterial = Material::whereIn('course_id', $enrolledCourseIds)->firstOrFail();
    $otherMaterial = Material::whereNotIn('course_id', $enrolledCourseIds)->firstOrFail();

    $this->actingAs($student)
        ->get(route('mahasiswa.materials.show', $enrolledMaterial))
        ->assertOk()
        ->assertSee($enrolledMaterial->title);

    $this->actingAs($student)
        ->get(route('mahasiswa.materials.show', $otherMaterial))
        ->assertForbidden();
});

it('does not recommend materials from another course', function () {
    $dosen = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();

    [$course, $competency, $material, $quiz, $question, $option] = makeLearningRecommendationCourse($dosen, 'G');
    [, , $otherMaterial] = makeLearningRecommendationCourse($dosen, 'H');

    recordLearningRecommendationAnswers($student, $quiz, $question, $option, 4, 3);

    $item = app(LearningAnalysisService::class)
        ->competencyBreakdown($student)
        ->first(fn (array $item) => $item['competency']->is($competency));

    expect($item)->not->toBeNull()
        ->and($item['recommended_materials']->pluck('id')->all())->toBe([$material->id])
        ->and($item['recommended_materials']->pluck('id')->all())->not->toContain($otherMaterial->id);
});
