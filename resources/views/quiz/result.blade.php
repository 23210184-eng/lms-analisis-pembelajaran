<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Hasil Kuis · {{ $attempt->topic->title }}</h2>
    </x-slot>

    @php
        $scoreColor =
            $attempt->score >= $masteredThreshold
                ? 'text-green-600'
                : ($attempt->score >= $weakThreshold
                    ? 'text-yellow-600'
                    : 'text-red-600');
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Skor --}}
            <div class="bg-white shadow-sm rounded-lg p-8 text-center">
                <p class="text-sm text-gray-500">Nilai kamu</p>
                <p class="text-6xl font-bold {{ $scoreColor }}">@score($attempt->score)</p>
                @if ($total > 0)
                    <p class="text-gray-600 mt-2">{{ $correct }} dari {{ $total }} soal benar</p>
                @endif
                <p class="text-xs text-gray-400 mt-3">Nilai ini sudah masuk ke analisis belajarmu.</p>

                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('quiz.show', $attempt->topic) }}"
                        class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                        Ulangi Kuis
                    </a>
                    <a href="{{ route('courses.show', $attempt->topic->course) }}"
                        class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                        Kembali ke Mata Kuliah
                    </a>
                    <a href="{{ route('analisis.topik') }}"
                        class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                        Lihat Analisis
                    </a>
                </div>
            </div>

            {{-- Pembahasan --}}
            @if ($total === 0)
                <div class="bg-white shadow-sm rounded-lg p-6 text-sm text-gray-500">
                    Detail jawaban tidak tersedia untuk percobaan ini.
                </div>
            @else
                @foreach ($attempt->answers as $i => $answer)
                    @php
                        $correctChoice = $answer->question->choices->firstWhere('is_correct', true);
                    @endphp
                    <div
                        class="bg-white shadow-sm rounded-lg p-6 border-l-4 {{ $answer->is_correct ? 'border-green-500' : 'border-red-500' }}">
                        <p class="font-semibold text-gray-800">{{ $i + 1 }}. {{ $answer->question->text }}</p>

                        <p class="mt-3 text-sm">
                            <span class="text-gray-500">Jawabanmu:</span>
                            <span class="font-medium {{ $answer->is_correct ? 'text-green-600' : 'text-red-600' }}">
                                {{ $answer->choice?->text ?? 'Tidak dijawab' }}
                                {{ $answer->is_correct ? '✓' : '✗' }}
                            </span>
                        </p>

                        @unless ($answer->is_correct)
                            <p class="mt-1 text-sm">
                                <span class="text-gray-500">Jawaban benar:</span>
                                <span class="font-medium text-green-600">{{ $correctChoice?->text }}</span>
                            </p>
                        @endunless
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>
