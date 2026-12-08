<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="text-indigo-600 hover:underline">Kelola Mata Kuliah</a>
                <span class="mx-1">/</span>
                <a href="{{ route('lecturer.questions.index', ['course' => $course->id, 'topik' => $question->topic_id]) }}"
                    class="text-indigo-600 hover:underline">{{ $course->name }}</a>
                <span class="mx-1">/</span>
                {{ $question->topic->title }}
            </p>
            <h1 class="mt-3 text-2xl font-bold text-gray-900">Ubah Soal</h1>
            <p class="mt-1 text-sm text-gray-500">Perbaiki pertanyaan atau pilihan jawaban tanpa menghapus riwayat jawaban.</p>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        <div class="rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
            Nilai kuis yang sudah tersimpan tidak dihitung ulang. Perubahan hanya berlaku untuk percobaan berikutnya.
        </div>

        <form method="POST" action="{{ route('lecturer.questions.update', $question) }}"
            class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="text" class="block text-sm font-medium text-gray-700 mb-1">Pertanyaan</label>
                <textarea id="text" name="text" rows="4" required maxlength="1000"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('text', $question->text) }}</textarea>
                @error('text')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <p class="text-sm font-medium text-gray-700 mb-2">Pilihan jawaban</p>
                <p class="text-xs text-gray-500 mb-3">Pilih satu jawaban benar menggunakan tombol radio.</p>
                <div class="space-y-3">
                    @foreach ($question->choices as $i => $choice)
                        <div class="flex items-start gap-3">
                            <input type="radio" name="correct_id" value="{{ $choice->id }}" required
                                @checked((int) old('correct_id', $question->choices->firstWhere('is_correct', true)?->id) === $choice->id)
                                class="mt-2 text-indigo-600 focus:ring-indigo-500">
                            <span class="mt-1.5 w-5 text-sm font-semibold text-gray-500">{{ chr(65 + $i) }}</span>
                            <div class="flex-1">
                                <input type="text" name="choices[{{ $choice->id }}]"
                                    value="{{ old('choices.' . $choice->id, $choice->text) }}" required maxlength="255"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('choices.' . $choice->id)
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('correct_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('choices')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                    Simpan Perubahan
                </button>
                <a href="{{ route('lecturer.questions.index', ['course' => $course->id, 'topik' => $question->topic_id]) }}"
                    class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
