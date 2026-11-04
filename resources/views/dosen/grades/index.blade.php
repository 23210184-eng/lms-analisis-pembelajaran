<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Rekap Nilai Mahasiswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Rekap Nilai Mahasiswa</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        @if ($selectedCourse)
                            Menampilkan rekap nilai untuk {{ $selectedCourse->name }} ({{ $selectedCourse->code }}).
                        @else
                            Menampilkan rekap nilai dari seluruh mata kuliah yang Anda ampu.
                        @endif
                    </p>
                </div>

                @if ($selectedCourse)
                    <a href="{{ route('dosen.grades.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                        Tampilkan Semua Mata Kuliah
                    </a>
                @endif
            </div>

            @forelse ($recaps as $recap)
                <section class="rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ $recap['course']->name }}
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            ({{ $recap['course']->code }})
                        </span>
                    </h2>

                    @if ($recap['attempts']->isEmpty())
                        <div class="mt-4 rounded-lg bg-gray-50 p-6 text-center dark:bg-gray-900/40">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Belum ada hasil kuis mahasiswa pada mata kuliah ini.
                            </p>
                        </div>
                    @else
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900/40">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">No.</th>
                                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Mahasiswa</th>
                                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Kuis</th>
                                        <th class="px-3 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Nilai</th>
                                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Tanggal</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($recap['attempts'] as $attempt)
                                        <tr>
                                            <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-600 dark:text-gray-300">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="px-3 py-3 text-sm text-gray-900 dark:text-white">
                                                {{ $attempt->student?->name ?? 'Mahasiswa tidak ditemukan' }}
                                            </td>
                                            <td class="px-3 py-3 text-sm text-gray-900 dark:text-white">
                                                {{ $attempt->quiz?->title ?? 'Kuis tidak ditemukan' }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-center text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ $attempt->score ?? '—' }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-600 dark:text-gray-300">
                                                {{ $attempt->created_at?->format('d-m-Y H:i') ?? '—' }}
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
                    <h2 class="font-semibold text-gray-900 dark:text-white">Belum ada mata kuliah</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                        Tambahkan mata kuliah dan kuis terlebih dahulu untuk melihat rekap nilai mahasiswa.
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
