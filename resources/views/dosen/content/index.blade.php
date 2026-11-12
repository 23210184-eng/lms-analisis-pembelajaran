<x-lecturer-dashboard-layout>
    @php
        $filterBase = array_filter([
            'course' => $selectedCourse?->id,
            'q' => $search !== '' ? $search : null,
        ], fn ($value) => $value !== null);
        $activeItems = $tab === 'materi' ? $materials : $quizzes;
        $hasAttemptHistory = $tab === 'kuis'
            && $quizzes->getCollection()->contains(fn ($quiz) => $quiz->attempts_count > 0);
    @endphp

    <div class="mx-auto max-w-[1400px] space-y-6">
        <x-page-header
            title="Materi & Kuis"
            subtitle="Pantau materi dan kuis dari seluruh mata kuliah yang Anda ampu."
        >
            @if ($selectedCourse !== null)
                <x-slot name="actions">
                    <x-button :href="$tab === 'materi'
                        ? route('courses.materials.create', $selectedCourse)
                        : route('courses.quizzes.create', $selectedCourse)">
                        Tambah {{ $tab === 'materi' ? 'Materi' : 'Kuis' }}
                    </x-button>
                </x-slot>
            @endif
        </x-page-header>

        @if (session('success'))
            <x-alert type="success" role="alert">
                {{ session('success') }}
            </x-alert>
        @endif

        @if (session('error'))
            <x-alert type="error" role="alert">
                {{ session('error') }}
            </x-alert>
        @endif

        @if ($hasAttemptHistory)
            <x-alert type="warning" role="alert">
                Kuis yang sudah dikerjakan tidak bisa diubah jawaban benarnya. Teks soal masih boleh diperbaiki.
            </x-alert>
        @endif

        <x-card>
            <h2 class="text-lg font-extrabold text-lms-text">Filter</h2>

            <form method="GET" action="{{ route('dosen.content.index') }}"
                class="mt-4 grid items-end gap-4 [grid-template-columns:repeat(auto-fit,minmax(200px,1fr))]">
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div class="space-y-1.5">
                    <label for="q" class="block text-[13px] font-semibold text-lms-text">Cari judul</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Judul materi atau kuis"
                        class="block h-11 min-h-[44px] w-full rounded-control border border-[#CBD6D1] bg-lms-surface px-3 text-sm text-lms-text focus:border-lms-accent focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2"
                    >
                </div>

                <x-select-field
                    label="Mata kuliah"
                    name="course"
                    :value="$selectedCourse?->id"
                    :options="$courses->pluck('name', 'id')->all()"
                    placeholder="Semua mata kuliah"
                />

                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-lms-accent px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-lms-accent-hover focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                        Terapkan
                    </button>
                    <a href="{{ route('dosen.content.index', ['tab' => $tab]) }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                        Reset
                    </a>
                </div>
            </form>
        </x-card>

        <nav class="flex flex-wrap gap-2" aria-label="Pilih jenis konten">
            <a href="{{ route('dosen.content.index', array_merge($filterBase, ['tab' => 'materi'])) }}"
                @class([
                    'inline-flex min-h-[44px] items-center justify-center rounded-control px-4 py-2 text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                    'bg-lms-accent text-white' => $tab === 'materi',
                    'border border-lms-border bg-lms-surface text-lms-muted hover:bg-lms-bg' => $tab !== 'materi',
                ])
                @if ($tab === 'materi') aria-current="page" @endif>
                Materi
            </a>
            <a href="{{ route('dosen.content.index', array_merge($filterBase, ['tab' => 'kuis'])) }}"
                @class([
                    'inline-flex min-h-[44px] items-center justify-center rounded-control px-4 py-2 text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                    'bg-lms-accent text-white' => $tab === 'kuis',
                    'border border-lms-border bg-lms-surface text-lms-muted hover:bg-lms-bg' => $tab !== 'kuis',
                ])
                @if ($tab === 'kuis') aria-current="page" @endif>
                Kuis
            </a>
        </nav>

        <x-card padding="p-0">
            <div class="flex flex-col gap-1 border-b border-lms-border px-5 py-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-lms-text">
                        Daftar {{ $tab === 'materi' ? 'Materi' : 'Kuis' }}
                    </h2>
                    <p class="mt-1 text-[13px] text-lms-muted">
                        {{ $tab === 'materi'
                            ? 'Materi beserta kompetensi terkait, jika ada.'
                            : 'Jumlah soal, jumlah pengerjaan, dan rata-rata nilai kuis.' }}
                    </p>
                </div>
                <p class="text-[13px] font-semibold text-lms-muted">{{ $activeItems->total() }} data</p>
            </div>

            @if ($activeItems->isEmpty())
                <x-empty-state
                    class="m-5"
                    title="{{ $search !== '' || $selectedCourse !== null ? 'Data tidak ditemukan' : 'Belum ada '.($tab === 'materi' ? 'materi' : 'kuis') }}"
                    description="{{ $search !== '' || $selectedCourse !== null
                        ? 'Coba ubah kata kunci atau filter yang digunakan.'
                        : 'Tambahkan data pertama melalui mata kuliah yang Anda ampu.' }}"
                >
                    @if ($selectedCourse !== null)
                        <x-slot name="action">
                            <x-button :href="$tab === 'materi'
                                ? route('courses.materials.create', $selectedCourse)
                                : route('courses.quizzes.create', $selectedCourse)">
                                Tambah {{ $tab === 'materi' ? 'Materi' : 'Kuis' }}
                            </x-button>
                        </x-slot>
                    @endif
                </x-empty-state>
            @elseif ($tab === 'materi')
                <x-data-table label="Daftar materi" class="rounded-none border-0">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-lms-border">
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Materi</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Mata Kuliah</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Kompetensi</th>
                                <th scope="col" class="px-3 py-3 text-right text-xs font-semibold text-lms-muted">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($materials as $material)
                                <tr class="border-b border-[#EEF2F0] last:border-0">
                                    <th scope="row" class="px-3 py-3 text-left align-top text-sm">
                                        <p class="font-semibold text-lms-text">{{ $material->title }}</p>
                                        @if ($material->description)
                                            <p class="mt-1 max-w-xl text-[13px] text-lms-muted">{{ $material->description }}</p>
                                        @endif
                                    </th>
                                    <td class="px-3 py-3 align-top text-sm text-lms-muted">
                                        {{ $material->course?->name }} ({{ $material->course?->code }})
                                    </td>
                                    <td class="px-3 py-3 align-top text-sm">
                                        @if ($material->competency)
                                            <x-status-tag variant="neutral" :label="$material->competency->name" />
                                        @else
                                            <span class="text-[13px] text-lms-muted">Tanpa kompetensi</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 align-top text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('courses.materials.edit', [$material->course, $material]) }}"
                                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-white px-3 py-2 text-[13px] font-semibold text-lms-accent-ink transition-colors hover:bg-lms-accent-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                                Ubah
                                            </a>

                                            <x-confirm-dialog
                                                :action="route('courses.materials.destroy', [$material->course, $material])"
                                                title="Hapus materi?"
                                                description="Materi ini akan dihapus permanen."
                                            >
                                                <button type="submit"
                                                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-[#E4B4AB] bg-white px-3 py-2 text-[13px] font-semibold text-[#7A1F10] transition-colors hover:bg-[#FFD9D2]/40 focus:outline-none focus:ring-2 focus:ring-[#7A1F10] focus:ring-offset-2">
                                                    Hapus
                                                </button>
                                            </x-confirm-dialog>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-data-table>
            @else
                <x-data-table label="Daftar kuis" class="rounded-none border-0">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-lms-border">
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Kuis</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Mata Kuliah</th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-semibold text-lms-muted">Jumlah Soal</th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-semibold text-lms-muted">Pengerjaan</th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-semibold text-lms-muted">Rata-rata</th>
                                <th scope="col" class="px-3 py-3 text-right text-xs font-semibold text-lms-muted">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($quizzes as $quiz)
                                <tr class="border-b border-[#EEF2F0] last:border-0">
                                    <th scope="row" class="px-3 py-3 text-left align-top text-sm">
                                        <p class="font-semibold text-lms-text">{{ $quiz->title }}</p>
                                        @if ($quiz->description)
                                            <p class="mt-1 max-w-xl text-[13px] text-lms-muted">{{ $quiz->description }}</p>
                                        @endif
                                    </th>
                                    <td class="px-3 py-3 align-top text-sm text-lms-muted">
                                        {{ $quiz->course?->name }} ({{ $quiz->course?->code }})
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 text-center align-top text-sm text-lms-muted">
                                        {{ $quiz->questions_count }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 text-center align-top text-sm text-lms-muted">
                                        {{ $quiz->attempts_count }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 text-center align-top text-sm font-semibold text-lms-text">
                                        {{ $quiz->average_score !== null ? (int) round((float) $quiz->average_score) : '-' }}
                                    </td>
                                    <td class="px-3 py-3 align-top text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('courses.quizzes.questions.index', [$quiz->course, $quiz]) }}"
                                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-white px-3 py-2 text-[13px] font-semibold text-lms-accent-ink transition-colors hover:bg-lms-accent-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                                Kelola Soal
                                            </a>

                                            <a href="{{ route('courses.quizzes.edit', [$quiz->course, $quiz]) }}"
                                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-white px-3 py-2 text-[13px] font-semibold text-lms-accent-ink transition-colors hover:bg-lms-accent-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                                Ubah
                                            </a>

                                            <x-confirm-dialog
                                                :action="route('courses.quizzes.destroy', [$quiz->course, $quiz])"
                                                title="Hapus kuis?"
                                                description="Kuis ini beserta soal dan pilihan jawabannya akan ikut terhapus."
                                            >
                                                <button type="submit"
                                                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-[#E4B4AB] bg-white px-3 py-2 text-[13px] font-semibold text-[#7A1F10] transition-colors hover:bg-[#FFD9D2]/40 focus:outline-none focus:ring-2 focus:ring-[#7A1F10] focus:ring-offset-2">
                                                    Hapus
                                                </button>
                                            </x-confirm-dialog>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-data-table>
            @endif

            @if ($activeItems->hasPages())
                <div class="flex flex-col gap-3 border-t border-lms-border px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-[13px] font-semibold text-lms-muted">
                        Halaman {{ $activeItems->currentPage() }} dari {{ $activeItems->lastPage() }}
                    </p>

                    <div class="flex flex-wrap gap-2">
                        @if ($activeItems->onFirstPage())
                            <span class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-muted opacity-60">
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $activeItems->previousPageUrl() }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                Sebelumnya
                            </a>
                        @endif

                        @if ($activeItems->hasMorePages())
                            <a href="{{ $activeItems->nextPageUrl() }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                Berikutnya
                            </a>
                        @else
                            <span class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2 text-sm font-semibold text-lms-muted opacity-60">
                                Berikutnya
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </x-card>
    </div>
</x-lecturer-dashboard-layout>
