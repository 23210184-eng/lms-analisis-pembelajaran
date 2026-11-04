<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $course->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Informasi Mata Kuliah --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-8">
                <div class="flex flex-wrap items-start justify-between gap-6">

                    <div class="min-w-0">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                            {{ $course->name }}
                        </h1>

                        <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                            Kode Mata Kuliah: {{ $course->code }}
                        </p>

                        @if ($course->description)
                            <p class="mt-5 max-w-3xl text-gray-700 dark:text-gray-300 leading-relaxed">
                                {{ $course->description }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('courses.edit', $course) }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-700 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-gray-700">
                            Edit Mata Kuliah
                        </a>

                        <form method="POST" action="{{ route('courses.destroy', $course) }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-red-500">
                                Hapus Mata Kuliah
                            </button>
                        </form>
                    </div>

                </div>
            </div>

            {{-- Kelola Pembelajaran --}}
            <div>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                    Kelola Pembelajaran
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Pilih bagian di bawah ini untuk mengatur isi mata kuliah.
                </p>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 flex flex-col">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Kompetensi
                        </p>
                        <p class="mt-2 text-4xl font-bold text-indigo-600">
                            {{ $course->competencies_count }}
                        </p>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Capaian pembelajaran yang diukur.
                        </p>

                        <a href="{{ route('courses.competencies.index', $course) }}"
                            class="mt-6 inline-block text-center px-4 py-3 bg-indigo-600 text-white rounded-md font-semibold text-sm hover:bg-indigo-500">
                            Kelola Kompetensi
                        </a>
                    </div>

                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 flex flex-col">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Materi
                        </p>
                        <p class="mt-2 text-4xl font-bold text-blue-600">
                            {{ $course->materials_count }}
                        </p>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Bahan belajar untuk mahasiswa.
                        </p>

                        <a href="{{ route('courses.materials.index', $course) }}"
                            class="mt-6 inline-block text-center px-4 py-3 bg-blue-600 text-white rounded-md font-semibold text-sm hover:bg-blue-500">
                            Kelola Materi
                        </a>
                    </div>

                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 flex flex-col">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Kuis
                        </p>
                        <p class="mt-2 text-4xl font-bold text-green-600">
                            {{ $course->quizzes_count }}
                        </p>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Evaluasi beserta soal dan pilihan jawaban.
                        </p>

                        <a href="{{ route('courses.quizzes.index', $course) }}"
                            class="mt-6 inline-block text-center px-4 py-3 bg-green-600 text-white rounded-md font-semibold text-sm hover:bg-green-500">
                            Kelola Kuis
                        </a>
                    </div>

                </div>
            </div>

            {{-- Mahasiswa Peserta --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">
                        Mahasiswa Peserta
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Lihat daftar mahasiswa yang mengikuti mata kuliah ini beserta perkembangan kemampuannya.
                    </p>
                </div>

                <a href="{{ route('courses.students.index', $course) }}"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500">
                    Lihat Daftar Mahasiswa
                </a>
            </div>

            {{-- Rekap Nilai --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">
                        Rekap Nilai Mahasiswa
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Lihat hasil pengerjaan kuis mahasiswa khusus untuk mata kuliah ini.
                    </p>
                </div>

                <a href="{{ route('dosen.grades.index', ['course' => $course->id]) }}"
                    class="inline-flex items-center rounded-md bg-gray-700 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-600">
                    Lihat Rekap Nilai Mata Kuliah
                </a>
            </div>

            <div class="pt-2">
                <a href="{{ route('courses.index') }}" class="text-blue-600 hover:text-blue-800">
                    &larr; Kembali ke daftar mata kuliah
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
