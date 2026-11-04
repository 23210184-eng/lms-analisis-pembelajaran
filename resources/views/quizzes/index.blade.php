@php($isLecturer = Auth::user()?->role === 'dosen')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Kuis - {{ $course->name }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8">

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
                            Daftar Kuis
                        </h1>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Mata Kuliah: {{ $course->name }}
                        </p>
                    </div>

                    @if ($isLecturer)
                        <a href="{{ route('courses.quizzes.create', $course) }}"
                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                            + Tambah Kuis
                        </a>
                    @endif
                </div>

                @if ($quizzes->isEmpty())
                    <div class="mt-6 rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                        <h2 class="font-semibold text-gray-900 dark:text-white">
                            Belum ada kuis
                        </h2>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Belum ada kuis pada mata kuliah ini.
                        </p>
                    </div>
                @else
                    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        @foreach ($quizzes as $quiz)
                            <article class="flex flex-col rounded-lg border border-gray-200 p-5 dark:border-gray-700">
                                <div class="min-w-0">
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        {{ $quiz->title }}
                                    </h2>

                                    @if ($quiz->description)
                                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                            {{ $quiz->description }}
                                        </p>
                                    @else
                                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-500">
                                            Belum ada deskripsi kuis.
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-auto flex flex-wrap items-center gap-2 pt-5">
                                    @if ($isLecturer)
                                        <a href="{{ route('courses.quizzes.questions.index', [$course, $quiz]) }}"
                                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                            Kelola Soal
                                        </a>

                                        <a href="{{ route('courses.quizzes.edit', [$course, $quiz]) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                                            Edit
                                        </a>

                                        <form action="{{ route('courses.quizzes.destroy', [$course, $quiz]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kuis ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('mahasiswa.quizzes.take', $quiz) }}"
                                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                            Mulai Kuis
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <div>
                <a href="{{ $isLecturer ? route('courses.show', $course) : route('mahasiswa.courses.show', $course) }}"
                    class="text-sm font-semibold text-emerald-600 hover:text-emerald-500 dark:text-emerald-400">
                    &larr; Kembali ke mata kuliah
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
