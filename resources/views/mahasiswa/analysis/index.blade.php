<x-student-dashboard-layout>
    @php
        $competencyItems = $analysis->flatMap(fn (array $courseData) => $courseData['competencies'])->sortBy('percentage')->values();
        $strongestCompetency = $competencyItems->sortByDesc('percentage')->first();
        $weakestCompetency = $competencyItems->first();
    @endphp
    <div class="mx-auto max-w-[1400px] space-y-5">
        <x-page-header title="Analisis Belajar" subtitle="Pantau tren nilai dan capaian kompetensi kamu.">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('mahasiswa.analysis').'#rekomendasi'">Rekomendasi</x-button>
                <x-button variant="secondary" :href="route('mahasiswa.progress')">Lihat capaian per kompetensi</x-button>
            </x-slot>
        </x-page-header>

        <section aria-label="Ringkasan analisis" class="rounded-card border border-[#B5DDD3] bg-lms-accent-soft p-[22px]">
            @if ($strongestCompetency && $weakestCompetency)
                <p class="text-sm text-lms-accent-ink">Kompetensi terkuat: <strong>{{ $strongestCompetency['competency']->name }} ({{ $strongestCompetency['percentage'] }}%)</strong>. Kompetensi terlemah: <strong>{{ $weakestCompetency['competency']->name }} ({{ $weakestCompetency['percentage'] }}%)</strong>.</p>
            @else
                <p class="text-sm text-lms-accent-ink">Belum ada data untuk menentukan kompetensi terkuat dan terlemah.</p>
            @endif
        </section>

        <div class="grid grid-cols-[repeat(auto-fit,minmax(340px,1fr))] gap-4">
            <x-card>
                <h2 class="text-lg font-extrabold text-lms-text">Tren nilai</h2>
                @forelse ($attemptTrend as $courseTrend)
                    @php
                        $scoredAttempts = $courseTrend['attempts']->filter(fn ($attempt) => $attempt['score'] !== null)->values();
                        $chartId = 'score-trend-'.$loop->index;
                        $chartConfigId = $chartId.'-config';
                        $chartConfig = [
                            'type' => 'line',
                            'data' => [
                                'labels' => $scoredAttempts->map(fn ($attempt) => $attempt['created_at']?->format('d-m-Y'))->all(),
                                'datasets' => [[
                                    'label' => 'Nilai',
                                    'data' => $scoredAttempts->pluck('score')->all(),
                                    'borderColor' => '#0F6B5E',
                                    'backgroundColor' => '#DDF1EC',
                                    'tension' => 0.3,
                                ]],
                            ],
                            'options' => [
                                'responsive' => true,
                                'maintainAspectRatio' => false,
                                'scales' => ['y' => ['min' => 0, 'max' => 100]],
                            ],
                        ];
                    @endphp
                    <div class="mt-4 border-t border-lms-border pt-4">
                        <h3 class="text-sm font-bold text-lms-text">{{ $courseTrend['course']->name }}</h3>
                        <div class="mt-2 grid grid-cols-3 gap-2 text-[13px]">
                            <p>Terbaru: <strong>{{ $courseTrend['nilai_terbaru'] !== null ? $courseTrend['nilai_terbaru'].'%' : 'Belum ada data' }}</strong></p>
                            <p>Tertinggi: <strong>{{ $courseTrend['nilai_tertinggi'] !== null ? $courseTrend['nilai_tertinggi'].'%' : 'Belum ada data' }}</strong></p>
                            <p>Selisih: <strong>{{ $courseTrend['selisih_terhadap_sebelumnya'] !== null ? $courseTrend['selisih_terhadap_sebelumnya'].'%' : 'Belum ada data' }}</strong></p>
                        </div>
                        @if ($scoredAttempts->count() >= 2)
                            <div class="mt-4 h-56">
                                <canvas id="{{ $chartId }}" data-chart="{{ $chartConfigId }}" role="img" aria-label="Tren nilai {{ $courseTrend['course']->name }}"></canvas>
                            </div>
                            <script type="application/json" id="{{ $chartConfigId }}">@json($chartConfig)</script>
                        @else
                            <p class="mt-3 text-[13px] text-lms-muted">Belum cukup data untuk menampilkan tren.</p>
                        @endif
                    </div>
                @empty
                    <p class="mt-3 text-[13px] text-lms-muted">Belum ada data percobaan.</p>
                @endforelse
            </x-card>

            <x-card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div><h2 class="text-lg font-extrabold text-lms-text">Capaian per kompetensi</h2><p class="mt-1 text-[13px] text-lms-muted">Diurutkan dari yang paling perlu ditingkatkan.</p></div>
                    <x-button variant="secondary" :href="route('mahasiswa.progress')">Lihat capaian per kompetensi</x-button>
                </div>
                <div class="mt-4 space-y-4">
                    @forelse ($competencyItems as $item)
                        @php
                            $statusVariant = match ($item['status']) {
                                config('lms.status_labels.mastered') => 'good',
                                config('lms.status_labels.practice') => 'warning',
                                default => 'risk',
                            };
                            $barWidth = max(0, min(100, $item['percentage']));
                        @endphp
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div><p class="text-sm font-semibold text-lms-text">{{ $item['competency']->name }}</p><p class="text-[13px] text-lms-muted">{{ $item['course']?->name }}</p></div>
                                <div class="flex items-center gap-2"><span class="text-[13px] font-semibold text-lms-text">{{ $item['percentage'] }}%</span><x-status-tag :variant="$statusVariant" :label="$item['status']" /></div>
                            </div>
                            <div class="relative mt-2 h-[10px] overflow-hidden rounded-[6px] bg-lms-neutral-soft" role="progressbar" aria-valuenow="{{ $item['percentage'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Penguasaan {{ $item['competency']->name }}">
                                <span class="absolute inset-y-0 z-10 border-l-2 border-dashed border-lms-warning-bar" style="left: 80%" aria-hidden="true"></span>
                                <span class="block h-full rounded-[6px] bg-lms-accent" style="width: {{ $barWidth }}%"></span>
                            </div>
                        </div>
                    @empty
                        <div class="space-y-3">
                            <p class="text-[13px] text-lms-muted">Belum ada data jawaban kuis untuk mata kuliah ini.</p>
                            <x-empty-state title="Belum ada data capaian" description="Kerjakan kuis yang sudah dinilai untuk melihat capaian kompetensimu." />
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>

        <x-card>
            <h2 class="text-lg font-extrabold text-lms-text">Performa per kuis</h2>
            @if ($quizPerformance->isNotEmpty())
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[600px] text-left text-sm">
                        <thead><tr class="border-b border-lms-border text-[13px] text-lms-muted"><th class="px-3 py-3">Kuis</th><th class="px-3 py-3">Nilai terbaik</th><th class="px-3 py-3">Nilai terbaru</th><th class="px-3 py-3">Jumlah percobaan</th></tr></thead>
                        <tbody>
                            @foreach ($quizPerformance as $performance)
                                <tr class="border-b border-lms-border last:border-0">
                                    <th scope="row" class="px-3 py-3 font-semibold text-lms-text">{{ $performance['quiz']->title }}</th>
                                    <td class="px-3 py-3">{{ $performance['nilai_terbaik'] !== null ? $performance['nilai_terbaik'].'%' : 'Belum dinilai' }}</td>
                                    <td class="px-3 py-3">{{ $performance['nilai_terbaru'] !== null ? $performance['nilai_terbaru'].'%' : 'Belum dinilai' }}</td>
                                    <td class="px-3 py-3">{{ $performance['jumlah_percobaan'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="mt-3 text-[13px] text-lms-muted">Belum ada performa kuis.</p>
            @endif
        </x-card>

        <section id="rekomendasi" class="scroll-mt-24 space-y-4">
            <x-page-header title="Rekomendasi" subtitle="Materi dan kuis remedial berdasarkan kompetensi yang perlu ditingkatkan." />
            @php
                $recommendationItems = $competencyItems->filter(
                    fn (array $item) => $item['status'] !== config('lms.status_labels.mastered')
                );
            @endphp
            @forelse ($recommendationItems as $item)
                @php
                    $reason = $recommendationReasons->first(fn ($entry) => $entry['competency']->is($item['competency']));
                    $statusVariant = $item['status'] === config('lms.status_labels.practice') ? 'warning' : 'risk';
                @endphp
                <article class="rounded-card border border-lms-border bg-white p-[22px]">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div><x-status-tag variant="neutral" label="Rekomendasi Materi" /><h3 class="mt-2 text-[15px] font-bold text-lms-text">{{ $item['competency']->name }}</h3><p class="mt-1 text-[13px] text-lms-muted">{{ $item['course']?->name }}</p></div>
                        <x-status-tag :variant="$statusVariant" :label="$item['status']" />
                    </div>
                    @if ($reason)<p class="mt-3 text-[13px] text-lms-muted">Kenapa ini muncul: {{ $reason['text'] }}</p>@endif
                    <div class="mt-4 flex flex-wrap gap-3">
                        @forelse ($item['recommended_materials'] as $material)
                            <div class="rounded-control border border-lms-border p-4"><p class="text-[15px] font-bold text-lms-text">{{ $material->title }}</p><a class="mt-2 inline-flex min-h-[44px] items-center text-sm font-semibold text-lms-accent-ink" href="{{ route('mahasiswa.materials.show', $material) }}">Mulai</a></div>
                        @empty
                            <p class="text-[13px] text-lms-muted">Belum ada materi rekomendasi untuk kompetensi ini.</p>
                        @endforelse
                        @if ($item['remedial_quiz'])
                            <div class="rounded-control border border-lms-border p-4"><p class="text-[15px] font-bold text-lms-text">{{ $item['remedial_quiz']->title }}</p><a class="mt-2 inline-flex min-h-[44px] items-center text-sm font-semibold text-lms-accent-ink" href="{{ route('mahasiswa.quizzes.take', $item['remedial_quiz']) }}">Kerjakan kuis remedial</a></div>
                        @endif
                    </div>
                </article>
            @empty
                <x-empty-state title="Belum ada rekomendasi" description="Rekomendasi materi dan kuis akan muncul setelah ada hasil kuis yang dinilai." />
            @endforelse
        </section>
        <a class="inline-flex min-h-[44px] items-center text-sm font-semibold text-lms-accent-ink" href="{{ route('mahasiswa.progress') }}">Lihat capaian per kompetensi</a>
    </div>
</x-student-dashboard-layout>
