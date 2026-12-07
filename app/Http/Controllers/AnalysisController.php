<?php

namespace App\Http\Controllers;

use App\Services\ActivityPatternService;
use App\Services\LearningSummaryService;
use App\Services\TopicMasteryService;
use App\Services\SystemSettingService;
use Illuminate\Http\Request;

class AnalysisController extends Controller
{
    public function summary(Request $request, LearningSummaryService $service)
    {
        $summary = $service->forUser($request->user());

        return view('analisis.ringkasan', compact('summary'));
    }

    public function topics(
    Request $request,
    TopicMasteryService $service,
    SystemSettingService $settings
) {
    $mastery = $service->forUser($request->user());

    $weakThreshold = $settings->getInt('weak_threshold');
    $masteredThreshold = $settings->getInt('mastered_threshold');

    return view('analisis.topik', compact(
        'mastery',
        'weakThreshold',
        'masteredThreshold'
    ));
}


    public function activity(Request $request, ActivityPatternService $service)
    {
        $activity = $service->forUser($request->user());

        return view('analisis.aktivitas', compact('activity'));
    }
}

