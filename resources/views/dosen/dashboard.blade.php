<x-lecturer-dashboard-layout :nav-course="$navCourse">
    @php
        $summary = $dashboard['summary'];
        $masteredLabel = config('lms.status_labels.mastered');
        $practiceLabel = config('lms.status_labels.practice');
        $notMasteredLabel = config('lms.status_labels.not_mastered');

        $statusChartConfig = [
            'type' => 'doughnut',
            'data' => [
                'labels' => [$masteredLabel, $practiceLabel, $notMasteredLabel],
                'datasets' => [[
                    'data' => [
                        $dashboard['status_distribution']['mastered'],
                        $dashboard['status_distribution']['practice'],
                        $dashboard['status_distribution']['not_mastered'],
                    ],
                    'backgroundColor' => ['#0F6B5E', '#D69E2E', '#C2412D'],
                    'borderColor' => '#FFFFFF',
                    'borderWidth' => 3,
                ]],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'cutout' => '62%',
                'plugins' => [
                    'legend' => [
                        'position' => 'bottom',
                        'labels' => [
                            'usePointStyle' => true,
                            'boxWidth' => 8,
                            'color' => '#52625C',
                            'font' => ['family' => 'Plus Jakarta Sans'],
                        ],
                    ],
                ],
            ],
        ];

        $studentHint = $selectedCourse
            ? 'Mahasiswa yang terdaftar pada mata kuliah ini.'
            : 'Mahasiswa yang terdaftar pada semua mata kuliah Anda.';
        $averageHint = $summary['graded_attempt_count'] > 0
            ? 'Dari '.$summary['graded_attempt_count'].' percobaan yang sudah dinilai.'
            : 'Belum ada percobaan kuis yang dinilai.';

        $attemptTrend = $dashboard['attempt_trend'];
        $trendChartConfig = [
            'type' => 'bar',
            'data' => [
                'labels' => $attemptTrend->pluck('label')->all(),
                'datasets' => [[
                    'label' => 'Percobaan kuis',
                    'data' => $attemptTrend->pluck('count')->all(),
                    'backgroundColor' => '#0F6B5E',
                    'borderRadius' => 6,
                    'maxBarThickness' => 28,
                ]],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'legend' => ['display' => false],
                ],
                'scales' => [
                    'x' => [
                        'grid' => ['display' => false],
                        'ticks' => ['color' => '#52625C', 'font' => ['family' => 'Plus Jakarta Sans']],
                    ],
                    'y' => [
                        'beginAtZero' => true,
                        'ticks' => [
                            'precision' => 0,
                            'color' => '#52625C',
                            'font' => ['family' => 'Plus Jakarta Sans'],
                        ],
                        'grid' => ['color' => '#EDF1EF'],
                    ],
                ],
            ],
        ];
    @endphp

    <div class="mx-auto max-w-[1400px] space-y-6">
        <header class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#0F6B5E]">
                    Ringkasan Pengajaran
                </p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#14231F] sm:text-3xl">
                    Dashboard Dosen
                </h1>
                <p class="mt-1 max-w-2xl text-sm text-[#52625C]">
                    Selamat datang, {{ Auth::user()->name }}.
                </p>
            </div>

            @if ($selectedCourse)
                <x-status-tag variant="good" :label="'Mata kuliah: '.$selectedCourse->code" />
            @else
                <x-status-tag variant="neutral" label="Semua mata kuliah" />
            @endif
        </header>

        @if ($courses->isEmpty())
            <section aria-labelledby="courses-heading" class="space-y-3">
                <div>
                    <h2 id="courses-heading" class="text-lg font-semibold text-[#14231F]">
                        Mata Kuliah yang Saya Ampu
                    </h2>
                    <p class="mt-1 text-sm text-[#52625C]">
                        Daftar mata kuliah yang Anda ampu.
                    </p>
                </div>

                <x-empty-state
                    title="Belum ada mata kuliah"
                    description="Anda belum memiliki mata kuliah yang diampu." />
            </section>
        @else
            <x-card>
                <form method="GET" action="{{ route('dosen.dashboard') }}"
                    class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="w-full sm:max-w-md">
                        <label for="course" class="block text-sm font-semibold text-[#14231F]">
                            Mata kuliah
                        </label>
                        <select id="course" name="course"
                            class="mt-2 block min-h-[44px] w-full rounded-xl border border-[#DDE5E1] bg-white px-3 py-2.5 text-sm text-[#14231F] shadow-sm focus:border-[#0F6B5E] focus:outline-none focus:ring-2 focus:ring-[#0F6B5E]/20">
                            <option value="">Semua mata kuliah</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected($selectedCourse?->id === $course->id)>
                                    {{ $course->code }} &mdash; {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <x-button type="submit">Terapkan</x-button>

                        @if ($selectedCourse)
                            <x-button variant="secondary" :href="route('dosen.dashboard')">
                                Tampilkan semua
                            </x-button>
                        @endif
                    </div>
                </form>

                <div class="mt-4 flex flex-wrap gap-2 border-t border-[#DDE5E1] pt-4 text-xs font-medium text-[#52625C]">
                    <span class="rounded-full bg-[#F4F6F5] px-3 py-1.5">
                        <strong class="text-[#14231F]">{{ $summary['student_count'] }}</strong> Mahasiswa terdaftar
                    </span>
                    <span class="rounded-full bg-[#F4F6F5] px-3 py-1.5">
                        <strong class="text-[#14231F]">{{ $summary['material_count'] }}</strong> Materi
                    </span>
                    <span class="rounded-full bg-[#F4F6F5] px-3 py-1.5">
                        <strong class="text-[#14231F]">{{ $summary['quiz_count'] }}</strong> Kuis
                    </span>
                </div>
            </x-card>

            <section aria-label="Ringkasan kelas" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-stat-card
                    label="Mahasiswa Terdaftar"
                    :value="$summary['student_count']"
                    :hint="$studentHint" />

                <x-stat-card
                    label="Rata-rata Skor"
                    :value="$summary['average_score'] !== null ? $summary['average_score'] : '—'"
                    :hint="$averageHint" />

                <x-stat-card
                    label="Mahasiswa Berisiko"
                    :value="$summary['at_risk_student_count']"
                    :tone="$summary['at_risk_student_count'] > 0 ? 'risk' : 'teal'"
                    hint="Risiko tinggi dan waspada berdasarkan aturan analisis." />

                <x-stat-card
                    label="Attempt Belum Dinilai"
                    :value="$summary['ungraded_attempt_count']"
                    :tone="$summary['ungraded_attempt_count'] > 0 ? 'warning' : 'neutral'"
                    hint="Percobaan kuis yang masih menunggu penilaian." />
            </section>

            <div class="grid gap-6 xl:grid-cols-2">
                <x-card padding="p-0" class="h-full">
                    <div class="border-b border-[#DDE5E1] px-5 py-4">
                        <h2 class="text-lg font-semibold text-[#14231F]">Mahasiswa yang perlu perhatian</h2>
                        <p class="mt-0.5 text-sm text-[#52625C]">
                            Tiga mahasiswa dengan prioritas tindak lanjut tertinggi.
                        </p>
                    </div>

                    <div class="divide-y divide-[#EDF1EF]">
                        @forelse ($dashboard['attention_students'] as $row)
                            @php
                                $riskVariant = match ($row['risk_level']) {
                                    'risiko_tinggi' => 'risk',
                                    'waspada' => 'warning',
                                    default => 'good',
                                };
                            @endphp

                            <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="truncate text-sm font-semibold text-[#14231F]">
                                            {{ $row['student']->name }}
                                        </h3>
                                        <x-status-tag :variant="$riskVariant" :label="$row['risk_label']" />
                                    </div>
                                    <p class="mt-1 text-xs text-[#52625C]">
                                        {{ $row['course']?->name ?? 'Mata kuliah tidak ditemukan' }}
                                        @if ($row['average_score'] !== null)
                                            &middot; Rata-rata skor {{ $row['average_score'] }}
                                        @endif
                                    </p>
                                    <p class="mt-2 text-sm text-[#52625C]">{{ $row['reason'] }}</p>
                                </div>

                                @if ($row['course'])
                                    <x-button variant="secondary" class="shrink-0"
                                        :href="route('courses.students.show', [$row['course'], $row['student']], false)">
                                        Lihat detail
                                    </x-button>
                                @endif
                            </div>
                        @empty
                            <div class="p-5">
                                <x-empty-state
                                    title="Tidak ada mahasiswa yang membutuhkan perhatian"
                                    description="Semua mahasiswa yang sudah dinilai berada pada ambang aman." />
                            </div>
                        @endforelse
                    </div>
                </x-card>

                <x-card padding="p-0" class="h-full">
                    <div class="border-b border-[#DDE5E1] px-5 py-4">
                        <h2 class="text-lg font-semibold text-[#14231F]">Kompetensi Paling Lemah</h2>
                        <p class="mt-0.5 text-sm text-[#52625C]">
                            Diurutkan dari penguasaan kelas terendah. Garis penanda menunjukkan target {{ config('lms.mastery.mastered') }}%.
                        </p>
                    </div>

                    <div class="space-y-3 p-5">
                        @forelse ($dashboard['weakest_competencies'] as $item)
                            @php
                                $competencyVariant = match ($item['status']) {
                                    $masteredLabel => 'good',
                                    $practiceLabel => 'warning',
                                    default => 'risk',
                                };
                            @endphp

                            <div class="rounded-xl border border-[#DDE5E1] p-4">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold text-[#14231F]">{{ $item['competency']->name }}</h3>
                                        <p class="mt-0.5 text-xs text-[#52625C]">
                                            {{ $item['course']?->name ?? 'Mata kuliah tidak ditemukan' }}
                                        </p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <x-status-tag :variant="$competencyVariant" :label="$item['status']" />
                                        <span class="text-sm font-bold text-[#14231F]">{{ $item['percentage'] }}%</span>
                                    </div>
                                </div>

                                <x-progress-bar class="mt-3"
                                    :value="$item['percentage']"
                                    label="Penguasaan kelas" />

                                <p class="mt-2 text-xs text-[#52625C]">
                                    Jawaban benar {{ $item['correct_count'] }} dari {{ $item['total_questions'] }} soal.
                                    {{ $item['assessed_students'] }} mahasiswa sudah dinilai.
                                </p>
                            </div>
                        @empty
                            <x-empty-state
                                title="Belum ada data kompetensi"
                                description="Data kompetensi akan muncul setelah mahasiswa mengerjakan kuis yang sudah dinilai." />
                        @endforelse
                    </div>
                </x-card>
            </div>

            <div class="grid gap-6 xl:grid-cols-2">
                <x-card padding="p-0" class="h-full">
                    <div class="border-b border-[#DDE5E1] px-5 py-4">
                        <h2 class="text-lg font-semibold text-[#14231F]">Rekomendasi untuk pengajaran</h2>
                        <p class="mt-0.5 text-sm text-[#52625C]">
                            Prioritas kompetensi yang perlu diperkuat di kelas.
                        </p>
                    </div>

                    <div class="space-y-3 p-5">
                        @forelse ($dashboard['recommendations'] as $recommendation)
                            <div class="rounded-xl bg-[#F4F6F5] p-4">
                                <p class="text-sm font-medium text-[#14231F]">{{ $recommendation['text'] }}</p>
                                <p class="mt-1 text-xs text-[#52625C]">
                                    {{ $recommendation['course']?->name ?? 'Mata kuliah tidak ditemukan' }}
                                </p>
                            </div>
                        @empty
                            <x-empty-state
                                title="Belum ada rekomendasi pengajaran"
                                description="Kerjakan penilaian kuis terlebih dahulu agar kompetensi yang perlu diperkuat dapat diidentifikasi." />
                        @endforelse
                    </div>
                </x-card>

                <x-card padding="p-0" class="h-full">
                    <div class="border-b border-[#DDE5E1] px-5 py-4">
                        <h2 class="text-lg font-semibold text-[#14231F]">Sebaran status mahasiswa</h2>
                        <p class="mt-0.5 text-sm text-[#52625C]">
                            Berdasarkan rata-rata nilai mahasiswa yang sudah dinilai.
                        </p>
                    </div>

                    <div class="p-5">
                        @if ($summary['assessed_student_count'] > 0)
                            <div class="h-64">
                                <canvas data-chart="student-status-chart-data" aria-label="Grafik sebaran status mahasiswa" role="img"></canvas>
                            </div>
                            <script type="application/json" id="student-status-chart-data">{!! json_encode($statusChartConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
                        @else
                            <x-empty-state
                                title="Belum ada nilai untuk dihitung"
                                description="Sebaran status akan muncul setelah ada percobaan kuis yang dinilai." />
                        @endif
                    </div>
                </x-card>
            </div>

            <x-card padding="p-0">
                <div class="border-b border-[#DDE5E1] px-5 py-4">
                    <h2 class="text-lg font-semibold text-[#14231F]">Tren percobaan kuis</h2>
                    <p class="mt-0.5 text-sm text-[#52625C]">
                        Jumlah percobaan kuis dalam 14 hari terakhir berdasarkan tanggal percobaan.
                    </p>
                </div>

                <div class="p-5">
                    @if ($attemptTrend->sum('count') > 0)
                        <div class="h-64">
                            <canvas data-chart="attempt-trend-chart-data" aria-label="Grafik tren percobaan kuis" role="img"></canvas>
                        </div>
                        <script type="application/json" id="attempt-trend-chart-data">{!! json_encode($trendChartConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
                    @else
                        <x-empty-state
                            title="Belum ada percobaan kuis"
                            description="Tren akan muncul setelah mahasiswa mengerjakan kuis." />
                    @endif
                </div>
            </x-card>

            <section aria-labelledby="courses-heading" class="space-y-3">
                <div>
                    <h2 id="courses-heading" class="text-lg font-semibold text-[#14231F]">
                        Mata Kuliah yang Saya Ampu
                    </h2>
                    <p class="mt-1 text-sm text-[#52625C]">
                        Daftar mata kuliah yang Anda ampu.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($courses as $course)
                        <x-card class="h-full" padding="flex h-full flex-col p-5">
                            <div class="min-w-0">
                                <span class="inline-flex rounded-md bg-[#F4F6F5] px-2.5 py-1 text-sm font-medium text-[#52625C]">
                                    {{ $course->code }}
                                </span>
                                <h3 class="mt-3 text-lg font-semibold leading-snug text-[#14231F]">
                                    {{ $course->name }}
                                </h3>
                            </div>

                            <dl class="mt-4 grid grid-cols-3 gap-2 border-t border-[#EDF1EF] pt-4 text-center">
                                <div>
                                    <dt class="text-sm text-[#52625C]">Mahasiswa</dt>
                                    <dd class="mt-1 text-xl font-semibold text-[#14231F]">{{ $course->enrollments_count }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-[#52625C]">Materi</dt>
                                    <dd class="mt-1 text-xl font-semibold text-[#14231F]">{{ $course->materials_count }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-[#52625C]">Kuis</dt>
                                    <dd class="mt-1 text-xl font-semibold text-[#14231F]">{{ $course->quizzes_count }}</dd>
                                </div>
                            </dl>

                            <div class="mt-auto pt-5">
                                <x-button :href="route('courses.show', $course)" class="w-full">
                                    Buka Mata Kuliah
                                </x-button>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-lecturer-dashboard-layout>
