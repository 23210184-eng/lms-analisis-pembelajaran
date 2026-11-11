<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Services\LearningAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AnalysisController extends Controller
{
    public function __construct(private LearningAnalysisService $analysis) {}

    public function index(): View
    {
        /** @var User $student */
        $student = Auth::user();

        $analysis = $this->analysis->breakdownByCourse($student);
        $attemptTrend = $this->analysis->attemptTrend($student);
        $quizPerformance = $this->analysis->quizPerformance($student);
        $dashboardMetrics = $this->analysis->dashboardMetrics($student);
        $recommendationReasons = $this->analysis->recommendationReasons($student);

        return view('mahasiswa.analysis.index', compact('analysis', 'attemptTrend', 'quizPerformance', 'dashboardMetrics', 'recommendationReasons'));
    }

    public function progress(Request $request): View
    {
        /** @var User $student */
        $student = Auth::user();

        $course = $request->filled('course') ? Course::findOrFail($request->integer('course')) : null;
        if ($course !== null) {
            $this->authorize('view', $course);
        }

        $progress = $this->analysis->competencyBreakdown($student, $course);
        $extremes = $this->analysis->competencyExtremes($student, $course);
        $courses = Course::query()
            ->whereHas('enrollments', fn ($query) => $query->where('student_id', $student->id))
            ->orderBy('name')
            ->get();

        return view('mahasiswa.progress.index', compact('progress', 'extremes', 'course', 'courses'));
    }
}
