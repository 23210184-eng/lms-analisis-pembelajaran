<?php

namespace App\Http\Controllers;

use App\Services\ClassAnalysisService;
use Illuminate\Support\Facades\Auth;

class LecturerDashboardController extends Controller
{
    public function index(ClassAnalysisService $service)
    {
        $courses = Auth::user()->taughtCourses->sortBy('code')->values();

        $classes = $courses->map(fn ($course) => $service->forCourse($course));

        // Peringatan: satu baris per mahasiswa per kelas, nilai terendah di atas
        $warnings = $classes
            ->flatMap(fn ($class) => $class['students']
                ->where('status', 'Berisiko')
                ->map(fn ($s) => $s + [
                    'course'      => $class['course']->name,
                    'course_code' => $class['course']->code,
                ]))
            ->sortBy('average')
            ->values();

        $attemptCount = $classes->sum('attempt_count');

        $summary = [
            'classes'  => $classes->count(),
            'students' => $classes->flatMap(fn ($c) => $c['students']->pluck('id'))->unique()->count(),
            'average'  => $attemptCount ? round($classes->sum('score_sum') / $attemptCount, 1) : null,
            'at_risk'  => $warnings->pluck('id')->unique()->count(),
        ];

        return view('lecturer.dashboard', compact('classes', 'warnings', 'summary'));
    }
}
