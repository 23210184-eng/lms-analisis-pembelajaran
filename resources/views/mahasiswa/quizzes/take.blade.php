@php
    $quizIncomplete = $quiz->questions->contains(fn ($question) => $question->options->isEmpty());
    $totalQuestions = $quiz->questions->count();
    $initialAnsweredCount = $quiz->questions->filter(function ($question) {
        $selectedOptionId = old('question_'.$question->id);

        return $selectedOptionId !== null
            && $question->options->contains(fn ($option) => (string) $option->id === (string) $selectedOptionId);
    })->count();
@endphp

<x-quiz-focus-layout
    :quiz="$quiz"
    :total-questions="$totalQuestions"
    :initial-answered-count="$initialAnsweredCount"
>
    @if ($quizIncomplete)
        <x-alert variant="warning" class="mb-5">
            @if (session('error'))
                {{ session('error') }}
            @else
                Kuis ini belum dapat dikerjakan karena ada soal yang belum memiliki pilihan jawaban.
            @endif
            <p class="mt-2">
                <a class="inline-flex min-h-[44px] items-center font-semibold underline" href="{{ route('mahasiswa.courses.show', $quiz->course_id) }}">Kembali ke mata kuliah</a>
            </p>
        </x-alert>
    @elseif (session('error'))
        <x-alert variant="error" class="mb-5">
            {{ session('error') }}
            @if ($quiz->questions->isEmpty())
                <p class="mt-2"><a class="inline-flex min-h-[44px] items-center font-semibold underline" href="{{ route('mahasiswa.courses.show', $quiz->course_id) }}">Kembali ke mata kuliah</a></p>
            @endif
        </x-alert>
    @endif

    @if ($errors->any())
        <x-alert variant="error" class="mb-5">
            <p class="font-semibold">Jawaban belum lengkap atau tidak valid.</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-[13px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    @if ($quiz->questions->isEmpty())
        <x-empty-state title="Belum ada soal kuis" description="Kuis ini belum memiliki soal. Kembali ke mata kuliah untuk memilih materi atau kuis lain.">
            <x-slot name="action"><x-button variant="secondary" :href="route('mahasiswa.courses.show', $quiz->course_id)">Kembali ke mata kuliah</x-button></x-slot>
        </x-empty-state>
    @else
        <form
            x-data="{ confirmSubmitOpen: false }"
            x-ref="form"
            action="{{ route('mahasiswa.quizzes.submit', $quiz) }}"
            method="POST"
            novalidate
            x-on:submit="if (answeredCount < totalQuestions) { $event.preventDefault(); confirmSubmitOpen = true; $nextTick(() => $refs.cancelSubmit.focus()); }"
            x-on:keydown.escape.window="if (confirmSubmitOpen) { confirmSubmitOpen = false; $refs.submitButton.focus(); }"
        >
            @csrf
            <input type="hidden" name="submission_token" value="{{ $submissionToken }}">
            <div class="space-y-4">
                @foreach ($quiz->questions as $index => $question)
                    @php
                        $fieldName = 'question_'.$question->id;
                        $selectedOptionId = old($fieldName);
                        $questionErrors = $errors->get($fieldName);
                        $hasQuestionError = count($questionErrors) > 0;
                    @endphp
                    <fieldset
                        x-data="{ selectedOption: @js((string) $selectedOptionId) }"
                        @class([
                            'rounded-card border bg-white p-5 sm:p-[22px]',
                            'border-[#E4B4AB]' => $hasQuestionError,
                            'border-lms-border' => ! $hasQuestionError,
                        ])
                        @if ($hasQuestionError) aria-describedby="question-error-{{ $question->id }}" @endif
                    >
                        <legend class="w-full">
                            <span class="block text-[13px] font-semibold text-lms-muted">Soal {{ $index + 1 }}</span>
                            <span class="mt-1 block text-base font-bold text-lms-text">{{ $question->question }}</span>
                        </legend>
                        @if ($question->competency)
                            <p class="mt-2 text-[13px] text-lms-muted">Kompetensi: {{ $question->competency->name }}</p>
                        @endif

                        @if ($hasQuestionError)
                            <ul id="question-error-{{ $question->id }}" class="mt-3 space-y-1 text-[13px] text-lms-danger-ink" role="alert">
                                @foreach ($questionErrors as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($question->options->isEmpty())
                            <p class="mt-4 text-[13px] text-lms-danger-ink">Soal ini belum memiliki pilihan jawaban.</p>
                        @else
                            <div class="mt-4 space-y-2">
                                @foreach ($question->options as $option)
                                    @php($isSelected = (string) $selectedOptionId === (string) $option->id)
                                    <label
                                        @class([
                                            'flex min-h-[44px] cursor-pointer items-center gap-3 rounded-control border px-3 py-2 transition-colors focus-within:ring-2 focus-within:ring-lms-accent focus-within:ring-offset-2',
                                            'border-lms-accent bg-lms-accent-soft' => $isSelected,
                                            'border-lms-border bg-white' => ! $isSelected,
                                        ])
                                        :class="selectedOption === '{{ $option->id }}' ? 'border-lms-accent bg-lms-accent-soft' : 'border-lms-border bg-white'"
                                    >
                                        <input
                                            type="radio"
                                            name="{{ $fieldName }}"
                                            value="{{ $option->id }}"
                                            @checked($isSelected)
                                            required
                                            class="h-5 w-5 shrink-0 accent-lms-accent focus:ring-2 focus:ring-lms-accent focus:ring-offset-2"
                                            x-on:change="selectedOption = $event.target.value"
                                        >
                                        <span class="text-sm text-lms-text">{{ $option->option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </fieldset>
                @endforeach
            </div>

            @if (! $quizIncomplete)
                <div class="mt-5 flex justify-end">
                    <x-button x-ref="submitButton" type="submit">Submit Kuis</x-button>
                </div>

                <div
                    x-cloak
                    x-show="confirmSubmitOpen"
                    x-transition.opacity
                    class="fixed inset-0 z-[70] flex items-center justify-center bg-lms-text/50 p-4"
                    role="presentation"
                >
                    <section
                        role="alertdialog"
                        aria-modal="true"
                        aria-labelledby="submit-confirmation-title"
                        class="w-full max-w-[440px] rounded-card border border-lms-border bg-white p-6 shadow-xl"
                    >
                        <h2 id="submit-confirmation-title" class="text-lg font-extrabold text-lms-text">Kirim kuis?</h2>
                        <p class="mt-2 text-sm text-lms-muted">
                            Masih ada <span x-text="totalQuestions - answeredCount"></span> soal belum terjawab. Yakin ingin mengirim?
                        </p>
                        <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <x-button x-ref="cancelSubmit" type="button" variant="secondary" x-on:click="confirmSubmitOpen = false; $refs.submitButton.focus()">Kembali menjawab</x-button>
                            <x-button type="button" x-on:click="confirmSubmitOpen = false; $refs.form.submit()">Kirim jawaban</x-button>
                        </div>
                    </section>
                </div>
            @endif
        </form>
    @endif
</x-quiz-focus-layout>
