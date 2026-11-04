<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Mata Kuliah
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form method="POST" action="{{ route('courses.update', $course) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Nama Mata Kuliah
                            </label>

                            <input type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $course->name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300"
                                required>

                            @error('name')
                                <p class="text-sm text-red-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="code"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Kode Mata Kuliah
                            </label>

                            <input type="text"
                                id="code"
                                name="code"
                                value="{{ old('code', $course->code) }}"
                                class="mt-1 block w-full rounded-md border-gray-300"
                                required>

                            @error('code')
                                <p class="text-sm text-red-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Deskripsi
                            </label>

                            <textarea id="description"
                                    name="description"
                                    rows="4"
                                    class="mt-1 block w-full rounded-md border-gray-300">{{ old('description', $course->description) }}</textarea>

                            @error('description')
                                <p class="text-sm text-red-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('courses.index') }}"
                            class="px-4 py-2 bg-gray-300 rounded-md">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-4 py-2 bg-gray-800 text-white rounded-md">
                                Update
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>