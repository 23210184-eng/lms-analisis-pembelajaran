<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Materi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">

                <h1 class="text-2xl font-bold">
                    {{ $material->title }}
                </h1>

                @if($material->competency)
                    <p class="mt-2 text-blue-600">
                        Kompetensi:
                        {{ $material->competency->name }}
                    </p>
                @endif

                @if($material->description)
                    <div class="mt-4">
                        <h3 class="font-semibold">
                            Deskripsi
                        </h3>

                        <p class="mt-2">
                            {{ $material->description }}
                        </p>
                    </div>
                @endif

                @if($material->content)
                    <div class="mt-6">
                        <h3 class="font-semibold">
                            Isi Materi
                        </h3>

                        <div class="mt-2">
                            {!! nl2br(e($material->content)) !!}
                        </div>
                    </div>
                @endif

                <div class="mt-8">
                    <a
                        href="{{ route('mahasiswa.courses.show', $material->course_id) }}"
                        class="text-blue-600"
                    >
                        &larr; Kembali ke kelas
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
