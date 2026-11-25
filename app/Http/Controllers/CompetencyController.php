<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompetencyController extends Controller
{
    public function index(Course $course): View
    {
        $this->authorize('manage', $course);

        $competencies = $course->competencies()->latest()->get();

        return view('competencies.index', compact('course', 'competencies'));
    }

    public function create(Course $course): View
    {
        $this->authorize('manage', $course);

        return view('competencies.create', compact('course'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('manage', $course);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $course->competencies()->create($validated);

        return redirect()
            ->route('courses.competencies.index', $course)
            ->with('success', 'Kompetensi berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Course $course, Competency $competency): View
    {
        abort_unless($competency->course_id === $course->id, 404);
        $this->authorize('manage', $course);

        return view('competencies.edit', compact('course', 'competency'));
    }

    public function update(
        Request $request,
        Course $course,
        Competency $competency
    ): RedirectResponse {
        abort_unless($competency->course_id === $course->id, 404);
        $this->authorize('manage', $course);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $competency->update($validated);

        return redirect()
            ->route('courses.competencies.index', $course)
            ->with('success', 'Kompetensi berhasil diperbarui.');
    }

    public function destroy(
        Course $course,
        Competency $competency
    ): RedirectResponse {
        abort_unless($competency->course_id === $course->id, 404);
        $this->authorize('manage', $course);

        if ($competency->questions()->exists() || $competency->materials()->exists()) {
            return redirect()
                ->route('courses.competencies.index', $course)
                ->with('error', 'Kompetensi tidak dapat dihapus karena sudah digunakan dalam kuis atau materi pembelajaran.');
        }

        $competency->delete();

        return redirect()
            ->route('courses.competencies.index', $course)
            ->with('success', 'Kompetensi berhasil dihapus.');
    }
}
