<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Request $request): View
    {
        $lecturerId = Auth::id();

        $courses = Course::query()
            ->where('lecturer_id', $lecturerId)
            ->orderBy('name')
            ->get();

        $selectedCourse = null;

        if ($request->filled('course')) {
            $selectedCourse = $courses->firstWhere('id', (int) $request->query('course'));

            abort_if($selectedCourse === null, 404);
        }

        $visibleCourses = $selectedCourse ? collect([$selectedCourse]) : $courses;

        $recaps = $visibleCourses->map(function (Course $course) {
            $attempts = QuizAttempt::query()
                ->whereHas('quiz', fn ($query) => $query->where('course_id', $course->id))
                ->with(['student', 'quiz'])
                ->latest()
                ->get();

            return [
                'course' => $course,
                'attempts' => $attempts,
            ];
        });

        return view('dosen.grades.index', compact('recaps', 'selectedCourse'));
    }
}
