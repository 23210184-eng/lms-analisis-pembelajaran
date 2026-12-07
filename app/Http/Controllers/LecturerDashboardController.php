<?php

namespace App\Http\Controllers;

use App\Services\ClassAnalysisService;
use App\Services\ClassInsightService;
use Illuminate\Support\Facades\Auth;

class LecturerDashboardController extends Controller
{
    public function index(
        ClassAnalysisService $service,
        ClassInsightService $insight
    ) {
        $courses = Auth::user()->taughtCourses->sortBy('code')->values();

        $classes = $courses->map(fn ($course) => $service->forCourse($course));

        // Peringatan: satu baris per mahasiswa per kelas, nilai terendah di atas
        $warnings = $classes
            ->flatMap(function ($class) use ($insight) {
                $risk = $insight->risk($class['course'])['rows'];

                return $risk->map(fn ($s) => $s + [
                    'course'      => $class['course']->name,
                    'course_code' => $class['course']->code,
                ]);
            })
            ->sortBy('average')
            ->values();

        $averages = $classes
            ->flatMap(fn ($class) => $class['students']->pluck('average'))
            ->filter(fn ($value) => $value !== null);

        $summary = [
            'classes'  => $classes->count(),
            'students' => $classes->flatMap(fn ($c) => $c['students']->pluck('id'))->unique()->count(),
            'average'  => $averages->isNotEmpty() ? round($averages->avg(), 1) : null,
            'at_risk'  => $warnings->pluck('id')->unique()->count(),
        ];

        return view('lecturer.dashboard', compact('classes', 'warnings', 'summary'));
    }
}
