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

            {{-- Tambah topik --}}
            <form method="POST" action="{{ route('lecturer.topics.store', $course) }}"
                class="bg-white shadow-sm rounded-lg p-6 flex flex-wrap gap-3 items-end">
                @csrf
                <div class="flex-1 min-w-[220px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Topik baru</label>
                    <input type="text" name="title" required maxlength="150"
                        placeholder="Contoh: Routing dan Controller" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700">
                    Tambah Topik
                </button>
            </form>

            @forelse ($topics as $topic)
                <div class="bg-white shadow-sm rounded-lg p-6" x-data="{ editing: false, adding: false }">

                    {{-- Judul topik --}}
                    <div x-show="!editing" class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-xs text-gray-400">
                                Topik {{ $topic->order }} · {{ $topic->materials->count() }} materi ·
                                {{ $topic->questions_count }} soal kuis
                            </p>
                            <h4 class="text-lg font-bold text-gray-800">{{ $topic->title }}</h4>
                        </div>
                        <div class="flex gap-2 text-sm">
                            <button type="button" @click="editing = true"
                                class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">Ubah</button>
                            <form method="POST" action="{{ route('lecturer.topics.destroy', $topic) }}"
                                onsubmit="return confirm('Hapus topik ini beserta semua materi, soal, dan riwayat kuisnya?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 rounded bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                            </form>
                        </div>
                    </div>

                    {{-- Form ubah topik --}}
                    <form x-show="editing" style="display: none;" method="POST"
                        action="{{ route('lecturer.topics.update', $topic) }}" class="flex flex-wrap gap-3 items-end">
                        @csrf @method('PUT')
                        <div class="w-24">
                            <label class="block text-xs text-gray-500 mb-1">Urutan</label>
                            <input type="number" name="order" value="{{ $topic->order }}" min="1"
                                max="99" required class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-xs text-gray-500 mb-1">Judul topik</label>
                            <input type="text" name="title" value="{{ $topic->title }}" required maxlength="150"
                                class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <button
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold">Simpan</button>
                        <button type="button" @click="editing = false"
                            class="px-4 py-2 bg-gray-100 rounded-lg text-sm">Batal</button>
                    </form>

                    {{-- Daftar materi --}}
                    <ul class="mt-4 divide-y">
                        @forelse ($topic->materials as $material)
                            <li class="flex items-center gap-3 py-2">
                                <span
                                    class="text-xs uppercase px-2 py-0.5 rounded bg-indigo-50 text-indigo-600 font-semibold">
                                    {{ $material->type }}
                                </span>
                                <span class="text-sm text-gray-800">{{ $material->title }}</span>
                                <div class="ml-auto flex gap-2 text-sm">
                                    <a href="{{ route('lecturer.materials.edit', $material) }}"
                                        class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">Ubah</a>
                                    <form method="POST" action="{{ route('lecturer.materials.destroy', $material) }}"
                                        onsubmit="return confirm('Hapus materi ini?')">
                                        @csrf @method('DELETE')
                                        <button
                                            class="px-3 py-1 rounded bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="py-2 text-sm text-gray-400">Belum ada materi di topik ini.</li>
                        @endforelse
                    </ul>

                    {{-- Tambah materi --}}
                    <button type="button" @click="adding = !adding"
                        class="mt-3 text-sm text-indigo-600 hover:underline">
                        <span x-text="adding ? 'Tutup form' : '+ Tambah materi'"></span>
                    </button>

                    <form x-show="adding" style="display: none;" method="POST"
                        action="{{ route('lecturer.materials.store', $topic) }}" class="mt-3 space-y-3 border-t pt-4">
                        @csrf
                        <div class="grid md:grid-cols-3 gap-3">
                            <div class="md:col-span-2">
                                <label class="block text-xs text-gray-500 mb-1">Judul materi</label>
                                <input type="text" name="title" required maxlength="150"
                                    class="w-full rounded-lg border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Jenis</label>
                                <select name="type" class="w-full rounded-lg border-gray-300 text-sm">
                                    @foreach ($types as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Isi materi (teks, atau tautan untuk
                                video/PDF)</label>
                            <textarea name="content" rows="5" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                        </div>
                        <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold">
                            Simpan Materi
                        </button>
                    </form>
                </div>
            @empty
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Belum ada topik. Tambahkan topik pertama di atas.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
