<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ubah Materi</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="hover:underline">Kelola Mata Kuliah</a> /
                <a href="{{ route('lecturer.topics.index', $course) }}" class="hover:underline">{{ $course->name }}</a> /
                {{ $material->topic->title }}
            </p>

            @include('lecturer._alerts')

            <form method="POST" action="{{ route('lecturer.materials.update', $material) }}"
                class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                @csrf @method('PUT')

                <div class="grid md:grid-cols-3 gap-3">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul materi</label>
                        <input type="text" name="title" value="{{ old('title', $material->title) }}" required
                            maxlength="150" class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                        <select name="type" class="w-full rounded-lg border-gray-300 text-sm">
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected(old('type', $material->type) === $value)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Isi materi</label>
                    <textarea name="content" rows="14" class="w-full rounded-lg border-gray-300 text-sm">{{ old('content', $material->content) }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold">Simpan
                        Perubahan</button>
                    <a href="{{ route('lecturer.topics.index', $course) }}"
                        class="px-5 py-2 bg-gray-100 rounded-lg text-sm">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
