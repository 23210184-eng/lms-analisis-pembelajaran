<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\QuizAttempt;
use App\Services\SystemSettingService;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $doneIds = $user->completedMaterials()
            ->pluck('materials.id')
            ->all();

        $items = $user->courses()
            ->with('topics.materials')
            ->get()
            ->map(function (Course $course) use ($doneIds) {
                $materials = $course->topics->flatMap->materials;
                $total = $materials->count();
                $done = $materials->whereIn('id', $doneIds)->count();

                return [
                    'course' => $course,
                    'topics' => $course->topics->count(),
                    'total' => $total,
                    'done' => $done,
                    'progress' => $total
                        ? (int) round($done / $total * 100)
                        : 0,
                ];
            });

        return view('courses.index', compact('items'));
    }

    public function show(
        Course $course,
        SystemSettingService $settings
    ) {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless(
            $user->courses()
                ->where('courses.id', $course->id)
                ->exists(),
            403
        );

        $course->load([
            'topics' => fn ($q) => $q->orderBy('order')
                ->withCount('questions'),
            'topics.materials',
        ]);

        $doneIds = $user->completedMaterials()
            ->pluck('materials.id')
            ->all();

        $materials = $course->topics->flatMap->materials;
        $total = $materials->count();
        $done = $materials->whereIn('id', $doneIds)->count();

        $progress = $total
            ? (int) round($done / $total * 100)
            : 0;

        // Nilai kuis terakhir per topik berdasarkan waktu pengerjaan.
    $lastScores = QuizAttempt::where('user_id', $user->id)
    ->whereIn('topic_id', $course->topics->pluck('id'))
    ->orderBy('created_at')
    ->orderBy('id')
    ->get()
    ->groupBy('topic_id')
    ->map(fn ($group) => (int) $group->last()->score);

        $weakThreshold = $settings->getInt('weak_threshold');
        $masteredThreshold = $settings->getInt('mastered_threshold');

        return view('courses.show', compact(
            'course',
            'doneIds',
            'total',
            'done',
            'progress',
            'lastScores',
            'weakThreshold',
            'masteredThreshold'
        ));
    }
}
