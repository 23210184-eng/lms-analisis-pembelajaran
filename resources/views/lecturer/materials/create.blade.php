<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="text-indigo-600 hover:underline">Kelola Mata Kuliah</a>
                <span class="mx-1">/</span>
                <a href="{{ route('lecturer.topics.index', $course) }}" class="text-indigo-600 hover:underline">{{ $course->name }}</a>
                <span class="mx-1">/</span>
                <a href="{{ route('lecturer.topics.show', [$course, $topic]) }}" class="text-indigo-600 hover:underline">{{ $topic->title }}</a>
                <span class="mx-1">/</span>
                Tambah Materi
            </p>
            <h1 class="mt-3 text-2xl font-bold text-gray-900">Tambah Materi</h1>
            <p class="mt-1 text-sm text-gray-500">Tambahkan materi untuk topik {{ $topic->title }}.</p>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        <form method="POST" action="{{ route('lecturer.materials.store', $topic) }}"
            class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul materi</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required maxlength="150"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Jenis materi</label>
                    <select id="type" name="type"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', 'teks') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Isi materi</label>
                <textarea id="content" name="content" rows="12"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Tulis isi materi, atau tempel tautan video/PDF di sini.">{{ old('content') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">
                    Untuk jenis video, PDF, atau tautan lain, isi dengan URL lengkap (contoh: https://...).
                </p>
                @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                    Simpan Materi
                </button>
                <a href="{{ route('lecturer.topics.show', [$course, $topic]) }}"
                    class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
