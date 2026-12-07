<?php

namespace App\Services;

use App\Models\QuizAttempt;
use App\Models\RecommendationHistory;
use App\Models\User;

class RecommendationHistoryService
{
    public function sync(User $user, array $recommendations): void
    {
        $declineDrop = (int) config('lms.decline_drop', 10);

        // Sinkronkan rekomendasi aktif.
        foreach ($recommendations['items'] as $item) {
            $topicId = $item['topic_id'];

            $fingerprint = hash('sha256', 'topic:' . $topicId);

            $history = RecommendationHistory::firstOrNew([
                'user_id' => $user->id,
                'fingerprint' => $fingerprint,
            ]);

            // Riwayat selesai tidak ditimpa.
            if ($history->exists && $history->status === 'completed') {
                continue;
            }

            $history->fill([
                'course_id' => $item['course_id'] ?? null,
                'topic_id' => $topicId,
                'topic_title' => $item['topic'],
                'course_title' => $item['course'],
                'priority' => $item['priority'],
                'priority_label' => $item['priority_label'],
                'reason' => implode(' ', $item['reasons'] ?? []),
                'steps' => $item['steps'] ?? [],
                'status' => 'pending',
                'completed_at' => null,
            ]);

            $history->save();
        }

        // Tandai riwayat pending yang topiknya tidak lagi direkomendasikan.
        $activeTopicIds = collect($recommendations['items'] ?? [])
            ->pluck('topic_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $obsoleteQuery = RecommendationHistory::where('user_id', $user->id)
            ->where('status', 'pending');

        if (! empty($activeTopicIds)) {
            $obsoleteQuery->where(function ($query) use ($activeTopicIds) {
                $query->whereNull('topic_id')
                    ->orWhereNotIn('topic_id', $activeTopicIds);
            });
        }

        $obsoleteQuery->update(['status' => 'obsolete']);

        // Periksa seluruh riwayat pending.
        $pendingHistories = RecommendationHistory::where('user_id', $user->id)
            ->where('status', 'pending')
            ->whereNotNull('topic_id')
            ->get();

        if ($pendingHistories->isEmpty()) {
            return;
        }

        $attemptsByTopic = QuizAttempt::where('user_id', $user->id)
            ->whereIn('topic_id', $pendingHistories->pluck('topic_id')->unique())
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->groupBy('topic_id');

        foreach ($pendingHistories as $history) {
            $attempts = $attemptsByTopic->get($history->topic_id, collect());

            // Hapus keterangan penurunan sebelumnya.
            $reason = preg_replace(
                '/Nilai terakhir turun dari \d+ menjadi \d+\.\s*/u',
                '',
                (string) $history->reason
            );

            $reason = trim($reason);

            // Hitung ulang berdasarkan dua percobaan terakhir.
            if ($attempts->count() >= 2) {
                $last = (int) $attempts->last()->score;
                $previous = (int) $attempts[$attempts->count() - 2]->score;

                if ($last <= $previous - $declineDrop) {
                    $reason = trim(
                        $reason . " Nilai terakhir turun dari {$previous} menjadi {$last}."
                    );
                }
            }

            if ($reason !== $history->reason) {
                $history->update(['reason' => $reason]);
            }
        }
    }
}
