<x-student-dashboard-layout>

    <div class="mx-auto max-w-7xl space-y-6">

        <header class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600 dark:text-indigo-400">
                    Dashboard Mahasiswa
                </p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-3xl">
                    Halo, {{ Auth::user()->name }}
                </h1>
                <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                    Pantau capaian kompetensimu, lihat rekomendasi belajar, dan lanjutkan materi yang paling kamu butuhkan.
                </p>
            </div>

            <a href="{{ route('mahasiswa.analysis') }}"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-950">
                Lihat Semua Rekomendasi
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </header>

        <section aria-label="Ringkasan belajar" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Mata Kuliah Diikuti</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $enrolledCount }}</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">Mata kuliah yang sedang kamu ikuti.</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Kuis Selesai</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $completedQuizCount }}</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-900/30 dark:text-purple-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">Kuis berbeda yang sudah kamu kerjakan.</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Rata-rata Nilai</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ $averageScore !== null ? $averageScore : '—' }}
                        </p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600 dark:bg-green-900/30 dark:text-green-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    @if ($averageScore !== null)
                        Dari percobaan kuis yang sudah dinilai.
                    @else
                        Belum ada nilai kuis.
                    @endif
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Kompetensi Dikuasai</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ $masteredCount }}<span class="text-lg font-semibold text-gray-400 dark:text-gray-500">/{{ $assessedCompetencyCount }}</span>
                        </p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">Dari kompetensi yang sudah dinilai.</p>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-3">
            <section aria-labelledby="recommendation-heading"
                class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 xl:col-span-2">
                <div class="flex flex-col gap-2 border-b border-gray-200 px-5 py-4 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 id="recommendation-heading" class="text-lg font-semibold text-gray-900 dark:text-white">
                            Rekomendasi Belajar
                        </h2>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                            Materi yang diprioritaskan berdasarkan kompetensi terlemahmu.
                        </p>
                    </div>
                    @if ($recommendations->isNotEmpty())
                        <a href="{{ route('mahasiswa.analysis') }}"
                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                            Lihat Semua Rekomendasi
                        </a>
                    @endif
                </div>

                <div class="space-y-3 p-5">
                    @forelse ($recommendations as $recommendation)
                        @php
                            $competency = $recommendation['competency'];
                            $course = $recommendation['course'];
                            $materials = $recommendation['recommended_materials'];
                            $status = $recommendation['status'];
                            $statusClasses = $status === config('lms.status_labels.mastered')
                                ? 'bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300'
                                : ($status === config('lms.status_labels.practice')
                                    ? 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300'
                                    : 'bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-300');
                            $barClasses = $status === config('lms.status_labels.mastered')
                                ? 'bg-green-500'
                                : ($status === config('lms.status_labels.practice') ? 'bg-amber-500' : 'bg-rose-500');
                        @endphp

                        <article class="rounded-lg border border-gray-200 p-4 dark:border-gray-800">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $competency->name }}</h3>
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusClasses }}">
                                            {{ $status }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ $course?->name ?? 'Mata kuliah tidak ditemukan' }}
                                    </p>
                                </div>

                                <p class="shrink-0 text-sm font-bold text-gray-900 dark:text-white">{{ $recommendation['percentage'] }}%</p>
                            </div>

                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800"
                                role="progressbar"
                                aria-valuenow="{{ $recommendation['percentage'] }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-label="Penguasaan {{ $competency->name }}">
                                <div class="h-full rounded-full {{ $barClasses }}" style="width: {{ $recommendation['percentage'] }}%"></div>
                            </div>

                            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                Jawaban benar {{ $recommendation['correct_count'] }} dari {{ $recommendation['total_questions'] }} soal.
                            </p>

                            <div class="mt-3 flex flex-wrap gap-2">
                                @forelse ($materials as $material)
                                    <a href="{{ route('mahasiswa.materials.show', $material) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        {{ $material->title }}
                                    </a>
                                @empty
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Belum ada materi rekomendasi untuk kompetensi ini.</p>
                                @endforelse
                            </div>
                        </article>
                    @empty
                        <div class="rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-700">
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Belum ada rekomendasi belajar</h3>
                            <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                                Kerjakan kuis terlebih dahulu agar sistem dapat menganalisis kompetensi yang perlu kamu tingkatkan.
                            </p>
                            <a href="{{ route('mahasiswa.courses.index') }}"
                                class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                                Jelajahi Mata Kuliah
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>

            <section aria-labelledby="next-material-heading"
                class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800">
                    <h2 id="next-material-heading" class="text-lg font-semibold text-gray-900 dark:text-white">
                        Materi Berikutnya
                    </h2>
                    <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                        Mulai dari materi yang paling relevan dengan rekomendasimu.
                    </p>
                </div>

                <div class="p-5">
                    @if ($nextMaterial)
                        <div class="rounded-lg bg-indigo-50 p-4 dark:bg-indigo-900/20">
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700 dark:text-indigo-300">
                                {{ $nextMaterial['competency']->name }}
                            </p>
                            <h3 class="mt-2 text-base font-semibold leading-snug text-gray-900 dark:text-white">
                                {{ $nextMaterial['material']->title }}
                            </h3>
                            <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                {{ $nextMaterial['competency']->course?->name }}
                            </p>
                            <div class="mt-3 flex items-center justify-between gap-2 text-xs text-gray-600 dark:text-gray-400">
                                <span>Penguasaan saat ini</span>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ $nextMaterial['percentage'] }}%</span>
                            </div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-white/70 dark:bg-gray-800"
                                role="progressbar"
                                aria-valuenow="{{ $nextMaterial['percentage'] }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-label="Penguasaan {{ $nextMaterial['competency']->name }}">
                                <div class="h-full rounded-full bg-indigo-500" style="width: {{ $nextMaterial['percentage'] }}%"></div>
                            </div>
                            <a href="{{ route('mahasiswa.materials.show', $nextMaterial['material']) }}"
                                class="mt-4 inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">
                                Buka Materi
                            </a>
                        </div>
                    @else
                        <div class="rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-700">
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Belum ada materi berikutnya</h3>
                            <p class="mx-auto mt-2 max-w-xs text-sm text-gray-500 dark:text-gray-400">
                                Selesaikan kuis atau ikuti mata kuliah untuk mendapatkan rekomendasi materi.
                            </p>
                            <a href="{{ route('mahasiswa.courses.index') }}"
                                class="mt-4 inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800">
                                Lihat Mata Kuliah
                            </a>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section aria-labelledby="achievement-heading"
                class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between gap-2 border-b border-gray-200 px-5 py-4 dark:border-gray-800">
                    <div>
                        <h2 id="achievement-heading" class="text-lg font-semibold text-gray-900 dark:text-white">
                            Capaian Mata Kuliah
                        </h2>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Rata-rata penguasaan kompetensi per mata kuliah.</p>
                    </div>
                    @if ($courseCards->isNotEmpty())
                        <a href="{{ route('mahasiswa.courses.index') }}"
                            class="shrink-0 text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                            Lihat Semua
                        </a>
                    @endif
                </div>

                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($courseCards as $card)
                        @php
                            $course = $card['course'];
                            $achievement = $card['achievement'];
                            $achievementStatus = $card['achievement_status'];
                            $achievementStatusClasses = $achievementStatus === config('lms.status_labels.mastered')
                                ? 'bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300'
                                : ($achievementStatus === config('lms.status_labels.practice')
                                    ? 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300'
                                    : 'bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-300');
                            $achievementBarClasses = $achievementStatus === config('lms.status_labels.mastered')
                                ? 'bg-green-500'
                                : ($achievementStatus === config('lms.status_labels.practice') ? 'bg-amber-500' : 'bg-rose-500');
                        @endphp

                        <div class="px-5 py-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $course->code }}</p>
                                    <h3 class="mt-0.5 truncate text-sm font-semibold text-gray-900 dark:text-white">{{ $course->name }}</h3>
                                    <p class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">
                                        Dosen: {{ $course->lecturer?->name ?? 'Belum ditentukan' }}
                                    </p>
                                </div>

                                <div class="flex shrink-0 items-center gap-2">
                                    @if ($achievement !== null)
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $achievementStatusClasses }}">
                                            {{ $achievementStatus }}
                                        </span>
                                        <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $achievement }}%</span>
                                    @else
                                        <span class="text-sm font-semibold text-gray-400 dark:text-gray-500">&mdash;</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800"
                                role="progressbar"
                                aria-valuenow="{{ $achievement ?? 0 }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-label="Capaian {{ $course->name }}">
                                <div class="h-full rounded-full {{ $achievement !== null ? $achievementBarClasses : 'bg-gray-300 dark:bg-gray-700' }}"
                                    style="width: {{ $achievement ?? 0 }}%"></div>
                            </div>

                            @if ($achievement === null)
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Belum ada data jawaban kuis untuk mata kuliah ini.</p>
                            @endif

                            <div class="mt-3 flex flex-wrap gap-2">
                                <a href="{{ route('mahasiswa.courses.show', $course) }}"
                                    class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800">
                                    Buka Mata Kuliah
                                </a>
                                <a href="{{ route('mahasiswa.analysis') }}"
                                    class="inline-flex items-center rounded-lg px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-indigo-900/30">
                                    Lihat Analisis
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Kamu belum mengikuti mata kuliah</h3>
                            <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                                Jelajahi katalog untuk menemukan mata kuliah yang ingin kamu pelajari.
                            </p>
                            <a href="{{ route('mahasiswa.courses.index') }}"
                                class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                                Jelajahi Katalog Mata Kuliah
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>

            <section aria-labelledby="recent-heading"
                class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between gap-2 border-b border-gray-200 px-5 py-4 dark:border-gray-800">
                    <div>
                        <h2 id="recent-heading" class="text-lg font-semibold text-gray-900 dark:text-white">
                            Riwayat Kuis Terbaru
                        </h2>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Nilai dari kuis yang sudah kamu kerjakan.</p>
                    </div>
                    @if ($recentAttempts->isNotEmpty())
                        <a href="{{ route('mahasiswa.quizzes.history') }}"
                            class="shrink-0 text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                            Lihat Semua
                        </a>
                    @endif
                </div>

                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($recentAttempts as $attempt)
                        <div class="flex items-center justify-between gap-4 px-5 py-4">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ $attempt->quiz?->title ?? 'Kuis' }}</p>
                                <p class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $attempt->quiz?->course?->name ?? 'Mata kuliah tidak ditemukan' }}
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $attempt->score }}</p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">Nilai</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Belum ada riwayat kuis</h3>
                            <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                                Nilai kuis yang sudah dikerjakan akan muncul di sini.
                            </p>
                            <a href="{{ route('mahasiswa.courses.index') }}"
                                class="mt-4 inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800">
                                Lihat Mata Kuliah
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

    </div>

</x-student-dashboard-layout>
