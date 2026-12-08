<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Mata Kuliah</h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola topik, materi, tugas, bank soal, dan mahasiswa pada mata kuliah yang kamu ampu.
            </p>
        </div>

        @include('lecturer._alerts')

        @if ($courses->isEmpty())
            <div class="bg-white rounded-xl border border-gray-200 p-6 text-gray-500">
                Kamu belum mengampu mata kuliah mana pun.
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                @foreach ($courses as $course)
                    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">
                                    {{ $course->code }}
                                </p>
                                <h2 class="mt-1 text-lg font-bold text-gray-900">{{ $course->name }}</h2>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 mt-5 text-center">
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xl font-bold text-gray-900">{{ $course->topics_count }}</p>
                                <p class="text-xs text-gray-500">Topik</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xl font-bold text-gray-900">{{ $course->materials_total }}</p>
                                <p class="text-xs text-gray-500">Materi</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xl font-bold text-gray-900">{{ $course->questions_total }}</p>
                                <p class="text-xs text-gray-500">Soal</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xl font-bold text-gray-900">{{ $course->assignments_count }}</p>
                                <p class="text-xs text-gray-500">Tugas</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3 col-span-2 sm:col-span-1">
                                <p class="text-xl font-bold text-gray-900">{{ $course->students_count }}</p>
                                <p class="text-xs text-gray-500">Mahasiswa</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mt-5 text-sm">
                            <a href="{{ route('lecturer.topics.index', $course) }}"
                                class="px-3 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                                Topik &amp; Materi
                            </a>
                            <a href="{{ route('lecturer.assignments.index', $course) }}"
                                class="px-3 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200">
                                Tugas
                            </a>
                            <a href="{{ route('lecturer.questions.index', $course) }}"
                                class="px-3 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200">
                                Bank Soal &amp; Kuis
                            </a>
                            <a href="{{ route('lecturer.students.index', $course) }}"
                                class="px-3 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200">
                                Mahasiswa
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
