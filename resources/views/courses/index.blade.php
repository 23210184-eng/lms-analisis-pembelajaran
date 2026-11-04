<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Mata Kuliah
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Mata Kuliah Saya</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Kelola mata kuliah, materi, dan kuis yang Anda ampu.
                    </p>
                </div>

                <a href="{{ route('courses.create') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500">
                    + Tambah Mata Kuliah
                </a>
            </div>

            @if (session('error'))
                <div class="rounded-lg bg-red-100 p-4 text-red-800 dark:bg-red-900/40 dark:text-red-200">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="rounded-lg bg-green-100 p-4 text-green-800 dark:bg-green-900/40 dark:text-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                @forelse ($courses as $course)
                    <article class="flex h-full flex-col rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    {{ $course->code }}
                                </span>
                                <h2 class="mt-3 text-lg font-semibold text-gray-900 dark:text-white">
                                    {{ $course->name }}
                                </h2>
                            </div>

                            <a href="{{ route('courses.edit', $course) }}"
                                class="shrink-0 rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                                Edit
                            </a>
                        </div>

                        @if ($course->description)
                            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                                {{ $course->description }}
                            </p>
                        @endif

                        <div class="mt-auto pt-6">
                            <a href="{{ route('courses.show', $course) }}"
                                class="inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500">
                                Detail Mata Kuliah
                            </a>

                            <div class="mt-2 grid grid-cols-2 gap-2">
                                <a href="{{ route('courses.materials.index', $course) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                                    Kelola Materi
                                </a>
                                <a href="{{ route('courses.quizzes.index', $course) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                                    Kelola Kuis
                                </a>
                            </div>

                            <form method="POST" action="{{ route('courses.destroy', $course) }}" class="mt-2">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="inline-flex w-full items-center justify-center rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50 dark:border-red-800 dark:text-red-300 dark:hover:bg-red-900/30"
                                    onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                    Hapus Mata Kuliah
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center dark:border-gray-600 dark:bg-gray-800 lg:col-span-2">
                        <h2 class="font-semibold text-gray-900 dark:text-white">Belum memiliki mata kuliah</h2>
                        <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                            Tambahkan mata kuliah pertama untuk mulai mengelola kompetensi, materi, dan kuis.
                        </p>
                        <a href="{{ route('courses.create') }}"
                            class="mt-5 inline-flex items-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500">
                            Tambah Mata Kuliah
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
