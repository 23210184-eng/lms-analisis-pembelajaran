<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Kelola Mata Kuliah</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if ($courses->isEmpty())
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Kamu belum mengampu mata kuliah mana pun.
                </div>
            @else
                <div class="grid md:grid-cols-2 gap-6">
                    @foreach ($courses as $course)
                        <div class="bg-white shadow-sm rounded-lg p-6">
                            <p class="text-xs font-semibold text-indigo-600">{{ $course->code }}</p>
                            <h3 class="text-lg font-bold text-gray-800">{{ $course->name }}</h3>

                            <div class="grid grid-cols-3 gap-3 mt-4 text-center">
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="text-xl font-bold text-gray-800">{{ $course->topics_count }}</p>
                                    <p class="text-xs text-gray-500">Topik</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="text-xl font-bold text-gray-800">{{ $course->materials_total }}</p>
                                    <p class="text-xs text-gray-500">Materi</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="text-xl font-bold text-gray-800">{{ $course->questions_total }}</p>
                                    <p class="text-xs text-gray-500">Soal</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="text-xl font-bold text-gray-800">{{ $course->assignments_count }}</p>
                                    <p class="text-xs text-gray-500">Tugas</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3 col-span-2">
                                    <p class="text-xl font-bold text-gray-800">{{ $course->students_count }}</p>
                                    <p class="text-xs text-gray-500">Mahasiswa</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2 mt-5 text-sm">
                                <a href="{{ route('lecturer.topics.index', $course) }}"
                                    class="px-3 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                                    Topik & Materi
                                </a>
                                <a href="{{ route('lecturer.assignments.index', $course) }}"
                                    class="px-3 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200">
                                    Tugas
                                </a>
                                <a href="{{ route('lecturer.questions.index', $course) }}"
                                    class="px-3 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200">
                                    Bank Soal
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
    </div>
</x-app-layout>
