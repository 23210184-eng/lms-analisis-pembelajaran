<?php

namespace App\Http\Controllers;

use App\Services\RecommendationHistoryService;
use App\Services\RecommendationService;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function index(
        Request $request,
        RecommendationService $service,
        RecommendationHistoryService $historyService
    ) {
        $user = $request->user();

        $result = $service->forUser($user);

        $historyService->sync($user, $result);

        $history = $user->recommendationHistories()
            ->latest()
            ->paginate(10);

        $historyCounts = [
            'pending' => $user->recommendationHistories()
                ->where('status', 'pending')
                ->count(),

            'completed' => $user->recommendationHistories()
                ->where('status', 'completed')
                ->count(),
        ];

        return view('recommendations.index', [
            'items' => $result['items'],
            'counts' => $result['counts'],
            'history' => $history,
            'historyCounts' => $historyCounts,
        ]);
    }
}

