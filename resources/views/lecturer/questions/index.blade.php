<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $course->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="hover:underline">Kelola Mata Kuliah</a> /
                {{ $course->name }}
            </p>

            @include('lecturer.courses._tabs')
            @include('lecturer._alerts')

            @if ($topics->isEmpty())
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Buat topik terlebih dahulu di tab <b>Topik & Materi</b>, lalu tambahkan soal untuk topik tersebut.
                </div>
            @else
                <p class="text-sm text-gray-500">
                    Kuis setiap topik terdiri dari semua soal di topik itu. Topik yang sudah punya minimal 1 soal
                    otomatis menampilkan tombol <b>Mulai Kuis</b> kepada mahasiswa.
                </p>

                {{-- Pilih topik --}}
                <div class="flex flex-wrap gap-2">
                    @foreach ($topics as $t)
                        <a href="{{ route('lecturer.questions.index', ['course' => $course->id, 'topik' => $t->id]) }}"
                            class="px-3 py-1.5 rounded-full text-sm border
                                  {{ $selected && $selected->id === $t->id ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                            {{ $t->title }} <span class="opacity-70">({{ $t->questions_count }})</span>
                        </a>
                    @endforeach
                </div>

                {{-- Daftar soal --}}
                @forelse ($questions as $i => $question)
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <div class="flex items-start justify-between gap-3">
                            <p class="font-semibold text-gray-800">{{ $i + 1 }}. {{ $question->text }}</p>
                            <div class="flex gap-2 text-sm shrink-0">
                                <a href="{{ route('lecturer.questions.edit', $question) }}"
                                    class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">Ubah</a>
                                <form method="POST" action="{{ route('lecturer.questions.destroy', $question) }}"
                                    onsubmit="return confirm('Hapus soal ini? Detail jawaban mahasiswa untuk soal ini ikut terhapus.')">
                                    @csrf @method('DELETE')
                                    <button
                                        class="px-3 py-1 rounded bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <ul class="mt-3 space-y-1 text-sm">
                            @foreach ($question->choices as $choice)
                                <li
                                    class="{{ $choice->is_correct ? 'text-green-700 font-semibold' : 'text-gray-600' }}">
                                    {{ $choice->is_correct ? '✓' : '○' }} {{ $choice->text }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                        Topik ini belum punya soal, jadi belum ada kuis untuk mahasiswa.
                    </div>
                @endforelse

                {{-- Tambah soal --}}
                @if ($selected)
                    <form method="POST" action="{{ route('lecturer.questions.store', $course) }}"
                        class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                        @csrf
                        <input type="hidden" name="topic_id" value="{{ $selected->id }}">

                        <h4 class="font-semibold text-gray-800">Tambah soal untuk topik: {{ $selected->title }}</h4>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pertanyaan</label>
                            <textarea name="text" rows="3" required maxlength="1000" class="w-full rounded-lg border-gray-300 text-sm">{{ old('text') }}</textarea>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-700 mb-2">
                                Pilihan jawaban (pilih satu sebagai jawaban benar)
                            </p>
                            <div class="space-y-2">
                                @foreach (['A', 'B', 'C', 'D'] as $i => $letter)
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="correct" value="{{ $i }}" required
                                            @checked((int) old('correct', 0) === $i) class="text-indigo-600">
                                        <span
                                            class="w-5 text-sm font-semibold text-gray-500">{{ $letter }}</span>
                                        <input type="text" name="choices[{{ $i }}]" required
                                            maxlength="255" value="{{ old('choices.' . $i) }}"
                                            class="flex-1 rounded-lg border-gray-300 text-sm">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <button
                            class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700">
                            Simpan Soal
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
