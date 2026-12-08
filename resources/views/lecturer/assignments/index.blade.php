<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="text-indigo-600 hover:underline">Kelola Mata Kuliah</a>
                <span class="mx-1">/</span>
                {{ $course->name }}
            </p>
            <div class="mt-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Tugas</h1>
                    <p class="mt-1 text-sm text-gray-500">Atur batas waktu tugas untuk mahasiswa.</p>
                </div>
                <a href="{{ route('lecturer.assignments.create', $course) }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                    + Tambah Tugas
                </a>
            </div>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            @if ($assignments->isEmpty())
                <div class="p-6 text-gray-500">Belum ada tugas untuk mata kuliah ini.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 font-semibold w-16">No.</th>
                                <th class="px-5 py-3 font-semibold">Judul Tugas</th>
                                <th class="px-5 py-3 font-semibold">Batas Pengumpulan</th>
                                <th class="px-5 py-3 font-semibold">Status</th>
                                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($assignments as $index => $assignment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4 text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-5 py-4 font-medium text-gray-900">{{ $assignment->title }}</td>
                                    <td class="px-5 py-4 text-gray-700">
                                        {{ $assignment->due_date->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($assignment->due_date->isPast())
                                            <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                                                Lewat
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                Akan datang
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <a href="{{ route('lecturer.assignments.edit', $assignment) }}"
                                                class="px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold hover:bg-gray-200">
                                                Ubah
                                            </a>
                                            <form method="POST" action="{{ route('lecturer.assignments.destroy', $assignment) }}"
                                                onsubmit="return confirm('Hapus tugas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <p class="text-xs text-gray-500">
            Tugas yang belum lewat otomatis muncul di bagian Deadline Terdekat pada Beranda mahasiswa.
        </p>
    </div>
</x-app-layout>
