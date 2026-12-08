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
                    <h1 class="text-2xl font-bold text-gray-900">Bank Soal &amp; Kuis</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Kelola soal setiap topik. Topik dengan minimal satu soal otomatis memiliki kuis.
                    </p>
                </div>
                @if ($topics->isNotEmpty())
                    <a href="{{ route('lecturer.questions.create', ['course' => $course->id, 'topik' => $selected?->id]) }}"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                        + Tambah Soal
                    </a>
                @endif
            </div>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        @if ($topics->isEmpty())
            <div class="bg-white rounded-xl border border-gray-200 p-6 text-gray-500">
                Buat topik terlebih dahulu di tab
                <a href="{{ route('lecturer.topics.index', $course) }}" class="text-indigo-600 font-semibold hover:underline">Topik &amp; Materi</a>,
                lalu tambahkan soal untuk topik tersebut.
            </div>
        @else
            <div class="space-y-3">
                <h2 class="text-lg font-semibold text-gray-900">Ringkasan Topik</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($topics as $topic)
                        <a href="{{ route('lecturer.questions.index', ['course' => $course->id, 'topik' => $topic->id]) }}"
                            class="bg-white rounded-xl border p-5 hover:border-indigo-300 hover:bg-indigo-50/30 {{ $selected && $selected->id === $topic->id ? 'border-indigo-500 ring-1 ring-indigo-500' : 'border-gray-200' }}">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">
                                        Topik {{ $topic->order }}
                                    </p>
                                    <h3 class="mt-1 font-semibold text-gray-900">{{ $topic->title }}</h3>
                                </div>
                                @if ($topic->questions_count > 0)
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                                        Belum ada
                                    </span>
                                @endif
                            </div>
                            <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                <div class="rounded-lg bg-gray-50 p-3">
                                    <p class="font-bold text-gray-900">{{ $topic->questions_count }}</p>
                                    <p class="text-xs text-gray-500">Soal</p>
                                </div>
                                <div class="rounded-lg bg-gray-50 p-3">
                                    <p class="font-bold text-gray-900">{{ $topic->quiz_attempts_count }}</p>
                                    <p class="text-xs text-gray-500">Percobaan mahasiswa</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($selected)
                <div class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Soal: {{ $selected->title }}</h2>
                            <p class="text-sm text-gray-500">
                                {{ $selected->questions_count }} soal ·
                                {{ $selected->quiz_attempts_count }} percobaan mahasiswa
                            </p>
                        </div>
                        <a href="{{ route('lecturer.questions.create', ['course' => $course->id, 'topik' => $selected->id]) }}"
                            class="text-sm font-semibold text-indigo-600 hover:underline">
                            + Tambah soal untuk topik ini
                        </a>
                    </div>

                    @if ($questions->isEmpty())
                        <div class="bg-white rounded-xl border border-gray-200 p-6 text-gray-500">
                            Topik ini belum punya soal, jadi kuis belum tersedia untuk mahasiswa.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($questions as $question)
                                <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                        <p class="font-semibold text-gray-900">
                                            {{ $questions->firstItem() + $loop->index }}. {{ $question->text }}
                                        </p>
                                        <div class="flex flex-wrap gap-2 text-sm shrink-0">
                                            <a href="{{ route('lecturer.questions.edit', $question) }}"
                                                class="px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold hover:bg-gray-200">
                                                Ubah
                                            </a>
                                            @if ($question->quiz_answers_count > 0)
                                                <span class="px-3 py-1.5 rounded-lg bg-yellow-50 text-yellow-800 text-xs"
                                                    title="Soal ini sudah dijawab {{ $question->quiz_answers_count }} kali. Ubah isi soal jika ada yang perlu diperbaiki.">
                                                    Sudah dijawab
                                                </span>
                                            @else
                                                <form method="POST" action="{{ route('lecturer.questions.destroy', $question) }}"
                                                    onsubmit="return confirm('Hapus soal ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>

                                    <ul class="mt-4 space-y-1.5 text-sm">
                                        @foreach ($question->choices as $choice)
                                            <li class="flex items-start gap-2 {{ $choice->is_correct ? 'font-semibold text-green-700' : 'text-gray-600' }}">
                                                <span class="shrink-0">{{ $choice->is_correct ? '✓' : '○' }}</span>
                                                <span>{{ $choice->text }}</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    @if ($question->quiz_answers_count > 0)
                                        <p class="mt-3 text-xs text-yellow-800">
                                            Soal ini sudah dijawab {{ $question->quiz_answers_count }} kali. Ubah isi soal jika ada yang perlu diperbaiki.
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        {{ $questions->links() }}
                    @endif
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
