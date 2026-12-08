<x-app-layout>
    @php
        $isLink = in_array($material->type, ['video', 'pdf', 'tautan'], true)
            && filter_var($material->content, FILTER_VALIDATE_URL);
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="text-indigo-600 hover:underline">Kelola Mata Kuliah</a>
                <span class="mx-1">/</span>
                <a href="{{ route('lecturer.topics.index', $course) }}" class="text-indigo-600 hover:underline">{{ $course->name }}</a>
                <span class="mx-1">/</span>
                <a href="{{ route('lecturer.topics.show', [$course, $topic]) }}" class="text-indigo-600 hover:underline">{{ $topic->title }}</a>
                <span class="mx-1">/</span>
                {{ $material->title }}
            </p>
            <h1 class="mt-3 text-2xl font-bold text-gray-900">{{ $material->title }}</h1>
            <p class="mt-1 text-sm text-gray-500">Pratinjau materi seperti yang dilihat mahasiswa.</p>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
            <span class="inline-block px-2 py-1 rounded bg-indigo-50 text-indigo-700 text-xs font-semibold uppercase">
                {{ $types[$material->type] ?? $material->type }}
            </span>

            <div class="mt-4 text-gray-700 whitespace-pre-line leading-relaxed">
                {{ $material->content ?: 'Isi materi belum tersedia.' }}
            </div>

            @if ($isLink)
                <a href="{{ $material->content }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex mt-4 text-sm font-semibold text-indigo-600 hover:underline">
                    Buka tautan materi →
                </a>
            @endif
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('lecturer.materials.edit', $material) }}"
                class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                Ubah Materi
            </a>
            <form method="POST" action="{{ route('lecturer.materials.destroy', $material) }}"
                onsubmit="return confirm('Hapus materi ini?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-red-50 text-red-600 text-sm font-semibold hover:bg-red-100">
                    Hapus Materi
                </button>
            </form>
            <a href="{{ route('lecturer.topics.show', [$course, $topic]) }}"
                class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                Kembali ke Topik
            </a>
        </div>
    </div>
</x-app-layout>
