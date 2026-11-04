<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Analisis Kompetensi Kelas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Analisis Kompetensi Kelas</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        @if ($selectedCourse)
                            Menampilkan analisis untuk {{ $selectedCourse->name }} ({{ $selectedCourse->code }}).
                        @else
                            Menampilkan analisis dari seluruh kelas yang Anda ampu.
                        @endif
                    </p>
                </div>

                @if ($selectedCourse)
                    <a href="{{ route('dosen.analysis.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                        Tampilkan Semua Kelas
                    </a>
                @endif
            </div>

            @forelse ($analysis as $item)
                <section class="rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ $item['course']->name }}
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            ({{ $item['course']->code }})
                        </span>
                    </h2>

                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Mahasiswa terdaftar</p>
                            <p class="mt-1 text-xl font-bold text-gray-900 dark:text-white">{{ $item['student_count'] }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Sudah mengerjakan kuis</p>
                            <p class="mt-1 text-xl font-bold text-gray-900 dark:text-white">{{ $item['graded_student_count'] }}</p>
                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Attempt yang sudah dinilai</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Rata-rata penguasaan</p>
                            <p class="mt-1 text-xl font-bold text-gray-900 dark:text-white">
                                @if ($item['average'] !== null)
                                    {{ $item['average'] }}%
                                @else
                                    &mdash;
                                @endif
                            </p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900/40">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Kompetensi terlemah</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                                @if ($item['weakest'])
                                    {{ $item['weakest']['competency']->name }}
                                    ({{ $item['weakest']['percentage'] }}%)
                                @else
                                    Belum ada data
                                @endif
                            </p>
                        </div>
                    </div>

                    <p class="mt-4 rounded-lg bg-indigo-50 px-4 py-3 text-sm text-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-200">
                        Rata-rata dan tabel analisis dihitung dari jawaban pada attempt yang sudah memiliki nilai.
                        Dari {{ $item['student_count'] }} mahasiswa terdaftar, {{ $item['graded_student_count'] }} mahasiswa
                        sudah memiliki jawaban yang dinilai.
                    </p>

                    <div class="mt-5">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Rangkuman Kemampuan per Kompetensi</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Jumlah mahasiswa dihitung berdasarkan status penguasaan masing-masing mahasiswa pada kompetensi tersebut.
                            Mahasiswa tanpa jawaban dinilai tidak dianggap menguasai.
                        </p>

                        @if ($item['competency_summary']->isEmpty())
                            <div class="mt-3 rounded-lg border border-dashed border-gray-300 p-6 text-center dark:border-gray-600">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Belum ada data penilaian untuk rangkuman kemampuan mahasiswa.
                                </p>
                            </div>
                        @else
                            <div class="mt-3 overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-900/40">
                                        <tr>
                                            <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Kompetensi</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Mahasiswa Dinilai</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Dikuasai</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Perlu Latihan</th>
                                            <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Belum Dikuasai</th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach ($item['competency_summary'] as $summary)
                                            <tr>
                                                <td class="px-3 py-3 text-sm text-gray-900 dark:text-white">
                                                    {{ $summary['competency']->name }}
                                                </td>
                                                <td class="px-3 py-3 text-center text-sm text-gray-600 dark:text-gray-300">
                                                    {{ $summary['assessed_students'] }}
                                                </td>
                                                <td class="px-3 py-3 text-center text-sm font-semibold text-green-600 dark:text-green-400">
                                                    {{ $summary['mastered_count'] }}
                                                </td>
                                                <td class="px-3 py-3 text-center text-sm font-semibold text-yellow-600 dark:text-yellow-400">
                                                    {{ $summary['practice_count'] }}
                                                </td>
                                                <td class="px-3 py-3 text-center text-sm font-semibold text-red-600 dark:text-red-400">
                                                    {{ $summary['not_mastered_count'] }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    @if ($item['competencies']->isEmpty())
                        <div class="mt-4 rounded-lg bg-gray-50 p-6 text-center dark:bg-gray-900/40">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Belum ada data jawaban kuis untuk dianalisis.
                            </p>
                        </div>
                    @else
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900/40">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Kompetensi</th>
                                        <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Total Jawaban</th>
                                        <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Benar</th>
                                        <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Persentase</th>
                                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Status Kelas</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($item['competencies'] as $competency)
                                        <tr>
                                            <td class="px-3 py-3 text-sm text-gray-900 dark:text-white">
                                                {{ $competency['competency']->name }}
                                            </td>
                                            <td class="px-3 py-3 text-center text-sm text-gray-600 dark:text-gray-300">
                                                {{ $competency['total'] }}
                                            </td>
                                            <td class="px-3 py-3 text-center text-sm text-gray-600 dark:text-gray-300">
                                                {{ $competency['correct'] }}
                                            </td>
                                            <td class="px-3 py-3 text-center text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ $competency['percentage'] }}%
                                            </td>
                                            <td class="px-3 py-3 text-sm text-gray-600 dark:text-gray-300">
                                                {{ $competency['status'] }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            @empty
                <div class="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center dark:border-gray-600 dark:bg-gray-800">
                    <h2 class="font-semibold text-gray-900 dark:text-white">Belum ada kelas untuk dianalisis</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                        Tambahkan mata kuliah, kuis, dan hasil pengerjaan mahasiswa untuk melihat analisis kompetensi.
                    </p>
                    <a href="{{ route('courses.index') }}"
                        class="mt-5 inline-flex items-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500">
                        Kelola Mata Kuliah
                    </a>
                </div>
            @endforelse

            <a href="{{ route('dosen.dashboard') }}"
                class="inline-flex items-center rounded-lg bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-gray-700 dark:hover:bg-gray-600">
                Kembali ke Dashboard
            </a>

        </div>
    </div>
</x-app-layout>
