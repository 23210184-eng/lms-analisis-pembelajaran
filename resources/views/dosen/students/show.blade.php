<x-lecturer-dashboard-layout>
    <div class="space-y-6">

        @php
            $masteredThreshold = (int) config('lms.mastery.mastered');
            $practiceThreshold = (int) config('lms.mastery.practice');
            $masteredLabel = config('lms.status_labels.mastered');
            $practiceLabel = config('lms.status_labels.practice');
            $notMasteredLabel = config('lms.status_labels.not_mastered');

            $averageScore = $summary['average_score'];
            $averageStatusLabel = $averageScore === null
                ? 'Belum ada data'
                : ($averageScore >= $masteredThreshold
                    ? $masteredLabel
                    : ($averageScore >= $practiceThreshold ? $practiceLabel : $notMasteredLabel));
            $averageVariant = match ($averageStatusLabel) {
                $masteredLabel => 'good',
                $practiceLabel => 'warning',
                $notMasteredLabel => 'risk',
                default => 'neutral',
            };

            $scoredAttempts = $attempts->whereNotNull('score')->sortBy('created_at')->values();
            $scoredAttemptCount = $scoredAttempts->count();
            $progressChartId = 'student-progress-'.$course->id.'-'.$student->id;

            $progressChart = [
                'type' => 'line',
                'data' => [
                    'labels' => $scoredAttempts
                        ->map(fn ($attempt) => $attempt->created_at?->format('d-m-Y H:i') ?? 'Tanpa tanggal')
                        ->all(),
                    'datasets' => [[
                        'label' => 'Nilai',
                        'data' => $scoredAttempts->pluck('score')->map(fn ($score) => (int) $score)->all(),
                        'borderColor' => '#0F6B5E',
                        'backgroundColor' => '#DDF1EC',
                        'pointBackgroundColor' => '#0F6B5E',
                        'pointBorderColor' => '#FFFFFF',
                        'pointRadius' => 4,
                        'borderWidth' => 2,
                        'tension' => 0.3,
                    ]],
                ],
                'options' => [
                    'responsive' => true,
                    'maintainAspectRatio' => false,
                    'plugins' => [
                        'legend' => [
                            'display' => false,
                        ],
                    ],
                    'scales' => [
                        'y' => [
                            'beginAtZero' => true,
                            'max' => 100,
                            'ticks' => [
                                'color' => '#52625C',
                                'stepSize' => 20,
                            ],
                            'grid' => [
                                'color' => '#DDE5E1',
                            ],
                        ],
                        'x' => [
                            'ticks' => [
                                'color' => '#52625C',
                            ],
                            'grid' => [
                                'display' => false,
                            ],
                        ],
                    ],
                ],
            ];
        @endphp

        <x-page-header
            title="{{ $student->name }}"
            subtitle="{{ $student->email }} · {{ $course->name }}"
        >
            <x-slot name="actions">
                <a href="{{ route('courses.students.index', $course) }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                    Kembali ke Daftar Mahasiswa
                </a>
                <a href="{{ route('dosen.analysis.index', ['course' => $course->id]) }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-lms-accent-hover focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                    Analisis Kelas
                </a>
            </x-slot>
        </x-page-header>

        <div class="grid gap-4 [grid-template-columns:repeat(auto-fit,minmax(200px,1fr))]">
            <x-stat-card
                label="Rata-rata nilai"
                value="{{ $averageScore !== null ? $averageScore : '—' }}"
                hint="Dari {{ $summary['graded_attempt_count'] }} attempt bernilai"
            />

            <x-card class="h-full">
                <p class="text-[13px] font-semibold text-lms-muted">Status berdasarkan rata-rata nilai</p>
                <div class="mt-2">
                    <x-status-tag :variant="$averageVariant" :label="$averageStatusLabel" />
                </div>
                <p class="mt-3 text-[13px] text-lms-muted">
                    Dikuasai mulai {{ $masteredThreshold }}, Perlu Latihan mulai {{ $practiceThreshold }}.
                </p>
            </x-card>

            <x-stat-card
                label="Kuis dikerjakan"
                value="{{ $summary['attempt_count'] }}"
                hint="{{ $summary['graded_attempt_count'] }} sudah dinilai"
            />
        </div>

        <x-card>
            <h2 class="text-lg font-extrabold text-lms-text">Penguasaan kompetensi</h2>
            <p class="mt-1 text-sm text-lms-muted">
                Diurutkan dari kompetensi terlemah. Garis penanda menunjukkan target penguasaan {{ $masteredThreshold }}%.
            </p>

            @if ($competencies->isEmpty())
                <x-empty-state
                    class="mt-4"
                    title="Belum ada data penilaian"
                    description="Penguasaan kompetensi akan tampil setelah mahasiswa mengerjakan kuis dan nilainya tersedia."
                />
            @else
                <div class="mt-5 space-y-5">
                    @foreach ($competencies as $item)
                        @php
                            $itemVariant = match ($item['status']) {
                                $masteredLabel => 'good',
                                $practiceLabel => 'warning',
                                $notMasteredLabel => 'risk',
                                default => 'neutral',
                            };
                        @endphp
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 text-[13px]">
                                <span class="font-semibold text-lms-text">{{ $item['competency']->name }}</span>
                                <span class="inline-flex items-center gap-2 font-semibold text-lms-muted">
                                    <span>{{ $item['percentage'] }}%</span>
                                    <x-status-tag :variant="$itemVariant" :label="$item['status']" />
                                </span>
                            </div>
                            <x-progress-bar
                                class="mt-2"
                                :value="$item['percentage']"
                                :target="$masteredThreshold"
                            />
                            <p class="mt-1 text-[13px] text-lms-muted">
                                {{ $item['correct_count'] }} dari {{ $item['total_questions'] }} jawaban benar
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>

        <x-card>
            <h2 class="text-lg font-extrabold text-lms-text">Riwayat kuis</h2>
            <p class="mt-1 text-sm text-lms-muted">Seluruh attempt kuis mahasiswa pada mata kuliah ini.</p>

            @if ($attempts->isEmpty())
                <x-empty-state
                    class="mt-4"
                    title="Belum ada riwayat kuis"
                    description="Mahasiswa ini belum pernah mengerjakan kuis pada mata kuliah ini."
                />
            @else
                <x-data-table label="Riwayat kuis {{ $student->name }} pada {{ $course->name }}" class="mt-4">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <caption class="sr-only">
                            Daftar attempt kuis mahasiswa beserta tanggal, nilai, dan status penguasaan.
                        </caption>
                        <thead>
                            <tr class="border-b border-lms-border">
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Kuis</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Tanggal</th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-semibold text-lms-muted">Nilai</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($attempts as $attempt)
                                @php
                                    if ($attempt->score === null) {
                                        $attemptStatusLabel = 'Belum dinilai';
                                        $attemptVariant = 'neutral';
                                    } else {
                                        $attemptStatusLabel = $attempt->score >= $masteredThreshold
                                            ? $masteredLabel
                                            : ($attempt->score >= $practiceThreshold ? $practiceLabel : $notMasteredLabel);
                                        $attemptVariant = match ($attemptStatusLabel) {
                                            $masteredLabel => 'good',
                                            $practiceLabel => 'warning',
                                            $notMasteredLabel => 'risk',
                                            default => 'neutral',
                                        };
                                    }
                                @endphp
                                <tr class="border-b border-[#EEF2F0] last:border-0">
                                    <td class="px-3 py-3 align-top text-sm font-semibold text-lms-text">
                                        {{ $attempt->quiz?->title ?? 'Kuis tidak ditemukan' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 align-top text-sm text-lms-muted">
                                        {{ $attempt->created_at?->format('d-m-Y H:i') ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 text-center align-top text-sm font-semibold text-lms-text">
                                        {{ $attempt->score ?? '—' }}
                                    </td>
                                    <td class="px-3 py-3 align-top text-sm">
                                        <x-status-tag :variant="$attemptVariant" :label="$attemptStatusLabel" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-data-table>
            @endif
        </x-card>

        @if ($scoredAttemptCount >= 2)
            <x-chart-card
                title="Nilai per attempt"
                subtitle="Tren nilai dari attempt yang sudah dinilai, diurutkan berdasarkan waktu pengerjaan."
                :config="$progressChartId"
                label="Grafik nilai per attempt {{ $student->name }} pada {{ $course->name }}"
            >
                <x-slot name="summary">
                    <p class="text-[13px] text-lms-muted">
                        {{ $scoredAttemptCount }} attempt bernilai.
                        Terendah {{ $scoredAttempts->min('score') }},
                        tertinggi {{ $scoredAttempts->max('score') }},
                        rata-rata {{ (int) round((float) $scoredAttempts->avg('score')) }}.
                    </p>
                </x-slot>

                <script type="application/json" id="{{ $progressChartId }}">@json($progressChart)</script>
            </x-chart-card>
        @else
            <x-card>
                <h2 class="text-lg font-extrabold text-lms-text">Nilai per attempt</h2>
                <p class="mt-1 text-sm text-lms-muted">Belum cukup data untuk menampilkan tren.</p>
                <p class="mt-3 text-[13px] text-lms-muted">
                    @if ($scoredAttemptCount === 1)
                        Baru 1 attempt bernilai (nilai {{ $scoredAttempts->first()->score }}).
                    @else
                        Belum ada attempt yang sudah dinilai.
                    @endif
                </p>
            </x-card>
        @endif

        <x-card>
            <h2 class="text-lg font-extrabold text-lms-text">Rekomendasi</h2>
            <p class="mt-1 text-sm text-lms-muted">
                Kompetensi yang belum mencapai target beserta materi dan kuis remedial yang tersedia.
            </p>

            @if ($recommendations->isEmpty())
                <div class="mt-4 rounded-card border border-lms-border bg-lms-bg px-6 py-8 text-center">
                    <p class="text-sm font-semibold text-lms-text">
                        {{ $competencies->isEmpty() ? 'Belum ada data penilaian' : 'Semua kompetensi yang sudah dinilai telah dikuasai' }}
                    </p>
                    <p class="mx-auto mt-1 max-w-md text-[13px] text-lms-muted">
                        {{ $competencies->isEmpty()
                            ? 'Rekomendasi akan muncul setelah mahasiswa memiliki jawaban kuis yang sudah dinilai.'
                            : 'Tidak ada materi remedial yang perlu disarankan saat ini.' }}
                    </p>
                </div>
            @else
                <div class="mt-4 grid gap-4 [grid-template-columns:repeat(auto-fit,minmax(340px,1fr))]">
                    @foreach ($recommendations as $item)
                        @php
                            $itemVariant = match ($item['status']) {
                                $practiceLabel => 'warning',
                                $notMasteredLabel => 'risk',
                                default => 'neutral',
                            };
                        @endphp
                        <article class="rounded-card border border-lms-advice-border bg-lms-advice-bg p-[22px]">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="text-[15px] font-bold text-lms-text">{{ $item['competency']->name }}</h3>
                                    <p class="mt-1 text-[13px] text-lms-muted">{{ $item['percentage'] }}% penguasaan</p>
                                </div>
                                <x-status-tag :variant="$itemVariant" :label="$item['status']" />
                            </div>

                            <div class="mt-4">
                                <p class="text-xs font-semibold text-lms-muted">Materi terkait</p>

                                @if ($item['recommended_materials']->isNotEmpty())
                                    <ul class="mt-2 space-y-2">
                                        @foreach ($item['recommended_materials'] as $material)
                                            <li class="rounded-control bg-lms-surface px-3 py-2 text-sm text-lms-text">
                                                {{ $material->title }}
                                                @if ($material->description)
                                                    <span class="mt-0.5 block text-[13px] text-lms-muted">{{ $material->description }}</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="mt-2 text-[13px] text-lms-muted">
                                        Belum ada materi yang terkait dengan kompetensi ini.
                                    </p>
                                @endif
                            </div>

                            <div class="mt-4">
                                <p class="text-xs font-semibold text-lms-muted">Kuis remedial</p>

                                @if ($item['remedial_quiz'])
                                    <div class="mt-2 flex flex-wrap items-center justify-between gap-2 rounded-control bg-lms-surface px-3 py-2">
                                        <span class="text-sm text-lms-text">{{ $item['remedial_quiz']->title }}</span>
                                        <a href="{{ route('courses.quizzes.questions.index', [$course, $item['remedial_quiz']]) }}"
                                            class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-advice-border bg-lms-surface px-3 py-2 text-[13px] font-semibold text-lms-text transition-colors hover:bg-lms-warning-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                            Kelola soal
                                        </a>
                                    </div>
                                @else
                                    <p class="mt-2 text-[13px] text-lms-muted">
                                        Belum ada kuis remedial untuk kompetensi ini.
                                    </p>
                                @endif
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('courses.materials.index', $course) }}"
                                    class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-lms-accent-hover focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                    Kelola materi
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </x-card>

    </div>
</x-lecturer-dashboard-layout>
