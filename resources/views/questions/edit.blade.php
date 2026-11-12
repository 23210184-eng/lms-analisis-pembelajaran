<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <x-page-header
            title="Ubah Pertanyaan"
            subtitle="Kuis: {{ $quiz->title }} &middot; Mata kuliah: {{ $course->name }} ({{ $course->code }})"
        />

        @if ($competencies->isEmpty())
            <x-alert type="warning" role="alert" class="max-w-[720px]">
                Pertanyaan memerlukan kompetensi. Buat kompetensi terlebih dahulu sebelum menyimpan perubahan.
                <a href="{{ route('courses.competencies.create', $course) }}" class="font-semibold underline hover:no-underline">
                    Tambah kompetensi
                </a>
            </x-alert>
        @endif

        <x-card class="max-w-[720px]">
            <form method="POST" action="{{ route('courses.quizzes.questions.update', [$course, $quiz, $question]) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="space-y-1.5">
                    <label for="question" class="block text-[13px] font-semibold text-lms-text">
                        Pertanyaan
                    </label>

                    <textarea
                        id="question"
                        name="question"
                        rows="5"
                        required
                        @class([
                            'block min-h-[130px] w-full rounded-control border bg-lms-surface px-3 py-2.5 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('question'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('question'),
                        ])
                    >{{ old('question', $question->question) }}</textarea>

                    <p class="text-[13px] text-lms-muted">
                        Teks soal masih dapat diperbaiki meskipun kuis sudah memiliki riwayat pengerjaan.
                    </p>

                    @error('question')
                        <p id="question-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="competency_id" class="block text-[13px] font-semibold text-lms-text">
                        Kompetensi
                    </label>

                    <select
                        id="competency_id"
                        name="competency_id"
                        @class([
                            'block h-11 min-h-[44px] w-full rounded-control border bg-lms-surface px-3 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('competency_id'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('competency_id'),
                        ])
                    >
                        <option value="">Pilih Kompetensi</option>
                        @foreach ($competencies as $competency)
                            <option value="{{ $competency->id }}" @selected(old('competency_id', $question->competency_id) == $competency->id)>
                                {{ $competency->name }}
                            </option>
                        @endforeach
                    </select>

                    <p class="text-[13px] text-lms-muted">
                        Kompetensi soal tidak dapat diubah jika kuis sudah memiliki riwayat pengerjaan.
                    </p>

                    @error('competency_id')
                        <p id="competency-id-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <x-button type="submit" :disabled="$competencies->isEmpty()">Simpan</x-button>
                    <x-button variant="secondary" :href="route('courses.quizzes.questions.index', [$course, $quiz])">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-lecturer-dashboard-layout>
