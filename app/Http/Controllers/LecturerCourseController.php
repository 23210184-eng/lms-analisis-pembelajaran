<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LecturerCourseController extends Controller
{
    public function index()
    {
        /** @var User $lecturer */
        $lecturer = Auth::user();

        $courses = $lecturer->taughtCourses()
            ->withCount(['topics', 'assignments', 'students'])
            ->orderBy('code')
            ->get();

        $courses->each(function ($course) {
            $course->materials_total = Material::whereHas(
                'topic', fn ($q) => $q->where('course_id', $course->id)
            )->count();

            $course->questions_total = Question::whereHas(
                'topic', fn ($q) => $q->where('course_id', $course->id)
            )->count();
        });

        return view('lecturer.courses.index', compact('courses'));
    }
}