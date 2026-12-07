<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\OwnsCourses;
use App\Models\Course;
use App\Models\Topic;
use Illuminate\Http\Request;

class LecturerTopicController extends Controller
{
    use OwnsCourses;

    public function index(Course $course)
    {
        $this->authorizeCourse($course);

        $topics = $course->topics()
            ->orderBy('order')
            ->with('materials')
            ->withCount('questions')
            ->get();

        $types = LecturerMaterialController::TYPES;

        return view('lecturer.topics.index', compact('course', 'topics', 'types'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $data = $request->validate([
            'title' => 'required|string|max:150',
        ]);

        $course->topics()->create([
            'title' => $data['title'],
            'order' => ($course->topics()->max('order') ?? 0) + 1,
        ]);

        return back()->with('status', 'Topik ditambahkan.');
    }

    public function update(Request $request, Topic $topic)
    {
        $this->authorizeCourse($topic->course_id);

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'order' => 'required|integer|min:1|max:99',
        ]);

        $topic->update($data);

        return back()->with('status', 'Topik diperbarui.');
    }

    public function destroy(Topic $topic)
    {
        $this->authorizeCourse($topic->course_id);

        $topic->delete();

        return back()->with('status', 'Topik dihapus beserta materi dan soalnya.');
    }
}
