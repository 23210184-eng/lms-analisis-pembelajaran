<?php

namespace App\Http\Controllers;

use App\Models\RecommendationHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RecommendationHistoryController extends Controller
{
    public function complete(
        Request $request,
        RecommendationHistory $history
    ): RedirectResponse {
        $record = $request->user()
            ->recommendationHistories()
            ->findOrFail($history->id);

        $record->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()
            ->route('recommendations.index')
            ->with('success', 'Rekomendasi berhasil ditandai selesai.');
    }

    public function reopen(
        Request $request,
        RecommendationHistory $history
    ): RedirectResponse {
        $record = $request->user()
            ->recommendationHistories()
            ->findOrFail($history->id);

        $record->update([
            'status' => 'pending',
            'completed_at' => null,
        ]);

        return redirect()
            ->route('recommendations.index')
            ->with('success', 'Rekomendasi dikembalikan ke daftar belum dikerjakan.');
    }
}
