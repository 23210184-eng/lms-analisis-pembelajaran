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
                    <h1 class="text-2xl font-bold text-gray-900">Topik &amp; Materi</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Susun topik pembelajaran dan lampirkan materi untuk mahasiswa.
                    </p>
                </div>
                <a href="{{ route('lecturer.topics.create', $course) }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                    + Tambah Topik
                </a>
            </div>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            @if ($topics->isEmpty())
                <div class="p-6 text-gray-500">
                    Belum ada topik. Tambahkan topik pertama untuk mulai menyusun materi.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 font-semibold w-16">No.</th>
                                <th class="px-5 py-3 font-semibold">Judul Topik</th>
                                <th class="px-5 py-3 font-semibold text-center">Materi</th>
                                <th class="px-5 py-3 font-semibold text-center">Soal</th>
                                <th class="px-5 py-3 font-semibold">Status Kuis</th>
                                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($topics as $index => $topic)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4 text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-gray-900">{{ $topic->title }}</p>
                                        <p class="text-xs text-gray-500 mt-1">Urutan {{ $topic->order }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-center text-gray-700">{{ $topic->materials_count }}</td>
                                    <td class="px-5 py-4 text-center text-gray-700">{{ $topic->questions_count }}</td>
                                    <td class="px-5 py-4">
                                        @if ($topic->questions_count > 0)
                                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                                                Belum ada soal
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <a href="{{ route('lecturer.topics.show', [$course, $topic]) }}"
                                                class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">
                                                Kelola
                                            </a>
                                            <a href="{{ route('lecturer.topics.edit', $topic) }}"
                                                class="px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold hover:bg-gray-200">
                                                Ubah
                                            </a>
                                            @if ($topic->quiz_attempts_count > 0)
                                                <span class="px-3 py-1.5 rounded-lg bg-gray-50 text-gray-500 text-xs"
                                                    title="Topik ini sudah dikerjakan {{ $topic->quiz_attempts_count }} kali oleh mahasiswa sehingga tidak bisa dihapus.">
                                                    Sudah dikerjakan
                                                </span>
                                            @else
                                                <form method="POST" action="{{ route('lecturer.topics.destroy', $topic) }}"
                                                    onsubmit="return confirm('Hapus topik ini beserta semua materi dan soalnya?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
