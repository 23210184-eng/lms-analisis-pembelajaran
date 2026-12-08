<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Question;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LecturerCourseController extends Controller
{
    public function index()
    {
        /** @var User $lecturer */
        $lecturer = Auth::user();

        $courses = $lecturer->taughtCourses()
            ->select('courses.*')
            ->withCount(['topics', 'assignments', 'students'])
            ->addSelect([
                'materials_total' => Material::selectRaw('count(*)')
                    ->whereIn('topic_id', Topic::select('id')
                        ->whereColumn('topics.course_id', 'courses.id')),
                'questions_total' => Question::selectRaw('count(*)')
                    ->whereIn('topic_id', Topic::select('id')
                        ->whereColumn('topics.course_id', 'courses.id')),
            ])
            ->orderBy('code')
            ->get();

        return view('lecturer.courses.index', compact('courses'));
    }
}
