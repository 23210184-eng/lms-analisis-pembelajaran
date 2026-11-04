<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Perkembangan Mahasiswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $student->name }}</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ $course->name }} ({{ $course->code }})
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('courses.students.index', $course) }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                        Kembali ke Daftar Mahasiswa
                    </a>
                    <a href="{{ route('dosen.analysis.index', ['course' => $course->id]) }}"
                        class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                        Analisis Kelas
                    </a>
                </div>
            </div>

            <section class="rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Identitas Mahasiswa</h2>

                <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Nama</dt>
                        <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">{{ $student->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $student->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Mata Kuliah</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $course->name }}</dd>
                    </div>
                </dl>
            </section>

            <section class="grid grid-cols-2 gap-3 lg:grid-cols-3 xl:grid-cols-6">
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Rata-rata Nilai</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                        @if ($summary['average_score'] !== null)
                            {{ $summary['average_score'] }}
                        @else
                            &mdash;
                        @endif
                    </p>
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Dari attempt bernilai</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Jumlah Attempt</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $summary['attempt_count'] }}</p>
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">{{ $summary['graded_attempt_count'] }} sudah dinilai</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Kompetensi Dinilai</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $summary['competency_count'] }}</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Dikuasai</p>
                    <p class="mt-1 text-2xl font-bold text-green-600 dark:text-green-400">{{ $summary['mastered_count'] }}</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Perlu Latihan</p>
                    <p class="mt-1 text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $summary['practice_count'] }}</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Belum Dikuasai</p>
                    <p class="mt-1 text-2xl font-bold text-red-600 dark:text-red-400">{{ $summary['not_mastered_count'] }}</p>
                </div>
            </section>

            <section class="rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Analisis Kompetensi</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Dihitung dari seluruh jawaban pada attempt yang sudah memiliki nilai.
                </p>

                @if ($competencies->isEmpty())
                    <div class="mt-4 rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                        <p class="font-semibold text-gray-900 dark:text-white">Belum ada data kompetensi</p>
                        <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                            Mahasiswa ini belum memiliki jawaban kuis yang sudah dinilai pada mata kuliah ini.
                        </p>
                    </div>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900/40">
                                <tr>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Kompetensi</th>
                                    <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Total Jawaban</th>
                                    <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Jawaban Benar</th>
                                    <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Persentase</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($competencies as $item)
                                    <tr>
                                        <td class="px-3 py-3 text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $item['competency']->name }}
                                        </td>
                                        <td class="px-3 py-3 text-center text-sm text-gray-600 dark:text-gray-300">
                                            {{ $item['total_questions'] }}
                                        </td>
                                        <td class="px-3 py-3 text-center text-sm text-gray-600 dark:text-gray-300">
                                            {{ $item['correct_count'] }}
                                        </td>
                                        <td class="px-3 py-3 text-center text-sm font-semibold text-gray-900 dark:text-white">
                                            {{ $item['percentage'] }}%
                                        </td>
                                        <td class="px-3 py-3 text-sm">
                                            @if ($item['status'] === config('lms.status_labels.mastered'))
                                                <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700 dark:bg-green-900/40 dark:text-green-300">{{ $item['status'] }}</span>
                                            @elseif ($item['status'] === config('lms.status_labels.practice'))
                                                <span class="inline-flex rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">{{ $item['status'] }}</span>
                                            @else
                                                <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700 dark:bg-red-900/40 dark:text-red-300">{{ $item['status'] }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Kuis</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Seluruh attempt kuis mahasiswa pada mata kuliah ini.
                </p>

                @if ($attempts->isEmpty())
                    <div class="mt-4 rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                        <p class="font-semibold text-gray-900 dark:text-white">Belum ada riwayat kuis</p>
                        <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                            Mahasiswa ini belum pernah mengerjakan kuis pada mata kuliah ini.
                        </p>
                    </div>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900/40">
                                <tr>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">No.</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Kuis</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Tanggal Pengerjaan</th>
                                    <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Nilai</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Status Penilaian</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($attempts as $attempt)
                                    <tr>
                                        <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $loop->iteration }}</td>
                                        <td class="px-3 py-3 text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $attempt->quiz?->title ?? 'Kuis tidak ditemukan' }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-600 dark:text-gray-300">
                                            {{ $attempt->created_at?->format('d-m-Y H:i') ?? '—' }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 text-center text-sm font-semibold text-gray-900 dark:text-white">
                                            {{ $attempt->score ?? '—' }}
                                        </td>
                                        <td class="px-3 py-3 text-sm">
                                            @if ($attempt->score !== null)
                                                <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700 dark:bg-green-900/40 dark:text-green-300">Sudah Dinilai</span>
                                            @else
                                                <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-200">Belum Dinilai</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Rekomendasi Pembelajaran</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Kompetensi yang masih perlu diperkuat beserta materi yang dapat disarankan untuk dipelajari kembali.
                </p>

                @if ($recommendations->isEmpty())
                    <div class="mt-4 rounded-lg bg-green-50 p-6 text-center dark:bg-green-900/20">
                        <p class="font-semibold text-green-800 dark:text-green-200">
                            {{ $competencies->isEmpty() ? 'Belum ada data rekomendasi' : 'Semua kompetensi yang sudah dinilai telah dikuasai' }}
                        </p>
                        <p class="mx-auto mt-2 max-w-md text-sm text-green-700 dark:text-green-300">
                            {{ $competencies->isEmpty()
                                ? 'Rekomendasi akan muncul setelah mahasiswa memiliki jawaban kuis yang sudah dinilai.'
                                : 'Tidak ada materi remedial yang perlu disarankan saat ini.' }}
                        </p>
                    </div>
                @else
                    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        @foreach ($recommendations as $item)
                            <article class="rounded-lg border border-gray-200 p-5 dark:border-gray-700">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">{{ $item['competency']->name }}</h3>
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $item['percentage'] }}% penguasaan</p>
                                    </div>
                                    @if ($item['status'] === config('lms.status_labels.practice'))
                                        <span class="inline-flex rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">{{ $item['status'] }}</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700 dark:bg-red-900/40 dark:text-red-300">{{ $item['status'] }}</span>
                                    @endif
                                </div>

                                <div class="mt-4">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Materi Terkait</p>

                                    @if ($item['recommended_materials']->isNotEmpty())
                                        <ul class="mt-2 space-y-2">
                                            @foreach ($item['recommended_materials'] as $material)
                                                <li class="rounded-md bg-gray-50 px-3 py-2 text-sm text-gray-700 dark:bg-gray-900/40 dark:text-gray-300">
                                                    {{ $material->title }}
                                                    @if ($material->description)
                                                        <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">{{ $material->description }}</span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                            Belum ada materi yang terkait dengan kompetensi ini.
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>
