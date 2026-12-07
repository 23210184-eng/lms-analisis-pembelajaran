<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $course->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="hover:underline">Kelola Mata Kuliah</a> /
                {{ $course->name }}
            </p>

            @include('lecturer.courses._tabs')
            @include('lecturer._alerts')

            {{-- Tambah tugas --}}
            <form method="POST" action="{{ route('lecturer.assignments.store', $course) }}"
                class="bg-white shadow-sm rounded-lg p-6 flex flex-wrap gap-3 items-end">
                @csrf
                <div class="flex-1 min-w-[220px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul tugas</label>
                    <input type="text" name="title" required maxlength="150"
                        class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Batas pengumpulan</label>
                    <input type="datetime-local" name="due_date" required class="rounded-lg border-gray-300 text-sm">
                </div>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700">
                    Tambah Tugas
                </button>
            </form>

            {{-- Daftar tugas --}}
            @forelse ($assignments as $a)
                <div class="bg-white shadow-sm rounded-lg p-5" x-data="{ editing: false }">

                    <div x-show="!editing" class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $a->title }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $a->due_date->translatedFormat('d M Y, H:i') }}
                                @if ($a->due_date->isPast())
                                    <span
                                        class="ml-1 px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 text-xs">Lewat</span>
                                @else
                                    <span class="ml-1 px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-xs">Akan
                                        datang</span>
                                @endif
                            </p>
                        </div>
                        <div class="flex gap-2 text-sm">
                            <button type="button" @click="editing = true"
                                class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">Ubah</button>
                            <form method="POST" action="{{ route('lecturer.assignments.destroy', $a) }}"
                                onsubmit="return confirm('Hapus tugas ini?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 rounded bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                            </form>
                        </div>
                    </div>

                    <form x-show="editing" style="display: none;" method="POST"
                        action="{{ route('lecturer.assignments.update', $a) }}" class="flex flex-wrap gap-3 items-end">
                        @csrf @method('PUT')
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-xs text-gray-500 mb-1">Judul tugas</label>
                            <input type="text" name="title" value="{{ $a->title }}" required maxlength="150"
                                class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Batas pengumpulan</label>
                            <input type="datetime-local" name="due_date"
                                value="{{ $a->due_date->format('Y-m-d\TH:i') }}" required
                                class="rounded-lg border-gray-300 text-sm">
                        </div>
                        <button
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold">Simpan</button>
                        <button type="button" @click="editing = false"
                            class="px-4 py-2 bg-gray-100 rounded-lg text-sm">Batal</button>
                    </form>
                </div>
            @empty
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">Belum ada tugas.</div>
            @endforelse

            <p class="text-xs text-gray-400">
                Tugas yang belum lewat otomatis muncul di bagian "Deadline Terdekat" pada Beranda mahasiswa.
            </p>
        </div>
    </div>
</x-app-layout>
