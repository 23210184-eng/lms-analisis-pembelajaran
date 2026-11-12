<x-student-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-5">
        <x-page-header title="Halo, {{ Auth::user()->name }}" subtitle="Pantau capaian kompetensimu dan lanjutkan belajar dari rekomendasi yang paling relevan.">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('mahasiswa.analysis').'#rekomendasi'">Lihat semua rekomendasi</x-button>
                <a class="inline-flex min-h-[44px] items-center px-2 text-[13px] font-semibold text-lms-accent-ink" href="{{ route('mahasiswa.progress') }}">Lihat capaian per kompetensi</a>
            </x-slot>
        </x-page-header>
        <section aria-label="Ringkasan belajar" class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-4">
            @foreach ([['Mata Kuliah Diikuti', $enrolledCount, null], ['Kuis Selesai', $completedQuizCount, null], ['Rata-rata Nilai', $averageScore !== null ? $averageScore.'%' : 'Belum ada data', 'rata-rata nilai kuis'], ['Kompetensi Dikuasai', $assessedCompetencyCount > 0 ? $masteredCount.'/'.$assessedCompetencyCount : 'Belum ada data', $assessedCompetencyCount > 0 ? 'penguasaan kompetensi' : null]] as [$label, $value, $hint])
                <x-card class="p-[22px]">
                    <p class="text-[13px] text-lms-muted">{{ $label }}</p>
                    <p class="mt-2 text-[30px] font-extrabold leading-tight text-lms-text">{{ $value }}</p>
                    @if ($hint)<p class="mt-1 text-[13px] text-lms-muted">{{ $hint }}</p>@endif
                    @if ($label === 'Rata-rata Nilai' && $averageScore === null)<p class="mt-1 text-[13px] text-lms-muted">Belum ada nilai kuis.</p>@endif
                </x-card>
            @endforeach
        </section>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(340px,1fr))] gap-4">
            <section aria-labelledby="recommendation-heading" id="rekomendasi" class="scroll-mt-24 rounded-card border border-lms-border bg-white">
                <div class="border-b border-lms-border p-[22px]">
                    <h2 id="recommendation-heading" class="text-lg font-extrabold text-lms-text">Rekomendasi Belajar</h2>
                    <p class="mt-1 text-[13px] text-lms-muted">Materi dan kuis untuk membantu meningkatkan kompetensimu.</p>
                </div>
                <div class="space-y-3 p-[22px]">
                    @forelse ($recommendations as $recommendation)
                        @php
                            $competency = $recommendation['competency'];
                            $reason = sprintf('Penguasaan %s %d%%, di bawah ambang %d%%', $competency->name, $recommendation['percentage'], config('lms.mastery.mastered'));
                            $recommendedMaterial = $recommendation['recommended_materials']->first();
                        @endphp
                        <article @class(['rounded-control border p-4', 'border-[#F0C98A] bg-[#FFF8EA]' => $loop->first, 'border-lms-border bg-white' => ! $loop->first])>
                            <x-status-tag :variant="$recommendation['status'] === config('lms.status_labels.practice') ? 'warning' : 'risk'" :label="$recommendation['status']" />
                            <h3 class="mt-2 text-[15px] font-bold text-lms-text">{{ $recommendedMaterial?->title ?? $competency->name }}</h3>
                            <p class="mt-1 text-[13px] text-lms-muted">{{ $competency->name }}</p>
                            <p class="mt-1 text-[13px] text-lms-muted">{{ $recommendation['course']?->name }}</p>
                            <p class="mt-1 text-[13px] text-lms-muted">Kenapa ini muncul: {{ $reason }}</p>
                            <p class="mt-1 text-[13px] text-lms-muted">Jawaban benar {{ $recommendation['correct_count'] }} dari {{ $recommendation['total_questions'] }} soal.</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @if ($recommendedMaterial)
                                    <x-button :href="route('mahasiswa.materials.show', $recommendedMaterial)">Mulai</x-button>
                                @elseif ($recommendation['remedial_quiz'])
                                    <x-button :href="route('mahasiswa.quizzes.take', $recommendation['remedial_quiz'])">Mulai</x-button>
                                @else
                                    <span class="text-[13px] text-lms-muted">Belum ada materi atau kuis rekomendasi.</span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <x-empty-state title="Belum ada rekomendasi belajar" description="Kerjakan kuis terlebih dahulu agar sistem dapat menganalisis kompetensi yang perlu kamu tingkatkan.">
                            <x-slot name="action"><x-button :href="route('mahasiswa.courses.index')">Jelajahi Mata Kuliah</x-button></x-slot>
                        </x-empty-state>
                    @endforelse
                    <div class="border-t border-lms-border pt-3">
                        <h3 class="text-sm font-bold text-lms-text">Materi Berikutnya</h3>
                        @if ($nextMaterial)
                            <p class="mt-1 text-sm text-lms-text">{{ $nextMaterial['material']->title }}</p>
                            <a href="{{ route('mahasiswa.materials.show', $nextMaterial['material']) }}" class="mt-2 inline-flex min-h-[44px] items-center text-[13px] font-semibold text-lms-accent-ink">Buka Materi</a>
                        @else
                            <p class="mt-1 text-[13px] text-lms-muted">Belum ada materi berikutnya</p>
                        @endif
                        <a href="{{ route('mahasiswa.analysis').'#rekomendasi' }}" class="ml-3 inline-flex min-h-[44px] items-center text-[13px] font-semibold text-lms-accent-ink">Lihat semua rekomendasi</a>
                    </div>
                </div>
            </section>
            <section aria-labelledby="achievement-heading" class="rounded-card border border-lms-border bg-white">
                <div class="border-b border-lms-border p-[22px]"><h2 id="achievement-heading" class="text-lg font-extrabold text-lms-text">Capaian Mata Kuliah</h2></div>
                <div class="divide-y divide-lms-border">
                    @forelse ($courseCards as $card)
                        @php
                            $course = $card['course'];
                            $achievement = $card['achievement'];
                            $achievementStatus = $card['achievement_status'];
                            $barColor = $achievementStatus === config('lms.status_labels.mastered') ? '#0F6B5E' : ($achievementStatus === config('lms.status_labels.practice') ? '#B45309' : '#B42318');
                        @endphp
                        <div class="space-y-2 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0"><p class="truncate text-sm font-semibold text-lms-text">{{ $course->name }}</p><p class="truncate text-[13px] text-lms-muted">Dosen: {{ $course->lecturer?->name ?? 'Belum ditentukan' }}</p></div>
                                @if ($achievement !== null)
                                    <p class="shrink-0 text-[13px] text-lms-muted">{{ $achievement }}% - {{ $achievementStatus }}</p>
                                @else
                                    <p class="shrink-0 text-[13px] text-lms-muted">Belum ada data</p>
                                @endif
                            </div>
                            @if ($achievement !== null)
                                <div class="relative h-[10px] overflow-hidden rounded-[6px] bg-lms-neutral-soft" role="progressbar" aria-valuenow="{{ $achievement }}" aria-valuemin="0" aria-valuemax="100" aria-label="Capaian {{ $course->name }}">
                                    <span class="absolute inset-y-0 z-10 border-l-2 border-dashed border-lms-warning-bar" style="left: 80%" aria-hidden="true"></span>
                                    <span class="block h-full rounded-[6px]" style="width: {{ $achievement }}%; background-color: {{ $barColor }}"></span>
                                </div>
                            @else
                                <p class="text-[13px] text-lms-muted">Belum ada data jawaban kuis untuk mata kuliah ini.</p>
                            @endif
                            <a class="inline-flex min-h-[44px] items-center text-[13px] font-semibold text-lms-accent-ink" href="{{ route('mahasiswa.courses.show', $course) }}">Buka Mata Kuliah</a>
                        </div>
                    @empty
                        <div class="p-6"><x-empty-state title="Kamu belum mengikuti mata kuliah" description="Jelajahi katalog untuk menemukan mata kuliah yang ingin kamu pelajari."><x-slot name="action"><x-button :href="route('mahasiswa.courses.index')">Jelajahi Mata Kuliah</x-button></x-slot></x-empty-state></div>
                    @endforelse
                </div>
            </section>
        </div>
        <section aria-labelledby="recent-heading" class="rounded-card border border-lms-border bg-white">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-lms-border p-[22px]"><div><h2 id="recent-heading" class="text-lg font-extrabold text-lms-text">Riwayat Kuis Terbaru</h2><p class="mt-1 text-[13px] text-lms-muted">Nilai dari kuis yang sudah kamu kerjakan.</p></div><x-button variant="secondary" :href="route('mahasiswa.quizzes.history')">Lihat semua</x-button></div>
            <div class="divide-y divide-lms-border">
                @forelse ($recentAttempts as $attempt)
                    <div class="flex items-center justify-between gap-4 px-[22px] py-4"><div class="min-w-0"><p class="truncate text-sm font-bold text-lms-text">{{ $attempt->quiz?->title ?? 'Kuis' }}</p><p class="mt-1 text-[13px] text-lms-muted">{{ $attempt->quiz?->course?->name ?? 'Mata kuliah tidak ditemukan' }}</p></div><span class="shrink-0 text-sm font-semibold text-lms-text">Nilai {{ $attempt->score }}</span></div>
                @empty
                    <div class="p-6 text-[13px] text-lms-muted">Belum ada riwayat kuis. Nilai kuis akan muncul setelah kuis dikerjakan dan dinilai.</div>
                @endforelse
            </div>
        </section>
    </div>
</x-student-dashboard-layout>
