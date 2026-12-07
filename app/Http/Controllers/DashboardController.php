<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Material;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request, RecommendationService $recommendationService)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'dosen') {
            return redirect()->route('lecturer.dashboard');
        }

        $courseIds = $user->courses()->pluck('courses.id');

        $doneIds = DB::table('material_progress')
            ->where('user_id', $user->id)
            ->pluck('material_id')
            ->all();

        $materials = Material::whereHas(
            'topic',
            fn ($q) => $q->whereIn('course_id', $courseIds)
        );

        $total = (clone $materials)->count();
        $done = (clone $materials)->whereIn('id', $doneIds)->count();
        $progress = $total ? (int) round($done / $total * 100) : 0;

        $courses = $user->courses()
            ->with('topics.materials')
            ->get()
            ->map(function (Course $course) use ($doneIds) {
                $courseMaterials = $course->topics->flatMap->materials;
                $courseTotal = $courseMaterials->count();
                $courseDone = $courseMaterials->whereIn('id', $doneIds)->count();

                return [
                    'course' => $course,
                    'total' => $courseTotal,
                    'done' => $courseDone,
                    'progress' => $courseTotal
                        ? (int) round($courseDone / $courseTotal * 100)
                        : 0,
                ];
            });

        $deadlines = Assignment::with('course')
            ->whereIn('course_id', $courseIds)
            ->where('due_date', '>=', now())
            ->orderBy('due_date')
            ->take(3)
            ->get();

        $recommendations = $recommendationService
            ->forUser($user)['items']
            ->take(3);

        return view('dashboard', compact(
            'progress',
            'done',
            'total',
            'courses',
            'deadlines',
            'recommendations'
        ));
    }
}
