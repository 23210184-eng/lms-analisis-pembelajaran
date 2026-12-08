<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="text-indigo-600 hover:underline">Kelola Mata Kuliah</a>
                <span class="mx-1">/</span>
                <a href="{{ route('lecturer.topics.index', $course) }}" class="text-indigo-600 hover:underline">{{ $course->name }}</a>
                <span class="mx-1">/</span>
                {{ $topic->title }}
            </p>
            <div class="mt-3 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Topik {{ $topic->order }}</p>
                    <h1 class="mt-1 text-2xl font-bold text-gray-900">{{ $topic->title }}</h1>
                    <p class="mt-1 text-sm text-gray-500">Kelola materi dan soal kuis untuk topik ini.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('lecturer.topics.edit', $topic) }}"
                        class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                        Ubah Topik
                    </a>
                    <a href="{{ route('lecturer.questions.index', ['course' => $course->id, 'topik' => $topic->id]) }}"
                        class="px-4 py-2 rounded-lg bg-indigo-50 text-indigo-700 text-sm font-semibold hover:bg-indigo-100">
                        Bank Soal Topik
                    </a>
                </div>
            </div>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Materi</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">{{ $topic->materials->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Soal Kuis</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">{{ $topic->questions_count }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Percobaan Kuis</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">{{ $topic->quiz_attempts_count }}</p>
                @if ($topic->questions_count > 0)
                    <p class="mt-1 text-xs text-green-600">Kuis aktif</p>
                @else
                    <p class="mt-1 text-xs text-gray-500">Belum ada soal</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Materi Topik</h2>
                    <p class="mt-1 text-sm text-gray-500">Daftar materi yang dapat dipelajari mahasiswa.</p>
                </div>
                <a href="{{ route('lecturer.materials.create', $topic) }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                    + Tambah Materi
                </a>
            </div>

            @if ($topic->materials->isEmpty())
                <div class="p-6 text-gray-500">
                    Belum ada materi pada topik ini. Tambahkan materi agar mahasiswa bisa mulai belajar.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Jenis</th>
                                <th class="px-5 py-3 font-semibold">Judul Materi</th>
                                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($topic->materials as $material)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded bg-indigo-50 px-2 py-1 text-xs font-semibold uppercase text-indigo-700">
                                            {{ $types[$material->type] ?? $material->type }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 font-medium text-gray-900">{{ $material->title }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <a href="{{ route('lecturer.materials.show', $material) }}"
                                                class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">
                                                Lihat
                                            </a>
                                            <a href="{{ route('lecturer.materials.edit', $material) }}"
                                                class="px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold hover:bg-gray-200">
                                                Ubah
                                            </a>
                                            <form method="POST" action="{{ route('lecturer.materials.destroy', $material) }}"
                                                onsubmit="return confirm('Hapus materi ini?')">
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

        @if ($topic->quiz_attempts_count > 0)
            <div class="rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                Topik ini sudah dikerjakan {{ $topic->quiz_attempts_count }} kali oleh mahasiswa sehingga tidak bisa dihapus.
            </div>
        @endif
    </div>
</x-app-layout>
