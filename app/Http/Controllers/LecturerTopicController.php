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
            ->withCount(['materials', 'questions', 'quizAttempts'])
            ->get();

        return view('lecturer.topics.index', compact('course', 'topics'));
    }

    public function create(Course $course)
    {
        $this->authorizeCourse($course);

        return view('lecturer.topics.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'order' => 'nullable|integer|min:1|max:99',
        ], $this->validationMessages(), $this->validationAttributes());

        $course->topics()->create([
            'title' => $data['title'],
            'order' => $data['order'] ?? (($course->topics()->max('order') ?? 0) + 1),
        ]);

        return redirect()
            ->route('lecturer.topics.index', $course)
            ->with('status', 'Topik berhasil ditambahkan.');
    }

    public function show(Course $course, Topic $topic)
    {
        $this->authorizeCourse($course);

        abort_unless(
            $topic->course_id === $course->id,
            403,
            'Topik ini bukan bagian dari mata kuliah tersebut.'
        );

        $topic->load([
            'materials' => fn ($query) => $query->orderBy('id'),
        ])->loadCount(['questions', 'quizAttempts']);

        $types = LecturerMaterialController::TYPES;

        return view('lecturer.topics.show', compact('course', 'topic', 'types'));
    }

    public function edit(Topic $topic)
    {
        $topic->load('course');
        $this->authorizeCourse($topic->course_id);

        return view('lecturer.topics.edit', [
            'course' => $topic->course,
            'topic' => $topic,
        ]);
    }

    public function update(Request $request, Topic $topic)
    {
        $this->authorizeCourse($topic->course_id);

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'order' => 'required|integer|min:1|max:99',
        ], $this->validationMessages(), $this->validationAttributes());

        $topic->update($data);

        return redirect()
            ->route('lecturer.topics.index', $topic->course_id)
            ->with('status', 'Topik berhasil diperbarui.');
    }

    public function destroy(Topic $topic)
    {
        $this->authorizeCourse($topic->course_id);

        $attempts = $topic->quizAttempts()->count();

        if ($attempts > 0) {
            return back()->withErrors([
                'topic' => "Topik ini sudah dikerjakan {$attempts} kali oleh mahasiswa sehingga tidak bisa dihapus.",
            ]);
        }

        $topic->delete();

        return back()->with('status', 'Topik dihapus beserta materi dan soalnya.');
    }
}
