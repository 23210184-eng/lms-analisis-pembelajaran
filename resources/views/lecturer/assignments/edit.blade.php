<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="text-indigo-600 hover:underline">Kelola Mata Kuliah</a>
                <span class="mx-1">/</span>
                <a href="{{ route('lecturer.assignments.index', $course) }}" class="text-indigo-600 hover:underline">{{ $course->name }}</a>
                <span class="mx-1">/</span>
                Ubah Tugas
            </p>
            <h1 class="mt-3 text-2xl font-bold text-gray-900">Ubah Tugas</h1>
            <p class="mt-1 text-sm text-gray-500">Perbarui judul atau batas pengumpulan tugas.</p>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        <form method="POST" action="{{ route('lecturer.assignments.update', $assignment) }}"
            class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul tugas</label>
                <input id="title" type="text" name="title" value="{{ old('title', $assignment->title) }}" required maxlength="150"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="max-w-md">
                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Batas pengumpulan</label>
                <input id="due_date" type="datetime-local" name="due_date"
                    value="{{ old('due_date', $assignment->due_date->format('Y-m-d\TH:i')) }}" required
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('due_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                    Simpan Perubahan
                </button>
                <a href="{{ route('lecturer.assignments.index', $course) }}"
                    class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
