<x-student-dashboard-layout>
    <div class="mx-auto max-w-[1100px] space-y-5">
        <x-page-header :title="$attempt->quiz->title" subtitle="Hasil kuis dan ulasan jawaban kamu">
            <x-slot name="actions"><x-button variant="secondary" :href="route('mahasiswa.quizzes.history')">Kembali ke riwayat</x-button></x-slot>
        </x-page-header>

        @php
            $score = $attempt->score;
            $scoreStatus = $score === null
                ? 'Belum dinilai'
                : ($score >= config('lms.mastery.mastered')
                    ? config('lms.status_labels.mastered')
                    : ($score >= config('lms.mastery.practice')
                        ? config('lms.status_labels.practice')
                        : config('lms.status_labels.not_mastered')));
            $scoreVariant = match ($scoreStatus) {
                config('lms.status_labels.mastered') => 'good',
                config('lms.status_labels.practice') => 'warning',
                config('lms.status_labels.not_mastered') => 'risk',
                default => 'neutral',
            };
        @endphp
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-[minmax(0,1fr)_auto]">
            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-[13px] text-lms-muted">Nilai kamu</p>
                        <p class="mt-1 text-[30px] font-extrabold leading-tight text-lms-text">{{ $score !== null ? $score.'%' : 'Belum dinilai' }}</p>
                    </div>
                    <x-status-tag :variant="$scoreVariant" :label="$scoreStatus" />
                </div>
            </x-card>
            <x-card>
                <div class="grid grid-cols-2 gap-5">
                    <div><p class="text-[13px] text-lms-muted">Jawaban benar</p><p class="mt-1 text-[30px] font-extrabold text-lms-accent-ink">{{ $correctCount }}</p></div>
                    <div><p class="text-[13px] text-lms-muted">Jawaban salah</p><p class="mt-1 text-[30px] font-extrabold text-lms-danger-ink">{{ $wrongCount }}</p></div>
                </div>
            </x-card>
        </section>

        <x-card>
            <h2 class="text-lg font-extrabold text-lms-text">Capaian per kompetensi</h2>
            @if ($competencySummary->isNotEmpty())
                <div class="mt-4 space-y-4">
                    @foreach ($competencySummary as $item)
                        @php
                            $competencyStatus = $item['persentase'] >= config('lms.mastery.mastered')
                                ? config('lms.status_labels.mastered')
                                : ($item['persentase'] >= config('lms.mastery.practice')
                                    ? config('lms.status_labels.practice')
                                    : config('lms.status_labels.not_mastered'));
                            $competencyVariant = match ($competencyStatus) {
                                config('lms.status_labels.mastered') => 'good',
                                config('lms.status_labels.practice') => 'warning',
                                default => 'risk',
                            };
                        @endphp
                        <div>
                            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-lms-text">{{ $item['competency']->name }}</p>
                                <x-status-tag :variant="$competencyVariant" :label="$item['persentase'].'% - '.$competencyStatus" />
                            </div>
                            @if ($item['jumlah_jawaban'] > 0)
                                <x-progress-bar :value="$item['persentase']" target="80" :label="$item['competency']->name" :value-label="$item['persentase'].'% - '.$competencyStatus" />
                                <p class="mt-1 text-[13px] text-lms-muted">{{ $item['jawaban_benar'] }} dari {{ $item['jumlah_jawaban'] }} jawaban benar</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-3 text-[13px] text-lms-muted">Belum ada data capaian kompetensi untuk percobaan ini.</p>
            @endif
        </x-card>

        <x-card>
            <h2 class="text-lg font-extrabold text-lms-text">Review Jawaban</h2>
            <p class="mt-1 text-[13px] text-lms-muted">Periksa jawabanmu dan bandingkan dengan jawaban yang benar.</p>
            <div class="mt-4 space-y-4">
                @forelse ($attempt->answers as $index => $answer)
                    <article class="rounded-control border border-lms-border p-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex items-start gap-2">
                                @if ($answer->is_correct)
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded-chip bg-lms-accent-soft px-2.5 py-1 text-[13px] font-semibold text-lms-accent-ink">
                                        <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 20 20" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 10 3 3 7-7" /></svg>
                                        Benar
                                    </span>
                                @else
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded-chip bg-lms-danger-soft px-2.5 py-1 text-[13px] font-semibold text-lms-danger-ink">
                                        <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 20 20" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 8 8M14 6l-8 8" /></svg>
                                        Salah
                                    </span>
                                @endif
                                <h3 class="text-sm font-bold text-lms-text">{{ $index + 1 }}. {{ $answer->question->question }}</h3>
                            </div>
                            @if ($answer->question->competency)
                                <x-status-tag variant="neutral" :label="$answer->question->competency->name" />
                            @endif
                        </div>
                        <p class="mt-3 text-[13px] text-lms-muted">
                            Jawabanmu: {{ $answer->question->options->firstWhere('id', $answer->option_id)?->option ?? 'Belum memilih jawaban' }}
                        </p>
                        <div class="mt-3 space-y-2">
                            @foreach ($answer->question->options as $option)
                                @php
                                    $isChosen = $answer->option_id === $option->id;
                                    $isCorrect = $option->is_correct;
                                @endphp
                                <div @class([
                                    'flex flex-wrap items-center justify-between gap-2 rounded-control border px-3 py-2',
                                    'border-lms-accent/40 bg-lms-accent-soft/50' => $isCorrect,
                                    'border-lms-danger-ink/40 bg-lms-danger-soft/50' => $isChosen && ! $isCorrect,
                                    'border-lms-border' => ! $isCorrect && ! $isChosen,
                                ])>
                                    <span class="text-sm text-lms-text">{{ $option->option }}</span>
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($isChosen)
                                            <x-status-tag :variant="$isCorrect ? 'good' : 'risk'" label="Jawabanmu" />
                                        @endif
                                        @if ($isCorrect)
                                            <x-status-tag variant="good" label="Jawaban Benar" />
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @empty
                    <p class="text-[13px] text-lms-muted">Belum ada jawaban tersimpan untuk percobaan ini.</p>
                @endforelse
            </div>
        </x-card>

        <div class="flex flex-wrap justify-end gap-3">
            <x-button :href="route('mahasiswa.quizzes.take', $attempt->quiz)">Kerjakan Lagi</x-button>
            <x-button variant="secondary" :href="route('mahasiswa.quizzes.history')">Kembali ke riwayat</x-button>
        </div>
    </div>
</x-student-dashboard-layout>
