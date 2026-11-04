@php($quizIncomplete = $quiz->questions->contains(fn ($question) => $question->options->isEmpty()))

<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $quiz->title }}
                </h1>

                @if ($quiz->description)
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        {{ $quiz->description }}
                    </p>
                @endif

                @if (session('success'))
                    <div class="mt-4 p-4 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mt-4 p-4 bg-red-100 text-red-800 rounded" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($quizIncomplete)
                    <div class="mt-4 p-4 bg-yellow-100 text-yellow-800 rounded" role="alert">
                        Kuis ini belum dapat dikerjakan karena ada soal yang belum memiliki pilihan jawaban.
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 p-4 bg-red-100 text-red-800 rounded" role="alert">
                        <p class="font-semibold">Jawaban belum lengkap atau tidak valid.</p>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('mahasiswa.quizzes.submit', $quiz) }}"
                    method="POST"
                    onsubmit="this.querySelector('button[type=submit]').disabled = true">

                    @csrf

                    <div class="mt-8 space-y-8">

                        @forelse ($quiz->questions as $question)

                            <div class="border-b border-gray-200 dark:border-gray-700 pb-6">

                                <p class="font-semibold text-gray-900 dark:text-white">
                                    {{ $loop->iteration }}.
                                    {{ $question->question }}
                                </p>

                                @if ($question->competency)
                                    <p class="text-sm text-gray-500 mt-1">
                                        Kompetensi:
                                        {{ $question->competency->name }}
                                    </p>
                                @endif

                                <div class="mt-4">

                                    @foreach ($question->options as $option)

                                        <label class="flex items-center gap-3 mb-2 cursor-pointer">

                                            <input
                                                type="radio"
                                                name="question_{{ $question->id }}"
                                                value="{{ $option->id }}"
                                                @checked((string) old('question_'.$question->id) === (string) $option->id)
                                                required
                                                style="width: 18px; height: 18px;"
                                            >

                                            <span class="text-gray-700 dark:text-gray-300">
                                                {{ $option->option }}
                                            </span>

                                        </label>

                                    @endforeach

                                </div>

                            </div>

                        @empty

                            <p class="text-gray-600 dark:text-gray-400">
                                Belum ada pertanyaan untuk kuis ini.
                            </p>

                        @endforelse

                    </div>

                    @if ($quiz->questions->count() > 0 && ! $quizIncomplete)

                        <div class="mt-8">

                            <button
                                type="submit"
                                style="background-color: #2563eb; color: white; padding: 10px 20px; border-radius: 6px; font-weight: 600;"
                            >
                                Submit Kuis
                            </button>

                        </div>

                    @endif

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
