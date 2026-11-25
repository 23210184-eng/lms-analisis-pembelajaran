<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\LearningAnalysisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(protected LearningAnalysisService $analysis) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isDosen()) {
            $courses = $user->courses()->latest()->get();
            $summaries = $this->analysis->lecturerCourseSummaries($courses);

            return view('courses.index', compact('summaries'));
        }

        $courses = Course::with('lecturer')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $enrolledCourseIds = Enrollment::query()
            ->where('student_id', $user->id)
            ->whereIn('course_id', $courses->pluck('id'))
            ->pluck('course_id')
            ->all();

        return view('mahasiswa.courses.index', compact('courses', 'enrolledCourseIds'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course): View
    {
        /** @var User $user */
        $user = Auth::user();

        $this->authorize('view', $course);

        if ($user->isDosen()) {
            $summary = $this->analysis->lecturerCourseSummaries(collect([$course]))->first();
            $competencies = $this->analysis->classCompetencyBreakdown($course);

            return view('courses.show', compact('course', 'summary', 'competencies'));
        }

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
    public function edit(Course $course): View
    {
        $this->authorize('manage', $course);

        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $this->authorize('manage', $course);

        $course->update($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('manage', $course);

        if ($course->enrollments()->exists()) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'Mata kuliah tidak dapat dihapus karena sudah memiliki mahasiswa terdaftar.');
        }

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
