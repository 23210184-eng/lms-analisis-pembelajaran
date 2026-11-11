<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Hasil Kuis
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <div class="text-center">

                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Hasil Kuis
                    </h1>

                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        {{ $attempt->quiz->title }}
                    </p>

                    <div class="mt-8">

                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Nilai Kamu
                        </p>

                        <p class="text-5xl font-bold text-blue-600 mt-2">
                            {{ $attempt->score ?? 'Belum dinilai' }}
                        </p>

                    </div>

                </div>

                <div class="mt-8">
                    <h2 class="text-lg font-semibold">Ringkasan per Kompetensi</h2>
                    @forelse ($competencySummary as $item)
                        <p>{{ $item['competency']->name }}: {{ $item['jawaban_benar'] }}/{{ $item['jumlah_jawaban'] }} ({{ $item['persentase'] }}%)</p>
                    @empty
                        <p>Belum ada data kompetensi untuk percobaan ini.</p>
                    @endforelse
                </div>

                <div class="grid grid-cols-3 gap-4 mt-10">

                    <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Total
                        </p>

                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                            {{ $totalQuestions }}
                        </p>
                    </div>

                    <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Benar
                        </p>

                        <p class="text-2xl font-bold text-green-600 mt-1">
                            {{ $correctCount }}
                        </p>
                    </div>

                    <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Salah
                        </p>

                        <p class="text-2xl font-bold text-red-600 mt-1">
                            {{ $wrongCount }}
                        </p>
                    </div>

                </div>

                {{-- Review Jawaban --}}
                <div class="mt-10">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Review Jawaban
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Hijau = jawaban benar, merah = jawaban yang Anda pilih namun salah.
                    </p>

                    <div class="mt-4 space-y-6">
                        @foreach ($attempt->answers as $index => $answer)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="font-medium text-gray-900 dark:text-white">
                                        {{ $index + 1 }}. {{ $answer->question->question }}
                                    </p>
                                    <span class="shrink-0 text-xs px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                        {{ $answer->question->competency?->name }}
                                    </span>
                                </div>

                                <div class="mt-3 space-y-2">
                                    @foreach ($answer->question->options as $option)
                                        @php
                                            $isChosen = $answer->option_id === $option->id;
                                            $isCorrect = $option->is_correct;
                                        @endphp

                                        <div class="flex items-center justify-between gap-2 rounded-md border px-3 py-2
                                            @if ($isCorrect)
                                                border-green-500 bg-green-50 dark:bg-green-900/20
                                            @elseif ($isChosen)
                                                border-red-500 bg-red-50 dark:bg-red-900/20
                                            @else
                                                border-gray-200 dark:border-gray-700
                                            @endif">
                                            <span class="text-sm text-gray-800 dark:text-gray-200">
                                                {{ $option->option }}
                                                @if ($isChosen)
                                                    <span class="text-xs text-gray-500 dark:text-gray-400">(jawaban Anda)</span>
                                                @endif
                                            </span>

                                            @if ($isCorrect)
                                                <span class="text-xs font-semibold text-green-600 shrink-0">Jawaban Benar</span>
                                            @elseif ($isChosen)
                                                <span class="text-xs font-semibold text-red-600 shrink-0">Salah</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap justify-center gap-3">

                    <a
                        href="{{ route('mahasiswa.quizzes.take', $attempt->quiz) }}"
                        style="background-color: #2563eb; color: white; padding: 10px 20px; border-radius: 6px; font-weight: 600; display: inline-block;"
                    >
                        Kerjakan Lagi
                    </a>

                    <a
                        href="{{ route('mahasiswa.quizzes.history') }}"
                        class="inline-block px-5 py-3 rounded-md font-semibold text-white bg-gray-600 hover:bg-gray-500"
                    >
                        Riwayat Kuis
                    </a>

                    <a
                        href="{{ route('mahasiswa.analysis') }}"
                        class="inline-block px-5 py-3 rounded-md font-semibold text-white bg-green-600 hover:bg-green-500"
                    >
                        Lihat Analisis
                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
