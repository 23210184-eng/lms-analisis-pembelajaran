<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ClassInsightService
{
    public function __construct(
        private ClassAnalysisService $classes
    ) {
    }

    /** Data dasar per mahasiswa: nilai, progres, status, dan keaktifan. */
    public function metrics(Course $course): Collection
    {
        $rows = $this->classes->forCourse($course)['students'];
        $ids = $rows->pluck('id');

        $windowDays = (int) config('lms.activity.window_days', 30);

$since = now()->subDays($windowDays - 1)->startOfDay();

        $logs = ActivityLog::whereIn('user_id', $ids)
            ->where('created_at', '>=', $since)
            ->get()
            ->groupBy('user_id');

        $lastLogin = ActivityLog::where('action', 'login')
            ->whereIn('user_id', $ids)
            ->selectRaw('user_id, MAX(created_at) as last_at')
            ->groupBy('user_id')
            ->pluck('last_at', 'user_id');

        return $rows->map(function ($row) use ($logs, $lastLogin) {
            $mine = $logs->get($row['id'], collect());
            $login = isset($lastLogin[$row['id']]) ? Carbon::parse($lastLogin[$row['id']]) : null;

            return $row + [
                'active_days'     => $mine->map(fn ($l) => $l->created_at->toDateString())->unique()->count(),
                'study_minutes'   => (int) round($mine->where('action', 'view_material')->sum('duration_seconds') / 60),
                'quizzes'         => $mine->where('action', 'submit_quiz')->count(),
                'completed'       => $mine->where('action', 'complete_material')->count(),
                'last_login_days' => $login
                    ? (int) abs($login->copy()->startOfDay()->diffInDays(now()->startOfDay()))
                    : null,
            ];
        })->values();
    }

    /** Faktor risiko seorang mahasiswa (dipakai tabel risiko dan pesan pengingat). */
    public function riskFactors(array $s): array
        {
            $factors = [];

            $weakThreshold = (int) config('lms.weak_score', 60);
            $riskProgress = (int) config('lms.risk_progress', 30);
            $inactiveDays = (int) config('lms.inactive_days', 7);

            if ($s['average'] !== null) {
                if ($s['average'] < $weakThreshold) {
                    $average = $this->formatNumber($s['average']);
                    $factors[] = "Rata-rata nilai ({$average}) di bawah {$weakThreshold}.";
                }

                if ($s['progress'] < $riskProgress) {
                    $factors[] = "Progres belajar ({$s['progress']}%) di bawah {$riskProgress}%.";
                }
            }

            if ($s['last_login_days'] === null) {
                $factors[] = 'Belum pernah login.';
            } elseif ($s['last_login_days'] >= $inactiveDays) {
                $factors[] = "Tidak login selama {$s['last_login_days']} hari.";
            }

            return $factors;
        }

    /** 1. Ringkasan Kelas */
    public function summary(Course $course): array
    {
        $passScore = (int) config('lms.weak_score', 60);
        $students = $this->metrics($course);
        $scored = $students->whereNotNull('average')->values();
        $avgs = $scored->pluck('average')->sort()->values();
        $n = $avgs->count();

        $mean = $n ? $avgs->avg() : null;
        $std = $n ? sqrt($avgs->map(fn ($x) => ($x - $mean) ** 2)->avg()) : null;

        $median = null;
        if ($n) {
            $mid = intdiv($n, 2);
            $median = $n % 2 ? $avgs[$mid] : ($avgs[$mid - 1] + $avgs[$mid]) / 2;
        }

        $labels = ['< 50', '50-59', '60-69', '70-79', '80-89', '90-100'];
        $bins = array_fill(0, count($labels), 0);
        foreach ($avgs as $v) {
            $i = match (true) {
                $v < 50 => 0,
                $v < 60 => 1,
                $v < 70 => 2,
                $v < 80 => 3,
                $v < 90 => 4,
                default => 5,
            };
            $bins[$i]++;
        }

        return [
            'student_count' => $students->count(),
            'scored_count'  => $n,
            'mean'          => $mean !== null ? round($mean, 1) : null,
            'median'        => $median !== null ? round($median, 1) : null,
            'std'           => $std !== null ? round($std, 1) : null,
            'highest'       => $scored->sortByDesc('average')->first(),
            'lowest'        => $scored->sortBy('average')->first(),
            'pass_score'    => $passScore,
            'pass_rate'     => $n
                ? (int) round($scored->where('average', '>=', $passScore)->count() / $n * 100)
                : null,
            'labels'        => $labels,
            'bins'          => $bins,
            'status_counts' => [
                'Aman'            => $students->where('status', 'Aman')->count(),
                'Perlu Perhatian' => $students->where('status', 'Perlu Perhatian')->count(),
                'Berisiko'        => $students->where('status', 'Berisiko')->count(),
                'Belum Ada Data'  => $students->where('status', 'Belum Ada Data')->count(),
            ],
        ];
    }

    /** 2. Penguasaan Topik Kelas */
    public function topics(Course $course): array
    {
        $passScore = (int) config('lms.weak_score', 60);
        $course->loadMissing('topics');

        $studentIds = $course->students()->pluck('users.id');

        $attempts = QuizAttempt::whereIn('user_id', $studentIds)
            ->whereIn('topic_id', $course->topics->pluck('id'))
            ->get()
            ->groupBy('topic_id');

        $rows = $course->topics->sortBy('order')->map(function ($topic) use ($attempts, $studentIds, $passScore) {
            // Nilai tiap mahasiswa pada topik = rata-rata percobaannya
            $perStudent = $attempts->get($topic->id, collect())
                ->groupBy('user_id')
                ->map(fn ($group) => $group->avg('score'));

            $n = $perStudent->count();
$pass = $perStudent->filter(fn ($s) => $s >= $passScore)->count();

            return [
                'title'         => $topic->title,
                'order'         => $topic->order,
                'average'       => $n ? round($perStudent->avg(), 1) : null,
                'attempted'     => $n,
                'not_attempted' => $studentIds->count() - $n,
                'pass'          => $pass,
                'pass_rate'     => $n ? (int) round($pass / $n * 100) : null,
            ];
        })->values();

        return [
            'topics'        => $rows,
            'weakest'       => $rows->whereNotNull('average')->sortBy('average')->first(),
            'pass_score'    => $passScore,
            'student_count' => $studentIds->count(),
        ];
    }

/** Saran pembelajaran untuk dosen berdasarkan penguasaan topik kelas. */
public function suggestions(Course $course): array
{
    $analysis = $this->topics($course);

    $rows = $analysis['topics']->map(function ($topic) {
        $attempted = (int) $topic['attempted'];
        $passed = (int) $topic['pass'];
        $notPassed = max(0, $attempted - $passed);

        if ($attempted === 0) {
            return $topic + [
                'not_passed' => 0,
                'not_passed_rate' => null,
                'priority' => 'Belum Ada Data',
                'advice' => 'Belum ada mahasiswa yang mengerjakan kuis. Berikan kesempatan kepada mahasiswa untuk mengikuti kuis terlebih dahulu.',
            ];
        }

        $notPassedRate = (int) round($notPassed / $attempted * 100);

        [$priority, $advice] = match (true) {
            $notPassedRate >= 50 => [
                'Tinggi',
                'Ulas kembali konsep dasar, berikan contoh kasus langkah demi langkah, lalu adakan latihan tambahan dan kuis ulang.',
            ],
            $notPassedRate >= 30 => [
                'Sedang',
                'Perkuat bagian materi yang masih sulit melalui diskusi, contoh penerapan, dan latihan terarah.',
            ],
            default => [
                'Rendah',
                'Pertahankan metode pembelajaran. Berikan latihan pengayaan bagi mahasiswa yang sudah menguasai topik.',
            ],
        };

        return $topic + [
            'not_passed' => $notPassed,
            'not_passed_rate' => $notPassedRate,
            'priority' => $priority,
            'advice' => $advice,
        ];
    })->values();

    return [
        'topics' => $rows,
        'student_count' => $analysis['student_count'],
        'assessed_topics' => $rows->where('attempted', '>', 0)->count(),
        'high_count' => $rows->where('priority', 'Tinggi')->count(),
        'medium_count' => $rows->where('priority', 'Sedang')->count(),
        'low_count' => $rows->where('priority', 'Rendah')->count(),
        'no_data_count' => $rows->where('priority', 'Belum Ada Data')->count(),
    ];
}

    /** 3. Keaktifan Mahasiswa */
public function activity(Course $course): array
{
    $students = $this->metrics($course);

    $windowDays = (int) config('lms.activity.window_days', 30);
    $inactiveDays = (int) config('lms.inactive_days', 7);

    $ranking = $students
        ->sortBy([['active_days', 'desc'], ['study_minutes', 'desc']])
        ->values()
        ->map(fn ($s, $i) => $s + ['rank' => $i + 1]);

    $passive = $students
        ->filter(fn ($s) => $s['last_login_days'] === null || $s['last_login_days'] >= $inactiveDays)
        ->sortByDesc(fn ($s) => $s['last_login_days'] ?? PHP_INT_MAX)
        ->values();

    return [
        'ranking'       => $ranking,
        'passive'       => $passive,
        'pending'       => $this->pendingReminders($course),
        'window'        => $windowDays,
        'inactive_days' => $inactiveDays,
        'max_days'      => max(1, (int) $ranking->max('active_days')),
    ];
}

    /** 4. Mahasiswa Berisiko */
    public function risk(Course $course): array
    {
        $rows = $this->metrics($course)
            ->map(function ($s) {
                $factors = $this->riskFactors($s);

                return $s + [
                    'factors'      => $factors,
                    'factor_count' => count($factors),
                    'level'        => count($factors) >= 2 ? 'Tinggi' : 'Sedang',
                ];
            })
            ->filter(fn ($s) => $s['factor_count'] > 0)
            ->sortBy([['factor_count', 'desc'], ['average', 'asc']])
            ->values();

        return [
            'rows'    => $rows,
            'pending' => $this->pendingReminders($course),
            'counts'  => [
                'Tinggi' => $rows->where('level', 'Tinggi')->count(),
                'Sedang' => $rows->where('level', 'Sedang')->count(),
            ],
        ];
    }

    /** 5. Analisis Butir Soal */
    public function items(Course $course): array
    {
        $topics = $course->topics()
            ->orderBy('order')
            ->with(['questions' => fn ($q) => $q->orderBy('id')->with('choices')])
            ->get();

        $studentIds = $course->students()->pluck('users.id');
        $items = collect();

        foreach ($topics as $topic) {
            if ($topic->questions->isEmpty()) {
                continue;
            }

            $answers = QuizAnswer::whereIn('question_id', $topic->questions->pluck('id'))
                ->whereHas('attempt', fn ($q) => $q->whereIn('user_id', $studentIds))
                ->orderBy('quiz_attempt_id')
                ->orderBy('id')
                ->get();

            // Peringkat percobaan berdasarkan proporsi benar (untuk daya pembeda)
            $ratios = $answers->groupBy('quiz_attempt_id')
                ->map(fn ($g) => $g->where('is_correct', true)->count() / max(1, $g->count()))
                ->sortDesc();

            $attemptCount = $ratios->count();
            $groupSize = max(1, (int) round($attemptCount * 0.27));
            $upperIds = $ratios->keys()->take($groupSize)->all();
            $lowerIds = $ratios->keys()->reverse()->take($groupSize)->all();

            foreach ($topic->questions->values() as $index => $question) {
                $qa = $answers->where('question_id', $question->id);
                $n = $qa->count();

                $item = [
                    'question' => $question,
                    'topic'    => $topic->title,
                    'number'   => $index + 1,
                    'answered' => $n,
                    'p'        => null,
                    'd'        => null,
                    'difficulty'     => null,
                    'discrimination' => null,
                    'issues'   => [],
                    'choices'  => [],
                ];

                if ($n === 0) {
                    $items->push($item);
                    continue;
                }

                $p = $qa->where('is_correct', true)->count() / $n;

                $d = null;
                if ($attemptCount >= 4) {
                    $upper = $qa->whereIn('quiz_attempt_id', $upperIds);
                    $lower = $qa->whereIn('quiz_attempt_id', $lowerIds);

                    if ($upper->count() && $lower->count()) {
                        $d = round(
                            $upper->where('is_correct', true)->count() / $upper->count()
                            - $lower->where('is_correct', true)->count() / $lower->count(),
                            2
                        );
                    }
                }

                $issues = [];
                if ($p < 0.20) {
                    $issues[] = 'Terlalu sulit: hanya ' . round($p * 100) . '% mahasiswa menjawab benar. Periksa kunci jawaban dan kejelasan soal.';
                }
                if ($p > 0.90) {
                    $issues[] = 'Terlalu mudah: ' . round($p * 100) . '% menjawab benar, soal kurang membedakan kemampuan.';
                }
                if ($d !== null && $d < 0) {
                    $issues[] = 'Daya pembeda negatif: mahasiswa bernilai rendah justru lebih sering benar. Periksa kunci jawaban.';
                } elseif ($d !== null && $d < 0.20) {
                    $dLabel = number_format($d, 2, ',', '');
                    $issues[] = "Daya pembeda rendah ({$dLabel}): soal kurang bisa membedakan mahasiswa kuat dan lemah.";
                }

                $item['p'] = round($p, 2);
                $item['d'] = $d;
                $item['difficulty'] = match (true) {
                    $p >= 0.70 => 'Mudah',
                    $p >= 0.30 => 'Sedang',
                    default    => 'Sulit',
                };
                $item['discrimination'] = match (true) {
                    $d === null => 'Data belum cukup',
                    $d >= 0.40  => 'Sangat baik',
                    $d >= 0.30  => 'Baik',
                    $d >= 0.20  => 'Cukup',
                    $d >= 0     => 'Kurang baik',
                    default     => 'Negatif',
                };
                $item['issues'] = $issues;
                $item['choices'] = $question->choices->map(fn ($c) => [
                    'text'    => $c->text,
                    'correct' => (bool) $c->is_correct,
                    'percent' => (int) round($qa->where('choice_id', $c->id)->count() / $n * 100),
                ])->values()->all();

                $items->push($item);
            }
        }

        $analyzed = $items->where('answered', '>', 0);

        return [
            'items'   => $items,
            'flagged' => $analyzed->filter(fn ($i) => count($i['issues']) > 0)->values(),
                        'counts'  => [
                'Mudah'  => $analyzed->where('difficulty', 'Mudah')->count(),
                'Sedang' => $analyzed->where('difficulty', 'Sedang')->count(),
                'Sulit'  => $analyzed->where('difficulty', 'Sulit')->count(),
            ],
            'analyzed' => $analyzed->count(),
        ];
    }

    /** 6. Kelompok Belajar (K-Means) */
    public function clusters(Course $course, int $k = 3): array
    {
        $all = $this->metrics($course);
        $students = $all->whereNotNull('average')->values();
        $excluded = $all->whereNull('average')->values();

        if ($students->count() < max(3, $k)) {
            return ['enough' => false, 'count' => $students->count(), 'excluded' => $excluded, 'k' => $k];
        }

        $features = ['average', 'progress', 'active_days', 'study_minutes'];

        // Normalisasi min-max agar semua fitur setara bobotnya
        $min = [];
        $max = [];
        foreach ($features as $f) {
            $min[$f] = $students->min($f);
            $max[$f] = $students->max($f);
        }

        $points = $students->map(function ($s) use ($features, $min, $max) {
            $p = [];
            foreach ($features as $f) {
                $range = $max[$f] - $min[$f];
                $p[$f] = $range > 0 ? ($s[$f] - $min[$f]) / $range : 0.0;
            }

            return $p;
        })->values()->all();

        [$assign, $centroids] = $this->kMeans($points, $k);

        $groups = [];
        foreach ($assign as $i => $c) {
            $groups[$c][] = $i;
        }

        $clusters = [];
        foreach ($groups as $c => $indexes) {
            $members = collect($indexes)->map(fn ($i) => $students[$i]);
            $centroid = $centroids[$c];

            $capaian = ($centroid['average'] + $centroid['progress']) / 2;
            $keaktifan = ($centroid['active_days'] + $centroid['study_minutes']) / 2;

            [$title, $advice] = match (true) {
                $capaian >= 0.5 && $keaktifan >= 0.5 => [
                    'Rajin dan Berprestasi',
                    'Pertahankan. Beri tantangan tambahan atau libatkan sebagai tutor sebaya.',
                ],
                $capaian < 0.5 && $keaktifan >= 0.5 => [
                    'Rajin tetapi Hasil Belum Optimal',
                    'Sudah aktif belajar, tetapi nilai atau progres belum mengikuti. Bantu dengan strategi belajar dan materi yang lebih tepat.',
                ],
                $capaian >= 0.5 && $keaktifan < 0.5 => [
                    'Berprestasi tetapi Kurang Aktif',
                    'Hasil baik namun jarang belajar di platform. Jaga konsistensi agar tidak menurun.',
                ],
                default => [
                    'Pasif dan Perlu Pendampingan',
                    'Nilai dan aktivitas sama-sama rendah. Jadikan prioritas pendampingan dan kirim pengingat.',
                ],
            };

            $clusters[] = [
                'score'        => $capaian + $keaktifan,
                'title'        => $title,
                'advice'       => $advice,
                'size'         => $members->count(),
                'avg_average'  => round($members->avg('average'), 1),
                'avg_progress' => (int) round($members->avg('progress')),
                'avg_days'     => round($members->avg('active_days'), 1),
                'avg_minutes'  => (int) round($members->avg('study_minutes')),
                'members'      => $members->sortByDesc('average')->values(),
            ];
        }

        // Urutkan dari kelompok terbaik, lalu beri huruf dan warna
        usort($clusters, fn ($a, $b) => $b['score'] <=> $a['score']);

        $palette = match (count($clusters)) {
            1       => ['#4f46e5'],
            2       => ['#16a34a', '#dc2626'],
            3       => ['#16a34a', '#ca8a04', '#dc2626'],
            default => ['#16a34a', '#4f46e5', '#ca8a04', '#dc2626'],
        };

        foreach ($clusters as $i => &$cluster) {
            $cluster['letter'] = chr(65 + $i);
            $cluster['color'] = $palette[$i] ?? '#6b7280';
        }
        unset($cluster);

        return [
            'enough'   => true,
            'k'        => $k,
            'count'    => $students->count(),
            'clusters' => $clusters,
            'excluded' => $excluded,
        ];
    }

    /** K-Means sederhana dengan inisialisasi deterministik (hasil selalu sama). */
    private function kMeans(array $points, int $k, int $maxIter = 50): array
    {
        $n = count($points);

        // Titik awal: ambil titik berjarak merata dari urutan jumlah fitur
        $order = array_keys($points);
        usort($order, fn ($a, $b) => array_sum($points[$a]) <=> array_sum($points[$b]));

        $centroids = [];
        for ($c = 0; $c < $k; $c++) {
            $idx = (int) round($c * ($n - 1) / max(1, $k - 1));
            $centroids[] = $points[$order[$idx]];
        }

        $assign = array_fill(0, $n, -1);

        for ($iter = 0; $iter < $maxIter; $iter++) {
            $changed = false;

            foreach ($points as $i => $p) {
                $best = 0;
                $bestDist = INF;

                foreach ($centroids as $c => $centroid) {
                    $dist = 0.0;
                    foreach ($p as $f => $v) {
                        $dist += ($v - $centroid[$f]) ** 2;
                    }
                    if ($dist < $bestDist) {
                        $bestDist = $dist;
                        $best = $c;
                    }
                }

                if ($assign[$i] !== $best) {
                    $assign[$i] = $best;
                    $changed = true;
                }
            }

            if (! $changed) {
                break;
            }

            // Hitung ulang pusat tiap kelompok
            foreach (array_keys($centroids) as $c) {
                $members = array_keys(array_filter($assign, fn ($a) => $a === $c));
                if (! $members) {
                    continue;
                }

                foreach (array_keys($centroids[$c]) as $f) {
                    $centroids[$c][$f] = array_sum(array_map(fn ($m) => $points[$m][$f], $members)) / count($members);
                }
            }
        }

        return [$assign, $centroids];
    }

    private function pendingReminders(Course $course): array
    {
        return Reminder::where('course_id', $course->id)
            ->whereNull('read_at')
            ->pluck('user_id')
            ->all();
    }

    private function formatNumber($value): string
    {
        if ($value === null) {
            return '-';
        }

        return rtrim(rtrim(number_format((float) $value, 1, '.', ''), '0'), '.');
    }
}

