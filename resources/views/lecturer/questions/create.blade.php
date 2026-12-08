<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="text-indigo-600 hover:underline">Kelola Mata Kuliah</a>
                <span class="mx-1">/</span>
                <a href="{{ route('lecturer.questions.index', $course) }}" class="text-indigo-600 hover:underline">{{ $course->name }}</a>
                <span class="mx-1">/</span>
                Tambah Soal
            </p>
            <h1 class="mt-3 text-2xl font-bold text-gray-900">Tambah Soal</h1>
            <p class="mt-1 text-sm text-gray-500">Buat soal pilihan ganda beserta kunci jawabannya.</p>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        @if ($topics->isEmpty())
            <div class="bg-white rounded-xl border border-gray-200 p-6 text-gray-500">
                Belum ada topik pada mata kuliah ini. Buat topik terlebih dahulu di tab
                <a href="{{ route('lecturer.topics.index', $course) }}" class="text-indigo-600 font-semibold hover:underline">Topik &amp; Materi</a>.
            </div>
        @else
            <form method="POST" action="{{ route('lecturer.questions.store', $course) }}"
                class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6 space-y-5">
                @csrf

                <div class="max-w-xl">
                    <label for="topic_id" class="block text-sm font-medium text-gray-700 mb-1">Topik</label>
                    <select id="topic_id" name="topic_id" required
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Pilih topik...</option>
                        @foreach ($topics as $topic)
                            <option value="{{ $topic->id }}" @selected((int) old('topic_id', $initialTopicId) === $topic->id)>
                                Topik {{ $topic->order }} — {{ $topic->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('topic_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="text" class="block text-sm font-medium text-gray-700 mb-1">Pertanyaan</label>
                    <textarea id="text" name="text" rows="3" required maxlength="1000"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('text') }}</textarea>
                    @error('text')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-700 mb-2">Pilihan jawaban</p>
                    <p class="text-xs text-gray-500 mb-3">Pilih satu jawaban benar menggunakan tombol radio.</p>
                    <div class="space-y-3">
                        @foreach (['A', 'B', 'C', 'D'] as $i => $letter)
                            <div class="flex items-start gap-3">
                                <input type="radio" name="correct" value="{{ $i }}" required
                                    @checked((int) old('correct', 0) === $i)
                                    class="mt-2 text-indigo-600 focus:ring-indigo-500">
                                <span class="mt-1.5 w-5 text-sm font-semibold text-gray-500">{{ $letter }}</span>
                                <div class="flex-1">
                                    <input type="text" name="choices[{{ $i }}]" value="{{ old('choices.' . $i) }}"
                                        required maxlength="255"
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('choices.' . $i)
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('correct')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('choices')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                        Simpan Soal
                    </button>
                    <a href="{{ route('lecturer.questions.index', ['course' => $course->id, 'topik' => old('topic_id', $initialTopicId)]) }}"
                        class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                        Batal
                    </a>
                </div>
            </form>
        @endif
    </div>
</x-app-layout>
