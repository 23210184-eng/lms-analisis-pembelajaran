<x-lecturer-dashboard-layout>
    <div class="space-y-6">

        @php
            $hasFilter = $search !== '' || $selectedCourse !== null || $status !== null;
        @endphp

        <x-page-header
            title="Mahasiswa"
            subtitle="Daftar mahasiswa pada mata kuliah yang Anda ampu, diurutkan dari risiko belajar tertinggi."
        />

        <x-card>
            <h2 class="text-lg font-extrabold text-lms-text">Filter</h2>

            <form method="GET" action="{{ route('dosen.students.index') }}"
                class="mt-4 grid items-end gap-4 [grid-template-columns:repeat(auto-fit,minmax(200px,1fr))]">
                <x-select-field
                    label="Mata kuliah"
                    name="course"
                    :value="$selectedCourse?->id"
                    :options="$courses->pluck('name', 'id')->all()"
                    placeholder="Semua mata kuliah"
                />

                <div class="space-y-1.5">
                    <label for="q" class="block text-[13px] font-semibold text-lms-text">
                        Cari mahasiswa
                    </label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Nama atau email"
                        class="block h-11 min-h-[44px] w-full rounded-control border border-[#CBD6D1] bg-lms-surface px-3 text-sm text-lms-text focus:border-lms-accent focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2"
                    >
                </div>

                <x-select-field
                    label="Status risiko"
                    name="status"
                    :value="$status"
                    :options="[
                        'risiko_tinggi' => 'Risiko tinggi',
                        'waspada' => 'Waspada',
                        'baik' => 'Baik',
                    ]"
                    placeholder="Semua status"
                />

                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-lms-accent-hover focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                        Terapkan
                    </button>
                    <a href="{{ route('dosen.students.index') }}"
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
                        Rata-rata nilai hanya dihitung dari percobaan kuis yang sudah dinilai.
                    </p>
                </div>
                <p class="text-[13px] font-semibold text-lms-muted">{{ $students->total() }} mahasiswa</p>
            </div>

            @if ($students->isEmpty())
                <x-empty-state
                    class="mt-4"
                    title="{{ $hasFilter ? 'Mahasiswa tidak ditemukan' : 'Belum ada mahasiswa terdaftar' }}"
                    description="{{ $hasFilter
                        ? 'Coba ubah kata kunci atau filter yang digunakan.'
                        : 'Mahasiswa yang mendaftar pada mata kuliah Anda akan muncul di sini.' }}"
                >
                    @if ($hasFilter)
                        <x-slot name="action">
                            <a href="{{ route('dosen.students.index') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border px-4 py-2 text-sm font-semibold text-lms-text hover:bg-lms-bg">
                                Reset filter
                            </a>
                        </x-slot>
                    @endif
                </x-empty-state>
            @else
                <x-data-table label="Daftar mahasiswa pada mata kuliah Anda" class="mt-4">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <caption class="sr-only">
                            Daftar mahasiswa beserta rata-rata nilai, status risiko, penyebab, dan tautan detail per mata kuliah.
                        </caption>
                        <thead>
                            <tr class="border-b border-lms-border">
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Mahasiswa</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Mata kuliah</th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-semibold text-lms-muted">Rata-rata</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Status risiko</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Penyebab</th>
                                <th scope="col" class="px-3 py-3 text-right text-xs font-semibold text-lms-muted">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($students as $row)
                                @php
                                    $riskVariant = match ($row['risk_level']) {
                                        'risiko_tinggi' => 'risk',
                                        'waspada' => 'warning',
                                        'baik' => 'good',
                                        default => 'neutral',
                                    };
                                @endphp
                                <tr class="border-b border-[#EEF2F0] last:border-0">
                                    <td class="px-3 py-3 align-top text-sm">
                                        <p class="font-semibold text-lms-text">{{ $row['student']->name }}</p>
                                        <p class="text-[13px] text-lms-muted">{{ $row['student']->email }}</p>
                                    </td>
                                    <td class="px-3 py-3 align-top text-sm">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($row['courses'] as $studentCourse)
                                                <span class="inline-flex rounded-chip bg-lms-neutral-soft px-2.5 py-1 text-[13px] font-semibold text-lms-muted">
                                                    {{ $studentCourse->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 text-center align-top text-sm font-semibold text-lms-text">
                                        {{ $row['average_score'] !== null ? $row['average_score'] : '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 align-top text-sm">
                                        <x-status-tag :variant="$riskVariant" :label="$row['risk_label']" />
                                    </td>
                                    <td class="px-3 py-3 align-top text-[13px] text-lms-muted">
                                        {{ $row['reason'] }}
                                    </td>
                                    <td class="px-3 py-3 text-right align-top text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            @foreach ($row['courses'] as $studentCourse)
                                                <a href="{{ route('courses.students.show', [$studentCourse, $row['student']]) }}"
                                                    aria-label="Lihat detail {{ $row['student']->name }} pada {{ $studentCourse->name }}"
                                                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border px-3 py-2 text-[13px] font-semibold text-lms-accent-ink transition-colors hover:bg-lms-accent-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                                    Lihat detail
                                                </a>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-data-table>

                @if ($students->hasPages())
                    <div class="mt-4">
                        {{ $students->links() }}
                    </div>
                @endif
            @endif
        </x-card>

    </div>
</x-lecturer-dashboard-layout>
