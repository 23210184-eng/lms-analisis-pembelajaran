<x-lecturer-dashboard-layout>
    <div class="space-y-6">

        @php
            $exportFilters = collect(request()->only(['course', 'quiz', 'q']))
                ->filter(fn ($value) => $value !== null && $value !== '')
                ->all();
            $courseNames = $courses->keyBy('id');
            $quizOptions = $quizzes
                ->mapWithKeys(function ($quiz) use ($selectedCourse, $courseNames) {
                    $label = $quiz->title;

                    if (! $selectedCourse) {
                        $courseName = $courseNames->get($quiz->course_id);

                        if ($courseName) {
                            $label .= ' ('.$courseName.')';
                        }
                    }

                    return [$quiz->id => $label];
                })
                ->all();
        @endphp

        <x-page-header
            title="Nilai"
            subtitle="{{ $selectedCourse
                ? 'Menampilkan rekap nilai untuk '.$selectedCourse->name.' ('.$selectedCourse->code.').'
                : 'Menampilkan rekap nilai dari seluruh mata kuliah yang Anda ampu.' }}"
        >
            <x-slot name="actions">
                <a href="{{ route('dosen.grades.export', $exportFilters) }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                    Ekspor CSV
                </a>
            </x-slot>
        </x-page-header>

        @if ($courses->isEmpty())
            <x-empty-state
                title="Belum ada mata kuliah"
                description="Tambahkan mata kuliah dan kuis terlebih dahulu untuk melihat rekap nilai mahasiswa."
            >
                <x-slot name="action">
                    <a href="{{ route('courses.index') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white hover:bg-lms-accent-hover">
                        Kelola Mata Kuliah
                    </a>
                </x-slot>
            </x-empty-state>
        @else
            <x-card>
                <h2 class="text-lg font-extrabold text-lms-text">Filter</h2>

                <form method="GET" action="{{ route('dosen.grades.index') }}"
                    class="mt-4 grid items-end gap-4 [grid-template-columns:repeat(auto-fit,minmax(200px,1fr))]">
                    <x-select-field
                        label="Mata kuliah"
                        name="course"
                        :value="$selectedCourse?->id"
                        :options="$courses->pluck('name', 'id')->all()"
                        placeholder="Semua mata kuliah"
                    />

                    <x-select-field
                        label="Kuis"
                        name="quiz"
                        :value="$selectedQuiz?->id"
                        :options="$quizOptions"
                        placeholder="Semua kuis"
                    />

                    <div class="space-y-1.5">
                        <label for="search" class="block text-[13px] font-semibold text-lms-text">
                            Nama mahasiswa
                        </label>
                        <input
                            id="search"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            placeholder="Cari nama mahasiswa"
                            class="block h-11 min-h-[44px] w-full rounded-control border border-[#CBD6D1] bg-lms-surface px-3 text-sm text-lms-text focus:border-lms-accent focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2"
                        >
                    </div>

                    <div>
                        <button type="submit"
                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-lms-accent-hover focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2 sm:w-auto">
                            Terapkan
                        </button>
                    </div>
                </form>
            </x-card>

            <div class="grid gap-4 [grid-template-columns:repeat(auto-fit,minmax(170px,1fr))]">
                <x-stat-card label="Jumlah attempt" value="{{ $summary['attempt_count'] }}" />
                <x-stat-card label="Sudah dinilai" value="{{ $summary['graded_attempt_count'] }}" />
                <x-stat-card label="Belum dinilai" value="{{ $summary['ungraded_attempt_count'] }}" />
                <x-stat-card
                    label="Rata-rata"
                    value="{{ $summary['average_score'] !== null ? $summary['average_score'] : '—' }}"
                />
                <x-stat-card
                    label="Tertinggi"
                    value="{{ $summary['highest_score'] !== null ? $summary['highest_score'] : '—' }}"
                />
                <x-stat-card
                    label="Terendah"
                    value="{{ $summary['lowest_score'] !== null ? $summary['lowest_score'] : '—' }}"
                />
            </div>

            <x-card>
                <h2 class="text-lg font-extrabold text-lms-text">Rekap nilai</h2>

                @if ($attempts->isEmpty())
                    <x-empty-state
                        class="mt-4"
                        title="Belum ada hasil kuis"
                        description="Tidak ada attempt yang cocok dengan filter aktif. Ubah filter atau tunggu mahasiswa mengerjakan kuis."
                    >
                        <x-slot name="action">
                            <a href="{{ route('dosen.grades.index') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border px-4 py-2 text-sm font-semibold text-lms-text hover:bg-lms-bg">
                                Reset filter
                            </a>
                        </x-slot>
                    </x-empty-state>
                @else
                    <x-data-table label="Rekap nilai mahasiswa" class="mt-4">
                        <table class="w-full min-w-[560px] border-collapse text-left">
                            <caption class="sr-only">
                                Daftar attempt kuis mahasiswa beserta nilai dan status penguasaan.
                            </caption>
                            <thead>
                                <tr class="border-b border-lms-border">
                                    <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Mahasiswa</th>
                                    <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Mata kuliah</th>
                                    <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Kuis</th>
                                    <th scope="col" class="px-3 py-3 text-center text-xs font-semibold text-lms-muted">Nilai</th>
                                    <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Tanggal</th>
                                    <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($attempts as $attempt)
                                    @php
                                        $attemptCourse = $courseNames->get($attempt->quiz?->course_id);
                                        $statusLabel = $attempt->status;
                                        $statusVariant = match ($statusLabel) {
                                            config('lms.status_labels.mastered') => 'good',
                                            config('lms.status_labels.practice') => 'warning',
                                            config('lms.status_labels.not_mastered') => 'risk',
                                            default => 'neutral',
                                        };
                                    @endphp
                                    <tr class="border-b border-[#EEF2F0] last:border-0">
                                        <td class="px-3 py-3 align-top text-sm">
                                            <p class="font-semibold text-lms-text">{{ $attempt->student?->name ?? 'Mahasiswa tidak ditemukan' }}</p>
                                            @if ($attempt->student?->email)
                                                <p class="text-[13px] text-lms-muted">{{ $attempt->student->email }}</p>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 align-top text-sm text-lms-text">
                                            {{ $attemptCourse?->name ?? 'Mata kuliah tidak ditemukan' }}
                                        </td>
                                        <td class="px-3 py-3 align-top text-sm text-lms-text">
                                            {{ $attempt->quiz?->title ?? 'Kuis tidak ditemukan' }}
                                        </td>
                                        <td class="px-3 py-3 text-center align-top text-sm font-semibold text-lms-text">
                                            {{ $attempt->score ?? '—' }}
                                        </td>
                                        <td class="px-3 py-3 align-top text-sm text-lms-muted">
                                            {{ $attempt->created_at?->format('d-m-Y H:i') ?? '—' }}
                                        </td>
                                        <td class="px-3 py-3 align-top text-sm">
                                            <x-status-tag :variant="$statusVariant" :label="$statusLabel" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </x-data-table>

                    <div class="mt-4">
                        {{ $attempts->links() }}
                    </div>
                @endif
            </x-card>

            <x-card>
                <h2 class="text-lg font-extrabold text-lms-text">Soal paling sering dijawab salah</h2>
                <p class="mt-1 text-sm text-lms-muted">5 teratas sesuai filter aktif.</p>

                @if ($wrongQuestions->isEmpty())
                    <p class="mt-4 text-sm text-lms-muted">Belum ada soal yang dijawab salah pada filter ini.</p>
                @else
                    <ul class="mt-4 divide-y divide-[#EEF2F0]">
                        @foreach ($wrongQuestions as $wrongQuestion)
                            <li class="flex flex-col gap-2 py-3 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-lms-text">{{ $wrongQuestion->question }}</p>
                                    <p class="mt-1 text-[13px] text-lms-muted">
                                        {{ $wrongQuestion->course_name }} &middot; {{ $wrongQuestion->quiz_title }}
                                    </p>
                                </div>
                                <x-status-tag variant="risk" :label="$wrongQuestion->wrong_count.' jawaban salah'" class="shrink-0" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        @endif

    </div>
</x-lecturer-dashboard-layout>
