<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Kompetensi - {{ $course->name }}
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
                            Daftar Kompetensi
                        </h1>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Mata Kuliah: {{ $course->name }}
                        </p>
                    </div>

                    <a href="{{ route('courses.competencies.create', $course) }}"
                        class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        + Tambah Kompetensi
                    </a>
                </div>

                @if ($competencies->isEmpty())
                    <div class="mt-6 rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                        <h2 class="font-semibold text-gray-900 dark:text-white">
                            Belum ada kompetensi
                        </h2>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Belum ada kompetensi untuk mata kuliah ini.
                        </p>
                    </div>
                @else
                    <div class="mt-6 space-y-4">
                        @foreach ($competencies as $competency)
                            <article class="rounded-lg border border-gray-200 p-5 dark:border-gray-700">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                            {{ $competency->name }}
                                        </h2>

                                        @if ($competency->description)
                                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                                {{ $competency->description }}
                                            </p>
                                        @else
                                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-500">
                                                Belum ada deskripsi kompetensi.
                                            </p>
                                        @endif
                                    </div>

                                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                                        <a href="{{ route('courses.competencies.edit', [$course, $competency]) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            action="{{ route('courses.competencies.destroy', [$course, $competency]) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus kompetensi ini?')">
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
                <a href="{{ route('courses.show', $course) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-500 dark:text-emerald-400">
                    &larr; Kembali ke mata kuliah
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
