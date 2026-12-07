<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\OwnsCourses;
use App\Models\Course;
use App\Models\User;
use App\Services\ClassAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LecturerStudentController extends Controller
{
    use OwnsCourses;

    public function index(Course $course, ClassAnalysisService $service)
    {
        $this->authorizeCourse($course);

        $class = $service->forCourse($course);

        $available = User::where('role', 'mahasiswa')
            ->whereNotIn('id', $class['students']->pluck('id'))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('lecturer.students.index', compact('course', 'class', 'available'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $data = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'mahasiswa')],
        ]);

        $course->students()->syncWithoutDetaching([$data['user_id']]);

        return back()->with('status', 'Mahasiswa didaftarkan ke mata kuliah.');
    }

    public function destroy(Course $course, User $user)
    {
        $this->authorizeCourse($course);

        $course->students()->detach($user->id);

        return back()->with('status', 'Mahasiswa dikeluarkan dari mata kuliah.');
    }
}
