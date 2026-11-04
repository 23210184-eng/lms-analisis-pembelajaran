<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Pertanyaan
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl space-y-6 sm:px-6 lg:px-8">

            @if ($competencies->isEmpty())
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-800 dark:bg-amber-900/40 dark:text-amber-200" role="alert">
                    Pertanyaan memerlukan kompetensi. Buat kompetensi terlebih dahulu sebelum menyimpan perubahan.
                    <a href="{{ route('courses.competencies.create', $course) }}" class="font-semibold underline hover:no-underline">
                        Tambah kompetensi
                    </a>
                </div>
            @endif

            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Edit Pertanyaan
                    </h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Kuis: {{ $quiz->title }}
                    </p>
                </div>

                <form action="{{ route('courses.quizzes.questions.update', [$course, $quiz, $question]) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="question" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Pertanyaan
                        </label>

                        <textarea name="question"
                            id="question"
                            rows="5"
                            required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">{{ old('question', $question->question) }}</textarea>

                        @error('question')
                            <p id="question-error" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="competency_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Kompetensi
                        </label>

                        <select name="competency_id"
                            id="competency_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                            <option value="">-- Pilih Kompetensi --</option>
                            @foreach ($competencies as $competency)
                                <option value="{{ $competency->id }}" @selected(old('competency_id', $question->competency_id) == $competency->id)>
                                    {{ $competency->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('competency_id')
                            <p id="competency-id-error" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit"
                            @disabled($competencies->isEmpty())
                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 dark:focus:ring-offset-gray-800">
                            Update Pertanyaan
                        </button>

                        <a href="{{ route('courses.quizzes.questions.index', [$course, $quiz]) }}"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                            Batal
                        </a>
                    </div>
                </form>
            </section>

            <div>
                <a href="{{ route('courses.quizzes.questions.index', [$course, $quiz]) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-500 dark:text-emerald-400">
                    &larr; Kembali ke daftar pertanyaan
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
