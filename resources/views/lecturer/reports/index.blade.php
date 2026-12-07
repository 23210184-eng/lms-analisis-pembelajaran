
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Laporan Pembelajaran</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Laporan Mata Kuliah</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Pilih mata kuliah untuk melihat dan mengunduh laporan hasil pembelajaran.
                </p>
            </div>

            @forelse ($courses as $course)
                <div class="bg-white shadow-sm rounded-lg p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold text-indigo-600">{{ $course->code }}</p>
                        <h4 class="font-semibold text-gray-800 mt-1">{{ $course->name }}</h4>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $course->students()->count() }} mahasiswa terdaftar
                        </p>
                    </div>

                    <a href="{{ route('lecturer.reports.show', $course) }}"
                       class="inline-flex justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                        Lihat Laporan
                    </a>
                </div>
            @empty
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Belum ada mata kuliah yang diampu.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>

