<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    public function show(Material $material)
    {
        $user = Auth::user();

        $material->load('topic.course');

        $course = $material->topic->course;

        $this->ensureEnrolled($course->id);

        $ordered = $course->topics()
            ->orderBy('order')
            ->with('materials')
            ->get()
            ->flatMap->materials
            ->values();

        $index = $ordered->search(
            fn ($item) => $item->id === $material->id
        );

        $prev = $index !== false && $index > 0
            ? $ordered[$index - 1]
            : null;

        $next = $index !== false
            ? ($ordered[$index + 1] ?? null)
            : null;

        $isDone = $user->completedMaterials()
            ->where('materials.id', $material->id)
            ->exists();

        $log = ActivityLog::record('view_material', [
            'course_id' => $course->id,
            'topic_id' => $material->topic_id,
            'material_id' => $material->id,
        ]);

        $logId = $log->id;

        return view('materials.show', compact(
            'material',
            'course',
            'prev',
            'next',
            'isDone',
            'logId'
        ));
    }

    public function toggle(Material $material)
    {
        $material->load('topic');

        $this->ensureEnrolled($material->topic->course_id);

        $user = Auth::user();

        $result = $user->completedMaterials()->toggle($material->id);

        $completed = count($result['attached']) > 0;

        if ($completed) {
            ActivityLog::record('complete_material', [
                'course_id' => $material->topic->course_id,
                'topic_id' => $material->topic_id,
                'material_id' => $material->id,
            ]);
        }

        return back()->with(
            'status',
            $completed
                ? 'Materi ditandai selesai.'
                : 'Tanda selesai dibatalkan.'
        );
    }

    private function ensureEnrolled(int $courseId): void
    {
        $user = Auth::user();

        abort_unless(
            $user->courses()
                ->where('courses.id', $courseId)
                ->exists(),
            403
        );
    }
}
