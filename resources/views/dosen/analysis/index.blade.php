<x-lecturer-dashboard-layout>
    <div class="space-y-6">

        <x-page-header
            title="Analisis Kelas"
            subtitle="{{ $selectedCourse
                ? 'Menampilkan analisis untuk '.$selectedCourse->name.' ('.$selectedCourse->code.').'
                : 'Menampilkan analisis dari seluruh kelas yang Anda ampu.' }}"
        >
            @if ($courses->isNotEmpty())
                <x-slot name="actions">
                    <form method="GET" action="{{ route('dosen.analysis.index') }}"
                        class="flex flex-col gap-3 sm:flex-row sm:items-end">
                        <div class="w-full sm:w-64">
                            <x-select-field
                                label="Mata kuliah"
                                name="course"
                                :value="$selectedCourse?->id"
                                :options="$courses->pluck('name', 'id')->all()"
                                placeholder="Semua mata kuliah"
                            />
                        </div>

                        <button type="submit"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white hover:bg-lms-accent-hover focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                            Terapkan
                        </button>
                    </form>
                </x-slot>
            @endif
        </x-page-header>

        @forelse ($analyses as $analysisItem)
            @php
                $course = $analysisItem['course'];
                $summary = $analysisItem['summary'];
                $hasData = $analysisItem['has_graded_attempts'] && $summary['graded_student_count'] > 0;
                $competencyMetrics = $analysisItem['competency_metrics'];
                $statusDistribution = $analysisItem['status_distribution'];
                $statusTotal = array_sum($statusDistribution);
                $masteredLabel = config('lms.status_labels.mastered');
                $practiceLabel = config('lms.status_labels.practice');
                $notMasteredLabel = config('lms.status_labels.not_mastered');

                $statusChart = [
                    'type' => 'doughnut',
                    'data' => [
                        'labels' => [$masteredLabel, $practiceLabel, $notMasteredLabel],
                        'datasets' => [[
                            'data' => [
                                $statusDistribution['mastered'],
                                $statusDistribution['practice'],
                                $statusDistribution['not_mastered'],
                            ],
                            'backgroundColor' => ['#0F6B5E', '#B45309', '#7A1F10'],
                            'borderWidth' => 0,
                        ]],
                    ],
                    'options' => [
                        'responsive' => true,
                        'maintainAspectRatio' => false,
                        'plugins' => [
                            'legend' => [
                                'position' => 'bottom',
                                'labels' => [
                                    'color' => '#14231F',
                                    'boxWidth' => 12,
                                ],
                            ],
                        ],
                    ],
                ];
            @endphp

            <section class="space-y-5">
                <div class="flex flex-wrap items-baseline gap-2">
                    <h2 class="text-lg font-extrabold text-lms-text">{{ $course->name }}</h2>
                    <span class="text-[13px] font-semibold text-lms-muted">{{ $course->code }}</span>
                </div>

                <div class="grid gap-4 [grid-template-columns:repeat(auto-fit,minmax(200px,1fr))]">
                    <x-stat-card
                        label="Mahasiswa terdaftar"
                        value="{{ $summary['student_count'] }}"
                        hint="Total mahasiswa pada mata kuliah ini"
                    />
                    <x-stat-card
                        label="Sudah dinilai"
                        value="{{ $summary['graded_student_count'] }}"
                        hint="Mahasiswa dengan attempt bernilai"
                    />
                    <x-stat-card
                        label="Rata-rata nilai kelas"
                        value="{{ $summary['average_score'] !== null ? $summary['average_score'].'%' : '—' }}"
                        hint="Dihitung dari attempt yang sudah dinilai"
                    />
                    <x-stat-card
                        label="Mahasiswa berisiko"
                        value="{{ $summary['at_risk_student_count'] }}"
                        hint="Perlu perhatian atau latihan tambahan"
                        tone="{{ $summary['at_risk_student_count'] > 0 ? 'risk' : 'neutral' }}"
                    />
                </div>

                @if ($hasData)
                    <x-card>
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 class="text-lg font-extrabold text-lms-text">Peta capaian kompetensi</h2>
                                <p class="mt-1 text-sm text-lms-muted">
                                    Persentase jawaban benar setiap mahasiswa pada masing-masing kompetensi.
                                </p>
                            </div>

                            <ul class="flex flex-wrap items-center gap-3 text-[13px] font-semibold text-lms-muted" aria-label="Legenda status">
                                <li class="inline-flex items-center gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-chip bg-lms-accent"></span>
                                    {{ $masteredLabel }}
                                </li>
                                <li class="inline-flex items-center gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-chip bg-lms-warning-bar"></span>
                                    {{ $practiceLabel }}
                                </li>
                                <li class="inline-flex items-center gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-chip bg-lms-danger-ink"></span>
                                    {{ $notMasteredLabel }}
                                </li>
                                <li class="inline-flex items-center gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-chip bg-lms-neutral-soft"></span>
                                    Belum ada data
                                </li>
                            </ul>
                        </div>

                        <x-data-table label="Peta capaian kompetensi {{ $course->name }}" class="mt-4">
                            <table class="w-full min-w-[520px] border-collapse text-left">
                                <thead>
                                    <tr class="border-b border-lms-border">
                                        <th scope="col"
                                            class="sticky left-0 z-10 min-w-[180px] bg-lms-surface px-3 py-3 text-[13px] font-semibold text-lms-muted">
                                            Mahasiswa
                                        </th>
                                        @foreach ($analysisItem['competencies'] as $competency)
                                            <th scope="col"
                                                class="min-w-[120px] px-3 py-3 text-center text-[13px] font-semibold text-lms-muted">
                                                {{ $competency->name }}
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($analysisItem['students'] as $row)
                                        <tr class="border-b border-lms-border last:border-0">
                                            <th scope="row"
                                                class="sticky left-0 z-10 bg-lms-surface px-3 py-3 text-sm font-semibold text-lms-text">
                                                {{ $row['student']->name }}
                                            </th>
                                            @foreach ($analysisItem['competencies'] as $competency)
                                                @php
                                                    $cell = $row['cells']->get($competency->id);
                                                    $percentage = $cell['percentage'] ?? null;
                                                    $cellStatus = $cell['status'] ?? null;
                                                    $cellTone = match ($cellStatus) {
                                                        $masteredLabel => 'bg-lms-accent-soft text-lms-accent-ink',
                                                        $practiceLabel => 'bg-lms-warning-soft text-lms-warning-ink',
                                                        $notMasteredLabel => 'bg-lms-danger-soft text-lms-danger-ink',
                                                        default => 'bg-lms-neutral-soft text-lms-muted',
                                                    };
                                                @endphp
                                                <td class="px-3 py-3 text-center align-middle">
                                                    @if ($percentage === null)
                                                        <span class="inline-flex min-h-[44px] min-w-[96px] items-center justify-center rounded-control bg-lms-neutral-soft px-2 py-1.5 text-[11px] font-semibold text-lms-muted">
                                                            Belum ada data
                                                        </span>
                                                    @else
                                                        <span class="inline-flex min-h-[44px] min-w-[96px] flex-col items-center justify-center rounded-control px-2 py-1.5 {{ $cellTone }}">
                                                            <span class="text-sm font-extrabold">{{ $percentage }}%</span>
                                                            <span class="text-[11px] font-semibold">{{ $cellStatus }}</span>
                                                        </span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $analysisItem['competencies']->count() + 1 }}"
                                                class="px-3 py-6 text-center text-sm text-lms-muted">
                                                Belum ada mahasiswa terdaftar pada mata kuliah ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </x-data-table>
                    </x-card>

                    <div class="grid gap-5 [grid-template-columns:repeat(auto-fit,minmax(340px,1fr))]">
                        <x-card class="h-full">
                            <h2 class="text-lg font-extrabold text-lms-text">Kompetensi paling lemah</h2>
                            <p class="mt-1 text-sm text-lms-muted">
                                Diurutkan dari penguasaan terendah. Penanda menunjukkan target {{ (int) config('lms.mastery.mastered') }}%.
                            </p>

                            @if ($competencyMetrics->isEmpty())
                                <p class="mt-4 text-sm text-lms-muted">Belum ada data penilaian.</p>
                            @else
                                <div class="mt-4 space-y-4">
                                    @foreach ($competencyMetrics->take(5) as $metric)
                                        <x-progress-bar
                                            :value="$metric['percentage']"
                                            :label="$metric['competency']->name"
                                        />
                                    @endforeach
                                </div>
                            @endif
                        </x-card>

                        @if ($statusTotal > 0)
                            <x-chart-card
                                title="Sebaran status mahasiswa"
                                subtitle="Berdasarkan rata-rata nilai setiap mahasiswa."
                                config="analysis-status-{{ $course->id }}"
                                label="Grafik sebaran status mahasiswa {{ $course->name }}"
                            >
                                <x-slot name="summary">
                                    <ul class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                                        <li class="rounded-control bg-lms-accent-soft px-3 py-2">
                                            <p class="text-[11px] font-semibold text-lms-accent-ink">{{ $masteredLabel }}</p>
                                            <p class="text-lg font-extrabold text-lms-accent-ink">{{ $statusDistribution['mastered'] }}</p>
                                        </li>
                                        <li class="rounded-control bg-lms-warning-soft px-3 py-2">
                                            <p class="text-[11px] font-semibold text-lms-warning-ink">{{ $practiceLabel }}</p>
                                            <p class="text-lg font-extrabold text-lms-warning-ink">{{ $statusDistribution['practice'] }}</p>
                                        </li>
                                        <li class="rounded-control bg-lms-danger-soft px-3 py-2">
                                            <p class="text-[11px] font-semibold text-lms-danger-ink">{{ $notMasteredLabel }}</p>
                                            <p class="text-lg font-extrabold text-lms-danger-ink">{{ $statusDistribution['not_mastered'] }}</p>
                                        </li>
                                    </ul>
                                </x-slot>

                                <script type="application/json" id="analysis-status-{{ $course->id }}">@json($statusChart)</script>
                            </x-chart-card>
                        @else
                            <x-card class="h-full">
                                <h2 class="text-lg font-extrabold text-lms-text">Sebaran status mahasiswa</h2>
                                <p class="mt-4 text-sm text-lms-muted">Belum ada data penilaian.</p>
                            </x-card>
                        @endif
                    </div>

                    @if ($analysisItem['recommendations']->isNotEmpty())
                        <section class="space-y-3">
                            <div>
                                <h2 class="text-lg font-extrabold text-lms-text">Rekomendasi untuk pengajaran</h2>
                                <p class="mt-1 text-sm text-lms-muted">
                                    Kompetensi yang belum mencapai target beserta tindak lanjut yang dapat Anda lakukan.
                                </p>
                            </div>

                            <div class="space-y-3">
                                @foreach ($analysisItem['recommendations'] as $recommendation)
                                    <article class="rounded-card border border-lms-advice-border bg-lms-advice-bg p-[22px]">
                                        <p class="text-[15px] font-bold text-lms-text">{{ $recommendation['text'] }}</p>
                                        <p class="mt-1 text-[13px] text-lms-muted">
                                            Kompetensi {{ $recommendation['competency']->name }}.
                                            {{ $recommendation['affected_students'] }} dari {{ $recommendation['assessed_students'] }} mahasiswa belum mencapai target.
                                        </p>

                                        <div class="mt-4 flex flex-wrap gap-2">
                                            <a href="{{ route('courses.materials.index', $course) }}"
                                                class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white hover:bg-lms-accent-hover">
                                                Kelola materi
                                            </a>
                                            <a href="{{ route('courses.quizzes.index', $course) }}"
                                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-advice-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text hover:bg-lms-warning-soft">
                                                Kelola kuis
                                            </a>
                                            @if ($recommendation['remedial_quiz'])
                                                <a href="{{ route('courses.quizzes.questions.index', [$course, $recommendation['remedial_quiz']]) }}"
                                                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-advice-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text hover:bg-lms-warning-soft">
                                                    Kelola soal
                                                </a>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @else
                    <x-empty-state
                        title="Belum ada data penilaian"
                        description="Analisis akan tampil setelah mahasiswa mengerjakan kuis dan nilainya tersedia."
                    >
                        <x-slot name="action">
                            <a href="{{ route('courses.quizzes.index', $course) }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white hover:bg-lms-accent-hover">
                                Kelola Kuis
                            </a>
                        </x-slot>
                    </x-empty-state>
                @endif
            </section>
        @empty
            <x-empty-state
                title="Belum ada kelas untuk dianalisis"
                description="Tambahkan mata kuliah, kuis, dan hasil pengerjaan mahasiswa untuk melihat analisis kompetensi."
            >
                <x-slot name="action">
                    <a href="{{ route('courses.index') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white hover:bg-lms-accent-hover">
                        Kelola Mata Kuliah
                    </a>
                </x-slot>
            </x-empty-state>
        @endforelse

    </div>
</x-lecturer-dashboard-layout>
