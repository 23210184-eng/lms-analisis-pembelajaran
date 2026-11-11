<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Riwayat Kuis
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Riwayat Pengerjaan Kuis
                </h1>

                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Berikut adalah riwayat pengerjaan kuis yang telah kamu lakukan.
                </p>
                <form method="GET" action="{{ route('mahasiswa.quizzes.history') }}">
                    <label for="course">Filter mata kuliah</label>
                    <select id="course" name="course">
                        <option value="">Semua mata kuliah</option>
                        @foreach ($courses as $availableCourse)
                            <option value="{{ $availableCourse->id }}" @selected($course?->is($availableCourse))>{{ $availableCourse->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Terapkan</button>
                </form>

                <div class="mt-6 overflow-x-auto">

                    @if ($attempts->isEmpty())

                        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                            <p class="text-gray-700 dark:text-gray-300">
                                Belum ada riwayat pengerjaan kuis.
                            </p>
                        </div>

                    @else

                        <table class="w-full text-left border-collapse">

                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th class="p-3 text-gray-700 dark:text-gray-300">
                                        No
                                    </th>

                                    <th class="p-3 text-gray-700 dark:text-gray-300">
                                        Kuis
                                    </th>

                                    <th class="p-3 text-gray-700 dark:text-gray-300">
                                        Nilai
                                    </th>

                                    <th class="p-3 text-gray-700 dark:text-gray-300">
                                        Tanggal
                                    </th>

                                    <th class="p-3 text-gray-700 dark:text-gray-300">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($attempts as $attempt)

                                    <tr class="border-b border-gray-200 dark:border-gray-700">

                                        <td class="p-3 text-gray-900 dark:text-gray-100">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="p-3 text-gray-900 dark:text-gray-100">
                                            {{ $attempt->quiz->title }}
                                        </td>

                                        <td class="p-3 font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $attempt->score ?? 'Belum dinilai' }}
                                        </td>

                                        <td class="p-3 text-gray-600 dark:text-gray-400">
                                            {{ $attempt->created_at->format('d-m-Y H:i') }}
                                        </td>

                                        <td class="p-3">

                                            <a
                                                href="{{ route('mahasiswa.quizzes.result', $attempt) }}"
                                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-blue-500"
                                            >
                                                Lihat Hasil
                                            </a>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    @endif

                </div>

                @if ($attempts->hasPages())
                    <div class="mt-6">
                        {{ $attempts->links() }}
                    </div>
                @endif

                <div class="mt-8">

                    <a
                        href="{{ route('mahasiswa.dashboard') }}"
                        class="text-blue-600 hover:text-blue-800"
                    >
                        &larr; Kembali ke Dashboard
                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
