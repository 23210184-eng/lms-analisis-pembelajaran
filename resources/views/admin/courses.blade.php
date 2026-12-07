<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Kelola Mata Kuliah</h2>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @include('admin.partials.messages')

        <div class="bg-white border rounded-xl p-5">
            <h3 class="font-semibold mb-4">Tambah Mata Kuliah</h3>

            <form method="POST" action="{{ route('admin.courses.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @csrf
                <input name="code" value="{{ old('code') }}" required placeholder="Kode mata kuliah"
                    class="rounded-lg border-gray-300">
                <input name="name" value="{{ old('name') }}" required placeholder="Nama mata kuliah"
                    class="rounded-lg border-gray-300">
                <div class="flex gap-2">
                    <select name="lecturer_id" class="rounded-lg border-gray-300 flex-1">
                        <option value="">Belum ditentukan</option>
                        @foreach ($lecturers as $lecturer)
                            <option value="{{ $lecturer->id }}">{{ $lecturer->name }}</option>
                        @endforeach
                    </select>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">Tambah</button>
                </div>
            </form>
        </div>

        <div class="bg-white border rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left px-4 py-3">Kode</th>
                            <th class="text-left px-4 py-3">Mata Kuliah</th>
                            <th class="text-left px-4 py-3">Dosen</th>
                            <th class="text-left px-4 py-3">Data Terkait</th>
                            <th class="text-left px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($courses as $course)
                            <tr>
                                <td class="px-4 py-4 font-medium">{{ $course->code }}</td>
                                <td class="px-4 py-4">{{ $course->name }}</td>
                                <td class="px-4 py-4">{{ $course->lecturer?->name ?? 'Belum ditentukan' }}</td>
                                <td class="px-4 py-4 text-gray-600">
                                    {{ $course->topics_count }} topik ·
                                    {{ $course->students_count }} mahasiswa ·
                                    {{ $course->assignments_count }} tugas
                                </td>
                                <td class="px-4 py-4 min-w-80">
                                    <form method="POST" action="{{ route('admin.courses.update', $course) }}"
                                        class="space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <input name="code" value="{{ $course->code }}" required
                                            class="rounded border-gray-300 text-sm w-full">
                                        <input name="name" value="{{ $course->name }}" required
                                            class="rounded border-gray-300 text-sm w-full">
                                        <select name="lecturer_id" class="rounded border-gray-300 text-sm w-full">
                                            <option value="">Belum ditentukan</option>
                                            @foreach ($lecturers as $lecturer)
                                                <option value="{{ $lecturer->id }}" @selected($course->lecturer_id == $lecturer->id)>
                                                    {{ $lecturer->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button class="px-3 py-2 bg-blue-600 text-white rounded">
                                            Simpan Perubahan
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                        class="mt-2" onsubmit="return confirm('Yakin menghapus mata kuliah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-2 bg-red-600 text-white rounded">
                                            Hapus Mata Kuliah
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada mata kuliah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">{{ $courses->links() }}</div>
        </div>
    </div>
</x-app-layout>
