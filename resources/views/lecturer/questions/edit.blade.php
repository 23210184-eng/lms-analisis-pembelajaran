<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ubah Soal</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="hover:underline">Kelola Mata Kuliah</a> /
                <a href="{{ route('lecturer.questions.index', ['course' => $course->id, 'topik' => $question->topic_id]) }}"
                    class="hover:underline">{{ $course->name }}</a> /
                {{ $question->topic->title }}
            </p>

            @include('lecturer._alerts')

            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg px-4 py-3 text-sm">
                Nilai kuis yang sudah tersimpan tidak dihitung ulang. Perubahan hanya berlaku untuk percobaan
                berikutnya.
            </div>

            <form method="POST" action="{{ route('lecturer.questions.update', $question) }}"
                class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pertanyaan</label>
                    <textarea name="text" rows="3" required maxlength="1000" class="w-full rounded-lg border-gray-300 text-sm">{{ old('text', $question->text) }}</textarea>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-700 mb-2">
                        Pilihan jawaban (pilih satu sebagai jawaban benar)
                    </p>
                    <div class="space-y-2">
                        @foreach ($question->choices as $i => $choice)
                            <div class="flex items-center gap-3">
                                <input type="radio" name="correct_id" value="{{ $choice->id }}" required
                                    @checked((int) old('correct_id', $question->choices->firstWhere('is_correct', true)?->id) === $choice->id) class="text-indigo-600">
                                <span class="w-5 text-sm font-semibold text-gray-500">{{ chr(65 + $i) }}</span>
                                <input type="text" name="choices[{{ $choice->id }}]" required maxlength="255"
                                    value="{{ old('choices.' . $choice->id, $choice->text) }}"
                                    class="flex-1 rounded-lg border-gray-300 text-sm">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-3">
                    <button class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold">Simpan
                        Perubahan</button>
                    <a href="{{ route('lecturer.questions.index', ['course' => $course->id, 'topik' => $question->topic_id]) }}"
                        class="px-5 py-2 bg-gray-100 rounded-lg text-sm">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
