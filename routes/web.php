<?php

use App\Enums\UserRole;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\Lecturer\ClassAnalysisController;
use App\Http\Controllers\Lecturer\ContentController;
use App\Http\Controllers\Lecturer\CourseStudentController;
use App\Http\Controllers\Lecturer\DashboardController as LecturerDashboardController;
use App\Http\Controllers\Lecturer\GradeController;
use App\Http\Controllers\Lecturer\StudentController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Keep flash messages alive for the role dashboard this redirect leads to.
    session()->reflash();

    if (Auth::user()?->isDosen()) {
        return redirect()->route('dosen.dashboard');
    }

    return redirect()->route('mahasiswa.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Student dashboard
Route::get('/mahasiswa/dashboard', [StudentDashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:'.UserRole::Mahasiswa->value])
    ->name('mahasiswa.dashboard');

// Lecturer dashboard
Route::get('/dosen/dashboard', [LecturerDashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:'.UserRole::Dosen->value])
    ->name('dosen.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Read-only course access. Authorization is enforced in the controllers based on
// the authenticated role: lecturers see their own courses, while students get the
// course catalog and may only open courses/quizzes they are enrolled in.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [CourseController::class, 'show'])
        ->whereNumber('course')
        ->name('courses.show');
    Route::get('courses/{course}/quizzes', [QuizController::class, 'index'])
        ->whereNumber('course')
        ->name('courses.quizzes.index');
});

// Management routes remain restricted to the lecturer who owns the course.
Route::middleware(['auth', 'verified', 'role:'.UserRole::Dosen->value, 'course.owner'])->group(function () {
    Route::resource('courses', CourseController::class)->except(['index', 'show']);

    Route::get('courses/{course}/students', [CourseStudentController::class, 'index'])
        ->whereNumber('course')
        ->name('courses.students.index');

    Route::get('courses/{course}/students/{student}', [CourseStudentController::class, 'show'])
        ->whereNumber(['course', 'student'])
        ->name('courses.students.show');

    Route::resource('courses.competencies', CompetencyController::class)->except(['show'])->scoped();

    Route::resource('courses.materials', MaterialController::class)->except(['show'])->scoped();
    Route::resource('courses.quizzes', QuizController::class)->except(['show', 'index'])->scoped();
    Route::resource('courses.quizzes.questions', QuestionController::class)->except(['show'])->scoped();
    Route::resource('courses.quizzes.questions.options', OptionController::class)->except(['show'])->scoped();
    Route::get('/dosen/grades', [GradeController::class, 'index'])->name('dosen.grades.index');
    Route::get('/dosen/grades/export', [GradeController::class, 'export'])->name('dosen.grades.export');
    Route::get('/dosen/class-analysis', [ClassAnalysisController::class, 'index'])->name('dosen.analysis.index');
    Route::get('/dosen/students', [StudentController::class, 'index'])->name('dosen.students.index');
    Route::get('/dosen/content', [ContentController::class, 'index'])->name('dosen.content.index');
});

Route::middleware(['auth', 'verified', 'role:'.UserRole::Mahasiswa->value])->group(function () {
    Route::get('mahasiswa/courses', [EnrollmentController::class, 'index'])
        ->name('mahasiswa.courses.index');

    Route::post('mahasiswa/courses/{course}/enroll', [EnrollmentController::class, 'store'])
        ->name('mahasiswa.courses.enroll');

    Route::get('/mahasiswa/courses/{course}', [EnrollmentController::class, 'show'])
        ->name('mahasiswa.courses.show');

    Route::get('/mahasiswa/quizzes/{quiz}', [QuizController::class, 'take'])
        ->name('mahasiswa.quizzes.take');

    Route::post('/mahasiswa/quizzes/{quiz}/submit', [QuizController::class, 'submit'])
        ->name('mahasiswa.quizzes.submit');

    Route::get('/mahasiswa/quiz-attempts/{attempt}', [QuizController::class, 'result'])
        ->name('mahasiswa.quizzes.result');

    Route::get('/mahasiswa/quiz-history', [QuizController::class, 'history'])
        ->name('mahasiswa.quizzes.history');

    Route::get('/mahasiswa/analysis', [AnalysisController::class, 'index'])
        ->name('mahasiswa.analysis');

    Route::get('/mahasiswa/progress', [AnalysisController::class, 'progress'])
        ->name('mahasiswa.progress');

    Route::get('/mahasiswa/materials/{material}', [MaterialController::class, 'showStudent'])
        ->name('mahasiswa.materials.show');

});

require __DIR__.'/auth.php';
