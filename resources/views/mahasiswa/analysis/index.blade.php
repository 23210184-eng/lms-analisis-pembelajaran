<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Analisis &amp; Rekomendasi Pembelajaran
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-600 dark:text-gray-400">
                    Hasil analisis penguasaan kompetensi berdasarkan seluruh
                    percobaan kuis Anda. Kompetensi diurutkan dari yang paling
                    lemah ke paling kuat, lengkap dengan rekomendasi materi.
                </p>
                <h2 class="mt-4 font-semibold">Ringkasan</h2>
                <p>Rata-rata nilai kuis: {{ $dashboardMetrics['rata_rata_nilai_kuis'] !== null ? $dashboardMetrics['rata_rata_nilai_kuis'].'%' : 'Belum ada data' }}</p>
                <p>Kompetensi dikuasai: {{ $dashboardMetrics['penguasaan_kompetensi'] ?? 'Belum ada data' }}</p>
                <h2 class="mt-4 font-semibold">Tren Percobaan</h2>
                @forelse ($attemptTrend as $courseTrend)
                    <p>{{ $courseTrend['course']->name }} — terbaru: {{ $courseTrend['nilai_terbaru'] !== null ? $courseTrend['nilai_terbaru'].'%' : 'Belum ada nilai' }}, tertinggi: {{ $courseTrend['nilai_tertinggi'] !== null ? $courseTrend['nilai_tertinggi'].'%' : 'Belum ada nilai' }}, selisih: {{ $courseTrend['selisih_terhadap_sebelumnya'] !== null ? $courseTrend['selisih_terhadap_sebelumnya'].'%' : 'Belum tersedia' }}</p>
                    @foreach ($courseTrend['attempts'] as $attempt)
                        <p>{{ $attempt['quiz_title'] }} — {{ $attempt['score'] !== null ? $attempt['score'].'%' : 'Belum dinilai' }} — {{ $attempt['created_at']?->format('d-m-Y') }}</p>
                    @endforeach
                @empty
                    <p>Belum ada data percobaan.</p>
                @endforelse
                <h2 class="mt-4 font-semibold">Performa per Kuis</h2>
                @forelse ($quizPerformance as $performance)
                    <p>{{ $performance['quiz']->title }} — terbaik: {{ $performance['nilai_terbaik'] !== null ? $performance['nilai_terbaik'].'%' : 'Belum dinilai' }}, terbaru: {{ $performance['nilai_terbaru'] !== null ? $performance['nilai_terbaru'].'%' : 'Belum dinilai' }}, percobaan: {{ $performance['jumlah_percobaan'] }}</p>
                @empty
                    <p>Belum ada performa kuis.</p>
                @endforelse
                <h2 class="mt-4 font-semibold">Alasan Rekomendasi</h2>
                @forelse ($recommendationReasons as $reason)
                    <p>{{ $reason['text'] }}</p>
                @empty
                    <p>Belum ada rekomendasi.</p>
                @endforelse
            </div>

            @forelse ($analysis as $courseData)

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                {{ $courseData['course']->name }}
                            </h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $courseData['course']->code }}
                            </p>
                        </div>

                        <div class="text-right">
                            <span class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                Rata-rata penguasaan
                            </span>
                            <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                @if ($courseData['average'] !== null)
                                    {{ $courseData['average'] }}%
                                @else
                                    &mdash;
                                @endif
                            </p>
                        </div>
                    </div>

                    @if ($courseData['competencies']->isEmpty())

                        <div class="mt-6 p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                            <p class="text-gray-600 dark:text-gray-300">
                                Belum ada data jawaban kuis untuk mata kuliah ini.
                            </p>
                        </div>

                    @else

                        <div class="mt-6 overflow-x-auto">
                            <table class="w-full border-collapse">
                                <thead>
                                    <tr class="border-b dark:border-gray-600">
                                        <th class="text-left p-3 text-gray-700 dark:text-gray-300">Kompetensi</th>
                                        <th class="text-center p-3 text-gray-700 dark:text-gray-300">Total Jawaban</th>
                                        <th class="text-center p-3 text-gray-700 dark:text-gray-300">Benar</th>
                                        <th class="text-center p-3 text-gray-700 dark:text-gray-300">Persentase</th>
                                        <th class="text-center p-3 text-gray-700 dark:text-gray-300">Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($courseData['competencies'] as $item)
                                        <tr class="border-b dark:border-gray-700">
                                            <td class="p-3 text-gray-900 dark:text-white">
                                                {{ $item['competency']->name }}
                                            </td>
                                            <td class="p-3 text-center text-gray-700 dark:text-gray-300">
                                                {{ $item['total_questions'] }}
                                            </td>
                                            <td class="p-3 text-center text-green-600 font-bold">
                                                {{ $item['correct_count'] }}
                                            </td>
                                            <td class="p-3 text-center font-bold text-blue-600 dark:text-blue-400">
                                                {{ $item['percentage'] }}%
                                            </td>
                                            <td class="p-3 text-center">
                                                @if ($item['status'] === config('lms.status_labels.mastered'))
                                                    <span class="font-semibold text-green-600">{{ $item['status'] }}</span>
                                                @elseif ($item['status'] === config('lms.status_labels.practice'))
                                                    <span class="font-semibold text-yellow-600">{{ $item['status'] }}</span>
                                                @else
                                                    <span class="font-semibold text-red-600">{{ $item['status'] }}</span>
                                                @endif
                                            </td>
                                        </tr>

                                        @if ($item['status'] !== config('lms.status_labels.mastered'))
                                            <tr>
                                                <td colspan="5" class="p-3 pt-0">
                                                    <div class="p-4 bg-blue-50 dark:bg-gray-700 rounded-lg">
                                                        <p class="font-semibold text-blue-700 dark:text-blue-300">
                                                            Rekomendasi Materi untuk "{{ $item['competency']->name }}"
                                                        </p>

                                                        @if ($item['recommended_materials']->isNotEmpty())
                                                            <ul class="mt-2 list-disc list-inside">
                                                                @foreach ($item['recommended_materials'] as $material)
                                                                    <li class="text-gray-700 dark:text-gray-300">
                                                                        <a
                                                                            href="{{ route('mahasiswa.materials.show', $material) }}"
                                                                            class="font-semibold text-blue-600 underline hover:text-blue-800 dark:text-blue-300 dark:hover:text-blue-200"
                                                                        >
                                                                            {{ $material->title }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                                                                Belum ada materi rekomendasi untuk kompetensi ini.
                                                            </p>
                                                        @endif

                                                        @if ($item['remedial_quiz'])
                                                            <div class="mt-4">
                                                                <a
                                                                    href="{{ route('mahasiswa.quizzes.take', $item['remedial_quiz']) }}"
                                                                    class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md font-semibold text-sm hover:bg-blue-500"
                                                                >
                                                                    Mulai Remedial
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    @endif

                </div>

            @empty

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-600 dark:text-gray-300">
                        Belum ada data analisis. Ikuti mata kuliah dan kerjakan kuis
                        terlebih dahulu.
                    </p>
                </div>

            @endforelse

            <div>
                <a href="{{ route('mahasiswa.dashboard') }}" class="text-blue-600 hover:text-blue-800">
                    &larr; Kembali ke Dashboard
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
