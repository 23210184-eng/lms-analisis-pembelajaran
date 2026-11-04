<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LearningAnalysisService;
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

        return view('mahasiswa.analysis.index', compact('analysis'));
    }

    public function progress(): View
    {
        /** @var User $student */
        $student = Auth::user();

        $progress = $this->analysis->competencyBreakdown($student);

        return view('mahasiswa.progress.index', compact('progress'));
    }
}
