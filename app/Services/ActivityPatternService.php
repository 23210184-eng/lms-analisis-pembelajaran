<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ActivityPatternService
{
    public function forUser(User $user): array
    {
        $logs = DB::table('activity_logs')
            ->where('user_id', $user->id)
            ->orderBy('created_at')
            ->get()
            ->each(function ($log) {
                $log->created_at = Carbon::parse($log->created_at);
            });

        $weeks = [];

        // Empat minggu terakhir, termasuk minggu berjalan.
        for ($i = 3; $i >= 0; $i--) {
            $start = now()->startOfWeek()->subWeeks($i);
            $end = $start->copy()->endOfWeek();

            $inWeek = $logs->filter(
                fn ($log) => $log->created_at->between($start, $end)
            );

            $weeks[] = [
                'label' => 'Mgg ' . $start->translatedFormat('d M'),

                'days' => $inWeek
                    ->map(fn ($log) => $log->created_at->toDateString())
                    ->unique()
                    ->count(),

                'logins' => $inWeek
                    ->where('action', 'login')
                    ->count(),
            ];
        }

        // Total durasi belajar hanya dari aktivitas membuka materi.
        $views = $logs->where('action', 'view_material');

        $totalSeconds = (int) $views->sum('duration_seconds');

        $weekSeconds = (int) $views
            ->filter(
                fn ($log) => $log->created_at->gte(now()->startOfWeek())
            )
            ->sum('duration_seconds');

        // Jam belajar berdasarkan aktivitas belajar.
        $hours = array_fill(0, 24, 0);

        $learningLogs = $logs->whereIn('action', [
            'view_material',
            'complete_material',
            'submit_quiz',
        ]);

        foreach ($learningLogs as $log) {
            $hour = (int) $log->created_at->format('G');
            $hours[$hour]++;
        }

        $peakHour = max($hours) > 0
            ? array_search(max($hours), $hours)
            : null;

        $last = $logs->last();

        $daysInactive = $last
            ? (int) $last->created_at
                ->copy()
                ->startOfDay()
                ->diffInDays(now()->startOfDay())
            : null;

        return [
            'has_data' => $logs->isNotEmpty(),
            'weeks' => $weeks,
            'active_days_this_week' => $weeks[3]['days'],
            'total_seconds' => $totalSeconds,
            'week_seconds' => $weekSeconds,
            'hours' => $hours,
            'peak_hour' => $peakHour,
            'last_active' => $last?->created_at,
            'days_inactive' => $daysInactive,
        ];
    }
}
