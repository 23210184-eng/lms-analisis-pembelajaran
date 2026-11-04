<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\LearningAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClassAnalysisController extends Controller
{
    public function __construct(private LearningAnalysisService $analysis) {}

    public function index(Request $request): View
    {
        $courses = Course::query()
            ->where('lecturer_id', Auth::id())
            ->orderBy('name')
            ->get();

        $selectedCourse = null;

        if ($request->filled('course')) {
            $selectedCourse = $courses->firstWhere('id', (int) $request->query('course'));

            abort_if($selectedCourse === null, 404);
        }

        $visibleCourses = $selectedCourse ? collect([$selectedCourse]) : $courses;
        $analyses = $this->analysis->classAnalysis($visibleCourses);

        return view('dosen.analysis.index', [
            'analysis' => $this->legacyAnalysis($analyses),
            'analyses' => $analyses,
            'courses' => $courses,
            'selectedCourse' => $selectedCourse,
        ]);
    }

    /**
     * Pertahankan kontrak data lama untuk view yang sudah ada.
     *
     * @param  Collection<int, array<string, mixed>>  $analyses
     * @return Collection<int, array<string, mixed>>
     */
    private function legacyAnalysis(Collection $analyses): Collection
    {
        return $analyses->map(function (array $analysis): array {
            $metrics = $analysis['competency_metrics'];

            $competencies = $metrics
                ->map(fn (array $metric): array => [
                    'competency' => $metric['competency'],
                    'total' => $metric['total_answers'],
                    'correct' => $metric['correct_answers'],
                    'percentage' => $metric['percentage'],
                    'status' => $metric['status'],
                ])
                ->values();

            $competencySummary = $metrics
                ->map(fn (array $metric): array => [
                    'competency' => $metric['competency'],
                    'assessed_students' => $metric['assessed_students'],
                    'mastered_count' => $metric['mastered_count'],
                    'practice_count' => $metric['practice_count'],
                    'not_mastered_count' => $metric['not_mastered_count'],
                ])
                ->values();

            return [
                'course' => $analysis['course'],
                'student_count' => $analysis['summary']['student_count'],
                'graded_student_count' => $analysis['summary']['graded_student_count'],
                'competencies' => $competencies,
                'competency_summary' => $competencySummary,
                'average' => $competencies->isNotEmpty()
                    ? (int) round((float) $competencies->avg('percentage'))
                    : null,
                'weakest' => $competencies->first(),
            ];
        })->values();
    }
}
