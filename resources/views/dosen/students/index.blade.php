<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Mahasiswa Mata Kuliah
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Mahasiswa Peserta
                    </h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ $course->name }} ({{ $course->code }})
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('courses.show', $course) }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                        Kembali ke Mata Kuliah
                    </a>
                    <a href="{{ route('dosen.analysis.index', ['course' => $course->id]) }}"
                        class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                        Analisis Kelas
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Mahasiswa terdaftar</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $studentCount }}</p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Mahasiswa dengan nilai</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                        {{ $studentRows->filter(fn (array $row) => $row['average_score'] !== null)->count() }}
                    </p>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Hasil pencarian</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $studentRows->count() }}</p>
                </div>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800">
                <form method="GET" action="{{ route('courses.students.index', $course) }}"
                    class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Cari mahasiswa
                        </label>
                        <input id="search" name="search" type="search" value="{{ $search }}"
                            placeholder="Nama atau email mahasiswa"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                            Cari
                        </button>

                        @if ($search !== '')
                            <a href="{{ route('courses.students.index', $course) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <section class="rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Mahasiswa</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Rata-rata nilai hanya dihitung dari attempt yang sudah memiliki nilai.
                        </p>
                    </div>
                </div>

                @if ($studentRows->isEmpty())
                    <div class="mt-4 rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                        <p class="font-semibold text-gray-900 dark:text-white">
                            {{ $search !== '' ? 'Mahasiswa tidak ditemukan' : 'Belum ada mahasiswa terdaftar' }}
                        </p>
                        <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                            {{ $search !== ''
                                ? 'Coba gunakan kata kunci nama atau email yang lain.'
                                : 'Mahasiswa yang mendaftar pada mata kuliah ini akan muncul di sini.' }}
                        </p>
                    </div>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900/40">
                                <tr>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">No.</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Mahasiswa</th>
                                    <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Rata-rata Nilai</th>
                                    <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Kuis Dikerjakan</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Status Kemampuan</th>
                                    <th class="px-3 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($studentRows as $row)
                                    <tr>
                                        <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-600 dark:text-gray-300">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="px-3 py-3 text-sm">
                                            <p class="font-semibold text-gray-900 dark:text-white">{{ $row['student']->name }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $row['student']->email }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 text-center text-sm font-semibold text-gray-900 dark:text-white">
                                            @if ($row['average_score'] !== null)
                                                {{ $row['average_score'] }}
                                            @else
                                                &mdash;
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 text-center text-sm text-gray-600 dark:text-gray-300">
                                            {{ $row['attempt_count'] }}
                                        </td>
                                        <td class="px-3 py-3 text-sm">
                                            @if ($row['competency_count'] === 0)
                                                <span class="text-gray-500 dark:text-gray-400">Belum ada data kompetensi</span>
                                            @else
                                                <div class="flex flex-wrap gap-1.5">
                                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700 dark:bg-green-900/40 dark:text-green-300">
                                                        Dikuasai {{ $row['mastered_count'] }}
                                                    </span>
                                                    <span class="inline-flex rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">
                                                        Perlu Latihan {{ $row['practice_count'] }}
                                                    </span>
                                                    <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700 dark:bg-red-900/40 dark:text-red-300">
                                                        Belum Dikuasai {{ $row['not_mastered_count'] }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 text-right text-sm">
                                            <a href="{{ route('courses.students.show', [$course, $row['student']]) }}"
                                                class="inline-flex items-center rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500">
                                                Detail Perkembangan
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>
