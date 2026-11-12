<x-student-dashboard-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Kelas
        </h2>
    </x-slot>

    <x-page-header title="{{ $course->name }}" subtitle="{{ $course->code }} · {{ $course->lecturer?->name ?? 'Belum ditentukan' }}" />
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                {{-- Informasi mata kuliah --}}
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $course->name }}
                </h1>

                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Kode Mata Kuliah: {{ $course->code }}
                </p>

                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Dosen: {{ $course->lecturer?->name ?? 'Belum ditentukan' }}
                </p>

                @if ($course->lecturer?->email)
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Email Dosen:
                        <a href="mailto:{{ $course->lecturer->email }}"
                            class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                            {{ $course->lecturer->email }}
                        </a>
                    </p>
                @endif

                @if ($course->description)
                    <p class="mt-4 text-gray-700 dark:text-gray-300">
                        {{ $course->description }}
                    </p>
                @endif

                <hr class="my-6 border-gray-200 dark:border-gray-700">

                {{-- Materi --}}
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                    Materi
                </h2>

                <div class="mt-4 space-y-3">

                    @forelse ($course->materials as $material)

                        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
<a
    href="{{ route('mahasiswa.materials.show', $material) }}"
    class="font-semibold text-blue-600 hover:text-blue-800"
>
    {{ $material->title }}
</a>
                            @if ($material->competency)
                                <p class="mt-1 text-sm text-blue-600 dark:text-blue-300">
                                    Kompetensi:
                                    {{ $material->competency->name }}
                                </p>
                            @endif

                            @if ($material->description)
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $material->description }}
                                </p>
                            @endif

                        </div>

                    @empty

                        <p class="text-gray-600 dark:text-gray-400">
                            Belum ada materi pembelajaran.
                        </p>

                    @endforelse

                </div>

                {{-- Kuis --}}
                <h2 class="mt-8 text-xl font-semibold text-gray-900 dark:text-white">
                    Kuis
                </h2>

                <div class="mt-4 space-y-3">

                    @forelse ($course->quizzes as $quiz)

                        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">

                            <h3 class="font-semibold text-gray-900 dark:text-white">
                                {{ $quiz->title }}
                            </h3>

                            @if ($quiz->description)
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $quiz->description }}
                                </p>
                            @endif

                            @if ($quiz->relationLoaded('questions'))
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ $quiz->questions->count() }} soal</p>
                            @endif
                            <div class="mt-4">
                                <a
                                    href="{{ route('mahasiswa.quizzes.take', $quiz) }}"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-blue-500"
                                >
                                    Mulai Kuis
                                </a>
                            </div>

                        </div>

                    @empty

                        <p class="text-gray-600 dark:text-gray-400">
                            Belum ada kuis.
                        </p>

                    @endforelse

                </div>

                <div class="mt-8">
                    <a
                        href="{{ route('mahasiswa.courses.index') }}"
                        class="text-blue-600 hover:text-blue-800"
                    >
                        &larr; Kembali ke daftar mata kuliah
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-student-dashboard-layout>
