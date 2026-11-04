<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role === 'dosen') {
            $courses = $user->courses()->latest()->get();

            return view('courses.index', compact('courses'));
        }

        $courses = Course::with('lecturer')->latest()->get();

        $enrolledCourseIds = Enrollment::where('student_id', $user->id)
            ->pluck('course_id')
            ->all();

        return view('mahasiswa.courses.index', compact('courses', 'enrolledCourseIds'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:courses,code',
            'description' => 'nullable|string',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role === 'dosen') {
            abort_unless($course->lecturer_id === $user->id, 403);

            $course->loadCount(['competencies', 'materials', 'quizzes']);

            return view('courses.show', compact('course'));
        }

        $enrolled = Enrollment::where('student_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        abort_unless($enrolled, 403);

        $course->load([
            'lecturer',
            'materials.competency',
            'quizzes',
        ]);

        return view('mahasiswa.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        /** @var User $user */
        $user = Auth::user();
        $course = $user->courses()->findOrFail($id);

        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:courses,code,'.$id,
            'description' => 'nullable|string',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $course = $user->courses()->findOrFail($id);

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        /** @var User $user */
        $user = Auth::user();

        $course = $user->courses()->findOrFail($id);

        if ($course->quizzes()->whereHas('attempts')->exists()) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'Mata kuliah tidak dapat dihapus karena sudah memiliki riwayat pengerjaan kuis mahasiswa.');
        }

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
