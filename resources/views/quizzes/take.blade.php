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

                <form action="{{ route('mahasiswa.quizzes.submit', $quiz) }}"
                      method="POST">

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

                    @if ($quiz->questions->count() > 0)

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
