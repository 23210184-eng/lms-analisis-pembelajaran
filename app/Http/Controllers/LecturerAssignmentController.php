<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\OwnsCourses;
use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\Request;

class LecturerAssignmentController extends Controller
{
    use OwnsCourses;

    public function index(Course $course)
    {
        $this->authorizeCourse($course);

        $assignments = $course->assignments()->orderBy('due_date')->get();

        return view('lecturer.assignments.index', compact('course', 'assignments'));
    }

    public function create(Course $course)
    {
        $this->authorizeCourse($course);

        return view('lecturer.assignments.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $course->assignments()->create($this->validated($request));

        return redirect()
            ->route('lecturer.assignments.index', $course)
            ->with('status', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Assignment $assignment)
    {
        $assignment->load('course');
        $this->authorizeCourse($assignment->course_id);

        return view('lecturer.assignments.edit', [
            'course' => $assignment->course,
            'assignment' => $assignment,
        ]);
    }

    public function update(Request $request, Assignment $assignment)
    {
        $this->authorizeCourse($assignment->course_id);

        $assignment->update($this->validated($request));

        return redirect()
            ->route('lecturer.assignments.index', $assignment->course_id)
            ->with('status', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Assignment $assignment)
    {
        $this->authorizeCourse($assignment->course_id);

        $assignment->delete();

        return redirect()
            ->route('lecturer.assignments.index', $assignment->course_id)
            ->with('status', 'Tugas berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'    => 'required|string|max:150',
            'due_date' => 'required|date',
        ], $this->validationMessages(), $this->validationAttributes());
    }
}
