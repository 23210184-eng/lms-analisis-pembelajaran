<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        $courses = Course::with('lecturer')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $enrolledCourseIds = Enrollment::query()
            ->where('student_id', Auth::id())
            ->whereIn('course_id', $courses->pluck('id'))
            ->pluck('course_id')
            ->all();

        return view('mahasiswa.courses.index', compact(
            'courses',
            'enrolledCourseIds'
        ));

    }

    public function store(Course $course): RedirectResponse
    {
        Enrollment::firstOrCreate([
            'student_id' => Auth::id(),
            'course_id' => $course->id,
        ]);

        return redirect()
            ->route('mahasiswa.courses.index')
            ->with('success', 'Berhasil mendaftar ke mata kuliah.');
    }

    public function show(Course $course): View
    {
        $this->authorize('view', $course);

        $course->load([
            'lecturer',
            'materials.competency',
            'quizzes',
        ]);

        return view(
            'mahasiswa.courses.show',
            compact('course')
        );
    }
}
