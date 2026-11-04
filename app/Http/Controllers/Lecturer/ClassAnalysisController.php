<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\LearningAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClassAnalysisController extends Controller
{
    public function __construct(private LearningAnalysisService $analysis) {}

    public function index(Request $request): View
    {
        $courses = Course::query()
            ->where('lecturer_id', Auth::id())
            ->withCount('enrollments')
            ->orderBy('name')
            ->get();

        $selectedCourse = null;

        if ($request->filled('course')) {
            $selectedCourse = $courses->firstWhere('id', (int) $request->query('course'));

            abort_if($selectedCourse === null, 404);
        }

        $visibleCourses = $selectedCourse ? collect([$selectedCourse]) : $courses;

        $analysis = $visibleCourses->map(function (Course $course) {
            $competencies = $this->analysis->classCompetencyBreakdown($course);
            $average = $competencies->avg('percentage');

            return [
                'course' => $course,
                'student_count' => $course->enrollments_count,
                'graded_student_count' => $this->analysis->gradedStudentCount($course),
                'competencies' => $competencies,
                'competency_summary' => $this->analysis->classStudentCompetencySummary($course),
                'average' => $average !== null ? (int) round($average) : null,
                'weakest' => $competencies->first(),
            ];
        });

        return view('dosen.analysis.index', compact('analysis', 'selectedCourse'));
    }
}
