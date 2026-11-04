<?php

use App\Models\Competency;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Routing\Route as RoutingRoute;

function lecturerSecurityRoutes(): array
{
    return collect(app('router')->getRoutes()->getRoutes())
        ->filter(fn (RoutingRoute $route): bool => in_array('role:dosen', $route->gatherMiddleware(), true))
        ->map(fn (RoutingRoute $route): array => [
            'method' => collect($route->methods())->first(fn (string $method): bool => $method !== 'HEAD'),
            'name' => $route->getName(),
            'parameters' => $route->parameterNames(),
        ])
        ->filter(fn (array $route): bool => $route['name'] !== null)
        ->values()
        ->all();
}

function lecturerSecurityParameters(array $fixture, array $names, array $overrides = []): array
{
    $sources = [
        'course' => $fixture['course'],
        'competency' => $fixture['competency'],
        'material' => $fixture['material'],
        'quiz' => $fixture['quiz'],
        'question' => $fixture['question'],
        'option' => $fixture['option'],
        'student' => $fixture['student'],
    ];

    return collect($names)
        ->mapWithKeys(fn (string $name): array => [$name => $overrides[$name] ?? $sources[$name]])
        ->all();
}

function lecturerSecurityFixture(): array
{
    $lecturer = User::factory()->dosen()->create();
    $otherLecturer = User::factory()->dosen()->create();
    $student = User::factory()->mahasiswa()->create();
    $otherStudent = User::factory()->mahasiswa()->create();

    $course = Course::create([
        'lecturer_id' => $lecturer->id,
        'name' => 'Mata Kuliah Keamanan',
        'code' => 'SEC-01',
    ]);

    $otherCourse = Course::create([
        'lecturer_id' => $otherLecturer->id,
        'name' => 'Mata Kuliah Dosen Lain',
        'code' => 'SEC-02',
    ]);

    Enrollment::create(['student_id' => $student->id, 'course_id' => $course->id]);
    Enrollment::create(['student_id' => $otherStudent->id, 'course_id' => $otherCourse->id]);

    $competency = Competency::create([
        'course_id' => $course->id,
        'name' => 'Kompetensi Keamanan',
    ]);

    $otherCompetency = Competency::create([
        'course_id' => $otherCourse->id,
        'name' => 'Kompetensi Dosen Lain',
    ]);

    $material = Material::create([
        'course_id' => $course->id,
        'competency_id' => $competency->id,
        'title' => 'Materi Keamanan',
    ]);

    $otherMaterial = Material::create([
        'course_id' => $otherCourse->id,
        'competency_id' => $otherCompetency->id,
        'title' => 'Materi Dosen Lain',
    ]);

    $quiz = Quiz::create([
        'course_id' => $course->id,
        'title' => 'Kuis Keamanan',
    ]);

    $otherQuiz = Quiz::create([
        'course_id' => $otherCourse->id,
        'title' => 'Kuis Dosen Lain',
    ]);

    $question = Question::create([
        'quiz_id' => $quiz->id,
        'competency_id' => $competency->id,
        'question' => 'Pertanyaan keamanan?',
    ]);

    $otherQuestion = Question::create([
        'quiz_id' => $otherQuiz->id,
        'competency_id' => $otherCompetency->id,
        'question' => 'Pertanyaan dosen lain?',
    ]);

    $option = Option::create([
        'question_id' => $question->id,
        'option' => 'Jawaban keamanan',
        'is_correct' => true,
    ]);

    $otherOption = Option::create([
        'question_id' => $otherQuestion->id,
        'option' => 'Jawaban dosen lain',
        'is_correct' => true,
    ]);

    return compact(
        'lecturer',
        'otherLecturer',
        'student',
        'otherStudent',
        'course',
        'otherCourse',
        'competency',
        'otherCompetency',
        'material',
        'otherMaterial',
        'quiz',
        'otherQuiz',
        'question',
        'otherQuestion',
        'option',
        'otherOption',
    );
}

it('redirects guests from every lecturer route', function () {
    $fixture = lecturerSecurityFixture();

    foreach (lecturerSecurityRoutes() as $route) {
        $this->call(
            $route['method'],
            route($route['name'], lecturerSecurityParameters($fixture, $route['parameters']))
        )->assertRedirect(route('login'));
    }
});

it('forbids students from every lecturer route', function () {
    $fixture = lecturerSecurityFixture();

    $this->actingAs($fixture['student']);

    foreach (lecturerSecurityRoutes() as $route) {
        $this->call(
            $route['method'],
            route($route['name'], lecturerSecurityParameters($fixture, $route['parameters']))
        )->assertForbidden();
    }
});

it('forbids another lecturer from every course-bound lecturer route', function () {
    $fixture = lecturerSecurityFixture();

    $this->actingAs($fixture['otherLecturer']);

    foreach (lecturerSecurityRoutes() as $route) {
        if (! in_array('course', $route['parameters'], true)) {
            continue;
        }

        $this->call(
            $route['method'],
            route($route['name'], lecturerSecurityParameters($fixture, $route['parameters']))
        )->assertForbidden();
    }
});

it('returns not found for foreign nested resources under an owned course', function () {
    $fixture = lecturerSecurityFixture();

    $this->actingAs($fixture['lecturer']);

    foreach (lecturerSecurityRoutes() as $route) {
        if (! in_array('course', $route['parameters'], true)) {
            continue;
        }

        $nested = array_diff($route['parameters'], ['course']);

        if ($nested === []) {
            continue;
        }

        $overrides = [
            'competency' => $fixture['otherCompetency'],
            'material' => $fixture['otherMaterial'],
            'quiz' => $fixture['otherQuiz'],
            'question' => $fixture['otherQuestion'],
            'option' => $fixture['otherOption'],
            'student' => $fixture['otherStudent'],
        ];

        $this->call(
            $route['method'],
            route($route['name'], lecturerSecurityParameters($fixture, $route['parameters'], $overrides))
        )->assertNotFound();
    }
});

it('scopes lecturer query filters to owned courses and quizzes', function () {
    $fixture = lecturerSecurityFixture();

    $this->actingAs($fixture['lecturer']);

    foreach ([
        'dosen.dashboard',
        'dosen.grades.index',
        'dosen.grades.export',
        'dosen.analysis.index',
        'dosen.students.index',
        'dosen.content.index',
    ] as $routeName) {
        $this->get(route($routeName, ['course' => $fixture['otherCourse']->id]))
            ->assertNotFound();
    }

    $this->get(route('dosen.grades.index', ['quiz' => $fixture['otherQuiz']->id]))
        ->assertNotFound();
});

it('forbids other lecturers and non-enrolled students from shared course routes', function () {
    $fixture = lecturerSecurityFixture();
    $outsider = User::factory()->mahasiswa()->create();

    foreach (['courses.show', 'courses.quizzes.index'] as $routeName) {
        $this->actingAs($fixture['otherLecturer'])
            ->get(route($routeName, $fixture['course']))
            ->assertForbidden();

        $this->actingAs($outsider)
            ->get(route($routeName, $fixture['course']))
            ->assertForbidden();

        $this->actingAs($fixture['student'])
            ->get(route($routeName, $fixture['course']))
            ->assertOk();
    }
});
