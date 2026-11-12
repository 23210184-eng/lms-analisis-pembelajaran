<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <x-page-header
            title="Ubah Pilihan Jawaban"
            subtitle="Kuis: {{ $quiz->title }} &middot; Mata kuliah: {{ $course->name }} ({{ $course->code }})"
        />

        <x-card class="max-w-[720px]">
            <div class="mb-5 rounded-control border border-lms-border bg-lms-bg p-4">
                <p class="text-[13px] font-semibold text-lms-muted">Pertanyaan</p>
                <p class="mt-1 text-sm font-semibold text-lms-text">{{ $question->question }}</p>
            </div>

            <form method="POST" action="{{ route('courses.quizzes.questions.options.update', [$course, $quiz, $question, $option]) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="space-y-1.5">
                    <label for="option" class="block text-[13px] font-semibold text-lms-text">
                        Pilihan Jawaban
                    </label>

                    <input
                        type="text"
                        id="option"
                        name="option"
                        value="{{ old('option', $option->option) }}"
                        required
                        @class([
                            'block h-11 min-h-[44px] w-full rounded-control border bg-lms-surface px-3 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('option'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('option'),
                        ])
                    >

                    <p class="text-[13px] text-lms-muted">
                        Teks pilihan jawaban masih dapat diperbaiki meskipun kuis sudah memiliki riwayat pengerjaan.
                    </p>

                    @error('option')
                        <p id="option-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div @class([
                    'rounded-control border p-4',
                    'border-[#E4B4AB] bg-[#FFD9D2]/20' => $errors->has('is_correct'),
                    'border-lms-border bg-lms-surface' => ! $errors->has('is_correct'),
                ])>
                    <label for="is_correct" class="flex items-start gap-3">
                        <input
                            type="checkbox"
                            name="is_correct"
                            id="is_correct"
                            value="1"
                            @checked(old('is_correct', $option->is_correct))
                            class="mt-0.5 h-4 w-4 rounded border-[#CBD6D1] text-lms-accent focus:ring-lms-accent"
                        >

                        <span>
                            <span class="block text-[13px] font-semibold text-lms-text">
                                Jadikan sebagai jawaban benar
                            </span>
                            <span class="mt-1 block text-[13px] text-lms-muted">
                                Status jawaban benar tidak dapat diubah jika kuis sudah memiliki riwayat pengerjaan.
                            </span>
                        </span>
                    </label>

                    @error('is_correct')
                        <p id="is-correct-error" class="mt-2 text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <x-button type="submit">Simpan</x-button>
                    <x-button variant="secondary" :href="route('courses.quizzes.questions.options.index', [$course, $quiz, $question])">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-lecturer-dashboard-layout>
