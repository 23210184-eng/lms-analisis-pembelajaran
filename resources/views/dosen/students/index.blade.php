<x-lecturer-dashboard-layout>
    <div class="space-y-6">

        @php
            $masteredLabel = config('lms.status_labels.mastered');
            $practiceLabel = config('lms.status_labels.practice');
            $notMasteredLabel = config('lms.status_labels.not_mastered');
            $studentsWithScore = $studentRows->filter(fn (array $row) => $row['average_score'] !== null)->count();
        @endphp

        <x-page-header
            title="Mahasiswa"
            subtitle="{{ $course->name }}"
        >
            <x-slot name="actions">
                <a href="{{ route('courses.show', $course) }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                    Kembali ke Mata Kuliah
                </a>
                <a href="{{ route('dosen.analysis.index', ['course' => $course->id]) }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-lms-accent-hover focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                    Analisis Kelas
                </a>
            </x-slot>
        </x-page-header>

        <div class="grid gap-4 [grid-template-columns:repeat(auto-fit,minmax(200px,1fr))]">
            <x-stat-card label="Mahasiswa terdaftar" value="{{ $studentCount }}" />
            <x-stat-card label="Mahasiswa dengan nilai" value="{{ $studentsWithScore }}" />
            <x-stat-card label="Hasil pencarian" value="{{ $studentRows->count() }}" />
        </div>

        <x-card>
            <h2 class="text-lg font-extrabold text-lms-text">Filter</h2>

            <form method="GET" action="{{ route('courses.students.index', $course) }}"
                class="mt-4 grid items-end gap-4 [grid-template-columns:repeat(auto-fit,minmax(200px,1fr))]">
                <div class="space-y-1.5">
                    <label for="search" class="block text-[13px] font-semibold text-lms-text">
                        Cari mahasiswa
                    </label>
                    <input
                        id="search"
                        name="search"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Nama atau email mahasiswa"
                        class="block h-11 min-h-[44px] w-full rounded-control border border-[#CBD6D1] bg-lms-surface px-3 text-sm text-lms-text focus:border-lms-accent focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2"
                    >
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-lms-accent-hover focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                        Terapkan
                    </button>
                    <a href="{{ route('courses.students.index', $course) }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                        Reset
                    </a>
                </div>
            </form>
        </x-card>

        <x-card>
            <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-lms-text">Daftar mahasiswa</h2>
                    <p class="mt-1 text-sm text-lms-muted">
                        Rata-rata nilai hanya dihitung dari attempt yang sudah memiliki nilai.
                    </p>
                </div>
                <p class="text-[13px] font-semibold text-lms-muted">{{ $studentRows->count() }} mahasiswa</p>
            </div>

            @if ($studentRows->isEmpty())
                <x-empty-state
                    class="mt-4"
                    title="{{ $search !== '' ? 'Mahasiswa tidak ditemukan' : 'Belum ada mahasiswa terdaftar' }}"
                    description="{{ $search !== ''
                        ? 'Coba gunakan kata kunci nama atau email yang lain.'
                        : 'Mahasiswa yang mendaftar pada mata kuliah ini akan muncul di sini.' }}"
                >
                    @if ($search !== '')
                        <x-slot name="action">
                            <a href="{{ route('courses.students.index', $course) }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border px-4 py-2 text-sm font-semibold text-lms-text hover:bg-lms-bg">
                                Reset pencarian
                            </a>
                        </x-slot>
                    @endif
                </x-empty-state>
            @else
                <x-data-table label="Daftar mahasiswa {{ $course->name }}" class="mt-4">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <caption class="sr-only">
                            Daftar mahasiswa beserta rata-rata nilai, jumlah kuis, status kemampuan, dan tautan detail.
                        </caption>
                        <thead>
                            <tr class="border-b border-lms-border">
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Mahasiswa</th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-semibold text-lms-muted">Rata-rata</th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-semibold text-lms-muted">Kuis dikerjakan</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Status kemampuan</th>
                                <th scope="col" class="px-3 py-3 text-right text-xs font-semibold text-lms-muted">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($studentRows as $row)
                                <tr class="border-b border-[#EEF2F0] last:border-0">
                                    <td class="px-3 py-3 align-top text-sm">
                                        <p class="font-semibold text-lms-text">{{ $row['student']->name }}</p>
                                        <p class="text-[13px] text-lms-muted">{{ $row['student']->email }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 text-center align-top text-sm font-semibold text-lms-text">
                                        {{ $row['average_score'] !== null ? $row['average_score'] : '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 text-center align-top text-sm text-lms-text">
                                        {{ $row['attempt_count'] }}
                                    </td>
                                    <td class="px-3 py-3 align-top text-sm">
                                        @if ($row['competency_count'] === 0)
                                            <span class="text-[13px] text-lms-muted">Belum ada data</span>
                                        @else
                                            <div class="flex flex-wrap gap-1.5">
                                                <x-status-tag
                                                    variant="good"
                                                    :label="$masteredLabel.' '.$row['mastered_count']"
                                                />
                                                <x-status-tag
                                                    variant="warning"
                                                    :label="$practiceLabel.' '.$row['practice_count']"
                                                />
                                                <x-status-tag
                                                    variant="risk"
                                                    :label="$notMasteredLabel.' '.$row['not_mastered_count']"
                                                />
                                            </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 text-right align-top text-sm">
                                        <a href="{{ route('courses.students.show', [$course, $row['student']]) }}"
                                            aria-label="Lihat detail {{ $row['student']->name }} pada {{ $course->name }}"
                                            class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border px-3 py-2 text-[13px] font-semibold text-lms-accent-ink transition-colors hover:bg-lms-accent-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                            Lihat detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-data-table>
            @endif
        </x-card>

    </div>
</x-lecturer-dashboard-layout>
