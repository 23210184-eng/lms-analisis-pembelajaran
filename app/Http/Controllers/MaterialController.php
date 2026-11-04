<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Course $course): View
    {
        $materials = $course->materials()
            ->with('competency')
            ->latest()
            ->get();

        return view('materials.index', compact('course', 'materials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course): View
    {
        $competencies = $course->competencies()
            ->latest()
            ->get();

        return view(
            'materials.create',
            compact('course', 'competencies')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'competency_id' => [
                'required',
                Rule::exists('competencies', 'id')->where('course_id', $course->id),
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
        ]);

        $course->materials()->create($validated);

        return redirect()
            ->route('courses.materials.index', $course)
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course, Material $material): View
    {
        abort_unless($material->course_id === $course->id, 404);

        $competencies = $course->competencies()
            ->latest()
            ->get();

        return view('materials.edit', compact('course', 'material', 'competencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course, Material $material): RedirectResponse
    {
        abort_unless($material->course_id === $course->id, 404);

        $validated = $request->validate([
            'competency_id' => [
                'required',
                Rule::exists('competencies', 'id')->where('course_id', $course->id),
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
        ]);

        $material->update($validated);

        return redirect()->route('courses.materials.index', $course)->with('success', 'Materi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course, Material $material): RedirectResponse
    {
        abort_unless($material->course_id === $course->id, 404);

        $material->delete();

        return redirect()->route('courses.materials.index', $course)->with('success', 'Materi berhasil dihapus.');
    }

    public function showStudent(Material $material): View
    {
        $enrolled = Enrollment::where('student_id', Auth::id())
            ->where('course_id', $material->course_id)
            ->exists();

        abort_unless($enrolled, 403);

        $material->load([
            'course',
            'competency',
        ]);

        return view(
            'mahasiswa.materials.show',
            compact('material')
        );
    }
}
