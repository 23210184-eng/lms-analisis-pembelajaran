<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Pilihan Jawaban
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl space-y-6 sm:px-6 lg:px-8">

            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Edit Pilihan Jawaban
                    </h1>
                    <p class="mt-2 rounded-lg bg-gray-50 p-4 text-sm text-gray-600 dark:bg-gray-900/40 dark:text-gray-400">
                        Pertanyaan: {{ $question->question }}
                    </p>
                </div>

                <form action="{{ route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $option]) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="option" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Pilihan Jawaban
                        </label>

                        <input type="text"
                            name="option"
                            id="option"
                            value="{{ old('option', $option->option) }}"
                            required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">

                        @error('option')
                            <p id="option-error" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <label for="is_correct" class="flex items-start gap-3">
                            <input type="checkbox"
                                name="is_correct"
                                id="is_correct"
                                value="1"
                                @checked(old('is_correct', $option->is_correct))
                                class="mt-0.5 h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900">

                            <span>
                                <span class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Jadikan sebagai jawaban benar
                                </span>
                                <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">
                                    Tandai hanya jika pilihan ini adalah jawaban yang tepat.
                                </span>
                            </span>
                        </label>

                        @error('is_correct')
                            <p id="is-correct-error" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                            Update Pilihan
                        </button>

                        <a href="{{ route('courses.quizzes.questions.options.index', [$course, $quiz, $question]) }}"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                            Batal
                        </a>
                    </div>
                </form>
            </section>

            <div>
                <a href="{{ route('courses.quizzes.questions.options.index', [$course, $quiz, $question]) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-500 dark:text-emerald-400">
                    &larr; Kembali ke daftar pilihan jawaban
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
