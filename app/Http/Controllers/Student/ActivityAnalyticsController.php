<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityAnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $allLogs = ActivityLog::query()
            ->where('user_id', $userId)
            ->where('action', 'view_material');

        $totalSeconds = (int) (clone $allLogs)->sum('duration_seconds');

        $totalVisits = (clone $allLogs)->count();

        // Hitung hari aktif menggunakan hasil query tanggal, bukan kolom alias.
        $activeDays = (clone $allLogs)
            ->selectRaw('DATE(created_at) as activity_date')
            ->distinct()
            ->get()
            ->count();

        $logs = (clone $allLogs)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get();

        $dailyActivity = collect(range(6, 0))->map(function ($daysAgo) use ($logs) {
            $date = now()->subDays($daysAgo)->startOfDay();

            $seconds = $logs
                ->filter(fn ($log) => $log->created_at->isSameDay($date))
                ->sum('duration_seconds');

            return [
                'label' => $date->translatedFormat('D'),
                'date' => $date->translatedFormat('d M'),
                'minutes' => (int) round($seconds / 60),
            ];
        });

        $hourlyActivity = $logs
            ->groupBy(fn ($log) => $log->created_at->format('H'))
            ->map(fn ($items) => $items->count());

        $mostActiveHour = $hourlyActivity->isEmpty()
            ? null
            : $hourlyActivity->sortDesc()->keys()->first();

        $averageMinutes = $totalVisits > 0
            ? (int) round($totalSeconds / 60 / $totalVisits)
            : 0;

        return view('student.activity', [
            'totalMinutes' => (int) round($totalSeconds / 60),
            'totalVisits' => $totalVisits,
            'activeDays' => $activeDays,
            'averageMinutes' => $averageMinutes,
            'dailyActivity' => $dailyActivity,
            'mostActiveHour' => $mostActiveHour,
        ]);
    }
}
