<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Pertanyaan - {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/40 dark:text-green-200" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/40 dark:text-red-200" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            Daftar Pertanyaan
                        </h1>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Kuis: {{ $quiz->title }}
                        </p>
                    </div>

                    <a href="{{ route('courses.quizzes.questions.create', [$course, $quiz]) }}"
                        class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        + Tambah Pertanyaan
                    </a>
                </div>

                @if ($questions->isEmpty())
                    <div class="mt-6 rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                        <h2 class="font-semibold text-gray-900 dark:text-white">
                            Belum ada pertanyaan
                        </h2>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Belum ada pertanyaan pada kuis ini.
                        </p>
                    </div>
                @else
                    <div class="mt-6 space-y-4">
                        @foreach ($questions as $question)
                            <article class="rounded-lg border border-gray-200 p-5 dark:border-gray-700">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="flex min-w-0 gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                                            {{ $loop->iteration }}
                                        </span>

                                        <div class="min-w-0">
                                            <h2 class="font-semibold text-gray-900 dark:text-white">
                                                {{ $question->question }}
                                            </h2>

                                            @if ($question->competency)
                                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                                    Kompetensi:
                                                    <span class="font-medium text-indigo-600 dark:text-indigo-400">
                                                        {{ $question->competency->name }}
                                                    </span>
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                                        <a href="{{ route('courses.quizzes.questions.options.index', [$course, $quiz, $question]) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                                            Pilihan Jawaban
                                        </a>

                                        <a href="{{ route('courses.quizzes.questions.edit', [$course, $quiz, $question]) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                                            Edit
                                        </a>

                                        <form action="{{ route('courses.quizzes.questions.destroy', [$course, $quiz, $question]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pertanyaan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <div>
                <a href="{{ route('courses.quizzes.index', $course) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-500 dark:text-emerald-400">
                    &larr; Kembali ke daftar kuis
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
