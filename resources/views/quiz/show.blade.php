<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Kuis · {{ $topic->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <p class="text-sm text-gray-500">
                <a href="{{ route('courses.index') }}" class="hover:underline">Mata Kuliah</a> /
                <a href="{{ route('courses.show', $topic->course) }}"
                    class="hover:underline">{{ $topic->course->name }}</a> /
                Kuis
            </p>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-xl font-bold text-gray-800">{{ $topic->title }}</h3>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $questions->count() }} soal pilihan ganda. Pilih satu jawaban untuk setiap soal.
                </p>
                @if ($lastAttempt)
                    <p class="text-sm text-indigo-600 mt-2">
                        Nilai percobaan terakhirmu: <b>@score($lastAttempt->score)</b>
                    </p>
                @endif
            </div>

            <form method="POST" action="{{ route('quiz.submit', $topic) }}" class="space-y-6">
                @csrf

                @foreach ($questions as $i => $question)
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <p class="font-semibold text-gray-800 mb-3">{{ $i + 1 }}. {{ $question->text }}</p>

                        <div class="space-y-2">
                            @foreach ($question->choices as $choice)
                                <label
                                    class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                    <input type="radio" name="answers[{{ $question->id }}]"
                                        value="{{ $choice->id }}" required class="text-indigo-600">
                                    <span class="text-gray-700">{{ $choice->text }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="text-right">
                    <button type="submit"
                        class="px-6 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                        Kumpulkan Jawaban
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
