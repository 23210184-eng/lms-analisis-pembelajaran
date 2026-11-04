<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\LearningAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private LearningAnalysisService $analysis) {}

    public function index(Request $request): View
    {
        $courses = Course::query()
            ->where('lecturer_id', Auth::id())
            ->withCount(['enrollments', 'materials', 'quizzes'])
            ->orderBy('name')
            ->get();

        $selectedCourse = null;

        if ($request->filled('course')) {
            $selectedCourse = $courses->firstWhere('id', (int) $request->query('course'));

            abort_if($selectedCourse === null, 404);
        }

        $visibleCourses = $selectedCourse ? collect([$selectedCourse]) : $courses;

        return view('dosen.dashboard', [
            'courses' => $courses,
            'selectedCourse' => $selectedCourse,
            'dashboard' => $this->analysis->lecturerDashboard($visibleCourses),
            'navCourse' => $selectedCourse ?? $courses->first(),
        ]);
    }
}
