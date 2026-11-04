<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\LearningAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private LearningAnalysisService $analysis) {}

    public function index(Request $request): View
    {
        $courses = Course::query()
            ->where('lecturer_id', Auth::id())
            ->orderBy('name')
            ->get();

        $selectedCourse = null;

        if ($request->filled('course')) {
            $selectedCourse = $courses->firstWhere('id', $request->integer('course'));

            abort_if($selectedCourse === null, 404);
        }

        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        if (! in_array($status, ['risiko_tinggi', 'waspada', 'baik'], true)) {
            $status = null;
        }

        $visibleCourses = $selectedCourse !== null
            ? collect([$selectedCourse])
            : $courses;

        return view('dosen.students.all', [
            'students' => $this->analysis->lecturerStudents($visibleCourses, $search, $status),
            'courses' => $courses,
            'selectedCourse' => $selectedCourse,
            'search' => $search,
            'status' => $status,
        ]);
    }
}
