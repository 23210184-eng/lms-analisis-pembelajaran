<x-student-dashboard-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Materi
        </h2>
    </x-slot>

    <x-page-header title="{{ $material->title }}" />
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $material->title }}
                </h1>

                @if ($material->competency)
                    <p class="mt-2 text-blue-600 dark:text-blue-300">
                        Kompetensi:
                        {{ $material->competency->name }}
                    </p>
                @endif

                @if ($material->description)
                    <div class="mt-6">
                        <h3 class="font-semibold text-gray-900 dark:text-white">
                            Deskripsi
                        </h3>

                        <p class="mt-2 text-gray-700 dark:text-gray-300">
                            {{ $material->description }}
                        </p>
                    </div>
                @endif

                @if ($material->content)
                    <div class="mt-6">
                        <h3 class="font-semibold text-gray-900 dark:text-white">
                            Isi Materi
                        </h3>

                        <div class="mt-2 max-w-[720px] text-gray-700 dark:text-gray-300 whitespace-pre-line">
                            {{ $material->content }}
                        </div>
                    </div>
                @endif

                <div class="mt-8">
                    <a
                        href="{{ route('mahasiswa.courses.show', $material->course_id) }}"
                        class="text-blue-600 hover:text-blue-800"
                    >
                        &larr; Kembali ke kelas
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-student-dashboard-layout>
