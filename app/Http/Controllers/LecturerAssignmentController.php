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

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $course->assignments()->create($this->validated($request));

        return back()->with('status', 'Tugas ditambahkan.');
    }

    public function update(Request $request, Assignment $assignment)
    {
        $this->authorizeCourse($assignment->course_id);

        $assignment->update($this->validated($request));

        return back()->with('status', 'Tugas diperbarui.');
    }

    public function destroy(Assignment $assignment)
    {
        $this->authorizeCourse($assignment->course_id);

        $assignment->delete();

        return back()->with('status', 'Tugas dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'    => 'required|string|max:150',
            'due_date' => 'required|date',
        ]);
    }
}
