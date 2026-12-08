<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\OwnsCourses;
use App\Models\Course;
use App\Models\User;
use App\Services\ClassAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LecturerStudentController extends Controller
{
    use OwnsCourses;

    public function index(Request $request, Course $course, ClassAnalysisService $service)
    {
        $this->authorizeCourse($course);

        $class = $service->forCourse($course);
        $q = trim((string) $request->query('q', ''));
        $students = $class['students'];

        if ($q !== '') {
            $needle = Str::lower($q);

            $students = $students
                ->filter(fn ($student) => Str::contains(Str::lower($student['name'] . ' ' . $student['email']), $needle))
                ->values();
        }

        return view('lecturer.students.index', compact('course', 'class', 'students', 'q'));
    }

    public function create(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $q = trim((string) $request->query('q', ''));
        $enrolledIds = $course->students()->pluck('users.id');

        $available = User::where('role', 'mahasiswa')
            ->whereNotIn('id', $enrolledIds)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subquery) use ($q) {
                    $subquery->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('lecturer.students.create', compact('course', 'available', 'q'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $data = $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where('role', 'mahasiswa'),
            ],
        ], $this->validationMessages(), $this->validationAttributes());

        $course->students()->syncWithoutDetaching($data['user_ids']);

        return redirect()
            ->route('lecturer.students.index', $course)
            ->with('status', count($data['user_ids']) . ' mahasiswa berhasil didaftarkan ke mata kuliah.');
    }

    public function destroy(Course $course, User $user)
    {
        $this->authorizeCourse($course);

        $course->students()->detach($user->id);

        return back()->with('status', 'Mahasiswa dikeluarkan dari mata kuliah.');
    }
}
