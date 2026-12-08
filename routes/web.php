<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Student\ActivityAnalyticsController;
use App\Http\Controllers\Student\QuizHistoryController;
use App\Http\Controllers\RecommendationHistoryController;
use App\Http\Controllers\LearningPreferenceController;
use App\Http\Controllers\LecturerDashboardController;
use App\Http\Controllers\LecturerAssignmentController;
use App\Http\Controllers\LecturerCourseController;
use App\Http\Controllers\LecturerMaterialController;
use App\Http\Controllers\LecturerQuestionController;
use App\Http\Controllers\LecturerStudentController;
use App\Http\Controllers\LecturerTopicController;
use App\Http\Controllers\LecturerAnalysisController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\LecturerReportController;
use App\Http\Controllers\Admin\AdminPanelController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


Route::get('/analisis/ringkasan', [AnalysisController::class, 'summary'])
    ->middleware('auth')
    ->name('analisis.ringkasan');

Route::get('/analisis/topik', [AnalysisController::class, 'topics'])
    ->middleware('auth')
    ->name('analisis.topik');

Route::get('/rekomendasi', [RecommendationController::class, 'index'])
    ->middleware('auth')
    ->name('recommendations.index');

Route::post('/aktivitas/heartbeat', [ActivityController::class, 'heartbeat'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('activity.heartbeat');

Route::get('/analisis/aktivitas', [AnalysisController::class, 'activity'])
    ->middleware('auth')
    ->name('analisis.aktivitas');

Route::get('/aktivitas-belajar', [ActivityAnalyticsController::class, 'index'])
    ->middleware('auth')
    ->name('student.activity');

Route::get('/riwayat-kuis', [QuizHistoryController::class, 'index'])
    ->middleware('auth')
    ->name('student.quiz-history');

Route::get('/analisis/perkembangan-nilai', [QuizHistoryController::class, 'development'])
    ->middleware('auth')
    ->name('analisis.perkembangan-nilai');

Route::middleware('auth')->group(function () {
    Route::patch('/profile/preferences', [LearningPreferenceController::class, 'update'])
        ->name('profile.preferences.update');
        });

Route::post('/rekomendasi/riwayat/{history}/selesai', [RecommendationHistoryController::class, 'complete'])
    ->name('recommendations.history.complete');

Route::post('/rekomendasi/riwayat/{history}/kerjakan-lagi', [RecommendationHistoryController::class, 'reopen'])
    ->name('recommendations.history.reopen');
    
Route::post('/pengingat/{reminder}/baca', [ReminderController::class, 'read'])
    ->middleware('auth')
    ->name('reminders.read');








Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('lecturer.')
    ->group(function () {
        Route::get('/', [LecturerDashboardController::class, 'index'])->name('dashboard');

        // Daftar mata kuliah yang diampu
        Route::get('/mata-kuliah', [LecturerCourseController::class, 'index'])->name('courses.index');

        // Topik dan materi
        Route::get('/mata-kuliah/{course}/topik', [LecturerTopicController::class, 'index'])->name('topics.index');
        Route::get('/mata-kuliah/{course}/topik/buat', [LecturerTopicController::class, 'create'])->name('topics.create');
        Route::post('/mata-kuliah/{course}/topik', [LecturerTopicController::class, 'store'])->name('topics.store');
        Route::get('/mata-kuliah/{course}/topik/{topic}', [LecturerTopicController::class, 'show'])->name('topics.show');
        Route::get('/topik/{topic}/edit', [LecturerTopicController::class, 'edit'])->name('topics.edit');
        Route::put('/topik/{topic}', [LecturerTopicController::class, 'update'])->name('topics.update');
        Route::delete('/topik/{topic}', [LecturerTopicController::class, 'destroy'])->name('topics.destroy');

        Route::get('/topik/{topic}/materi/buat', [LecturerMaterialController::class, 'create'])->name('materials.create');
        Route::post('/topik/{topic}/materi', [LecturerMaterialController::class, 'store'])->name('materials.store');
        Route::get('/materi/{material}', [LecturerMaterialController::class, 'show'])->name('materials.show');
        Route::get('/materi/{material}/edit', [LecturerMaterialController::class, 'edit'])->name('materials.edit');
        Route::put('/materi/{material}', [LecturerMaterialController::class, 'update'])->name('materials.update');
        Route::delete('/materi/{material}', [LecturerMaterialController::class, 'destroy'])->name('materials.destroy');

        // Tugas
        Route::get('/mata-kuliah/{course}/tugas', [LecturerAssignmentController::class, 'index'])->name('assignments.index');
        Route::get('/mata-kuliah/{course}/tugas/buat', [LecturerAssignmentController::class, 'create'])->name('assignments.create');
        Route::post('/mata-kuliah/{course}/tugas', [LecturerAssignmentController::class, 'store'])->name('assignments.store');
        Route::get('/tugas/{assignment}/edit', [LecturerAssignmentController::class, 'edit'])->name('assignments.edit');
        Route::put('/tugas/{assignment}', [LecturerAssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('/tugas/{assignment}', [LecturerAssignmentController::class, 'destroy'])->name('assignments.destroy');

        // Bank soal
        Route::get('/mata-kuliah/{course}/soal', [LecturerQuestionController::class, 'index'])->name('questions.index');
        Route::get('/mata-kuliah/{course}/soal/buat', [LecturerQuestionController::class, 'create'])->name('questions.create');
        Route::post('/mata-kuliah/{course}/soal', [LecturerQuestionController::class, 'store'])->name('questions.store');
        Route::get('/soal/{question}/edit', [LecturerQuestionController::class, 'edit'])->name('questions.edit');
        Route::put('/soal/{question}', [LecturerQuestionController::class, 'update'])->name('questions.update');
        Route::delete('/soal/{question}', [LecturerQuestionController::class, 'destroy'])->name('questions.destroy');

        // Mahasiswa terdaftar
        Route::get('/mata-kuliah/{course}/mahasiswa', [LecturerStudentController::class, 'index'])->name('students.index');
        Route::get('/mata-kuliah/{course}/mahasiswa/buat', [LecturerStudentController::class, 'create'])->name('students.create');
        Route::post('/mata-kuliah/{course}/mahasiswa', [LecturerStudentController::class, 'store'])->name('students.store');
        Route::delete('/mata-kuliah/{course}/mahasiswa/{user}', [LecturerStudentController::class, 'destroy'])->name('students.destroy');

                // Analisis Kelas
        Route::get('/analisis', [LecturerAnalysisController::class, 'index'])->name('analysis.index');
        Route::get('/analisis/{course}', [LecturerAnalysisController::class, 'summary'])->name('analysis.summary');
        Route::get('/analisis/{course}/topik', [LecturerAnalysisController::class, 'topics'])->name('analysis.topics');
        Route::get('/analisis/{course}/keaktifan', [LecturerAnalysisController::class, 'activity'])->name('analysis.activity');
        Route::get('/analisis/{course}/berisiko', [LecturerAnalysisController::class, 'risk'])->name('analysis.risk');
        Route::post('/analisis/{course}/berisiko/{user}/pengingat', [LecturerAnalysisController::class, 'remind'])->name('analysis.remind');
        Route::get('/analisis/{course}/soal', [LecturerAnalysisController::class, 'items'])->name('analysis.items');
        Route::get('/analisis/{course}/kelompok', [LecturerAnalysisController::class, 'clusters'])->name('analysis.clusters');


        Route::get('/analisis/{course}/saran', [LecturerAnalysisController::class, 'suggestions'])->name('analysis.suggestions');

                // Laporan Pembelajaran
        Route::get('/laporan', [LecturerReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/{course}', [LecturerReportController::class, 'show'])->name('reports.show');
        Route::get('/laporan/{course}/excel', [LecturerReportController::class, 'exportExcel'])->name('reports.export');
        Route::get('/laporan/{course}/cetak', [LecturerReportController::class, 'print'])->name('reports.print');
    });







    Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->controller(AdminPanelController::class)
    ->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');

        Route::get('/pengguna', 'users')->name('users.index');
        Route::post('/pengguna', 'storeUser')->name('users.store');
        Route::put('/pengguna/{user}', 'updateUser')->name('users.update');
        Route::delete('/pengguna/{user}', 'destroyUser')->name('users.destroy');

        Route::get('/mata-kuliah', 'courses')->name('courses.index');
        Route::post('/mata-kuliah', 'storeCourse')->name('courses.store');
        Route::put('/mata-kuliah/{course}', 'updateCourse')->name('courses.update');
        Route::delete('/mata-kuliah/{course}', 'destroyCourse')->name('courses.destroy');

        Route::get('/pengaturan', 'settings')->name('settings');
        Route::put('/pengaturan', 'updateSettings')->name('settings.update');

        Route::get('/log-sistem', 'logs')->name('logs.index');
    });


    




Route::middleware('auth')->group(function () {
    Route::get('/mata-kuliah', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/mata-kuliah/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('/materi/{material}', [MaterialController::class, 'show'])->name('materials.show');
    Route::post('/materi/{material}/selesai', [MaterialController::class, 'toggle'])->name('materials.toggle');
});

    
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware('auth')->group(function () {
    Route::get('/kuis/{topic}', [QuizController::class, 'show'])->name('quiz.show');
    Route::post('/kuis/{topic}', [QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/kuis/hasil/{attempt}', [QuizController::class, 'result'])->name('quiz.result');
});


require __DIR__.'/auth.php';
