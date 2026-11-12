<x-student-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-5">
        <x-page-header title="Nilai & Capaian" subtitle="Riwayat kuis dan nilai yang pernah kamu kerjakan" />

        <section class="rounded-card border border-lms-border bg-white p-[22px]">
            <form method="GET" action="{{ route('mahasiswa.quizzes.history') }}" class="flex flex-wrap items-end gap-3">
                <x-select-field
                    label="Mata kuliah"
                    name="course"
                    :value="$course?->id"
                    :options="$courses->pluck('name', 'id')"
                    placeholder="Semua mata kuliah"
                    class="min-w-[240px]"
                />
                <x-button type="submit">Terapkan</x-button>
            </form>

            @if ($attempts->isEmpty())
                <div class="mt-5">
                    <x-empty-state title="Belum ada riwayat kuis" description="Kerjakan kuis dari mata kuliah yang kamu ikuti untuk melihat nilai dan hasilnya di sini.">
                        <x-slot name="action"><x-button :href="route('mahasiswa.courses.index')">Cari kuis</x-button></x-slot>
                    </x-empty-state>
                </div>
            @else
                @php
                    $coursesById = $courses->keyBy('id');
                @endphp
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-lms-border text-[12px] font-semibold text-lms-muted">
                                <th scope="col" class="px-3 py-3">Kuis</th>
                                <th scope="col" class="px-3 py-3">Mata kuliah</th>
                                <th scope="col" class="px-3 py-3">Nilai</th>
                                <th scope="col" class="px-3 py-3">Tanggal</th>
                                <th scope="col" class="px-3 py-3">Status</th>
                                <th scope="col" class="px-3 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attempts as $attempt)
                                @php
                                    $score = $attempt->score;
                                    $status = $score === null
                                        ? 'Belum dinilai'
                                        : ($score >= config('lms.mastery.mastered')
                                            ? config('lms.status_labels.mastered')
                                            : ($score >= config('lms.mastery.practice')
                                                ? config('lms.status_labels.practice')
                                                : config('lms.status_labels.not_mastered')));
                                    $statusVariant = match ($status) {
                                        config('lms.status_labels.mastered') => 'good',
                                        config('lms.status_labels.practice') => 'warning',
                                        config('lms.status_labels.not_mastered') => 'risk',
                                        default => 'neutral',
                                    };
                                    $courseName = $coursesById->get($attempt->quiz?->course_id)?->name ?? '-';
                                @endphp
                                <tr class="border-b border-[#EEF2F0] last:border-0">
                                    <th scope="row" class="px-3 py-3 text-sm font-bold text-lms-text">{{ $attempt->quiz?->title ?? 'Kuis' }}</th>
                                    <td class="px-3 py-3 text-sm text-lms-muted">{{ $courseName }}</td>
                                    <td class="px-3 py-3 text-sm font-semibold text-lms-text">{{ $score !== null ? $score : 'Belum dinilai' }}</td>
                                    <td class="px-3 py-3 text-sm text-lms-muted">{{ $attempt->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
                                    <td class="px-3 py-3"><x-status-tag :variant="$statusVariant" :label="$status" /></td>
                                    <td class="px-3 py-3 text-right">
                                        <x-button variant="secondary" :href="route('mahasiswa.quizzes.result', $attempt)">Lihat hasil</x-button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($attempts->hasPages())
                <nav class="mt-5 flex flex-wrap items-center justify-between gap-3" aria-label="Pagination riwayat kuis">
                    <p class="text-[13px] text-lms-muted">Halaman {{ $attempts->currentPage() }} dari {{ $attempts->lastPage() }}</p>
                    <div class="flex gap-2">
                        @if ($attempts->previousPageUrl())
                            <x-button variant="secondary" :href="$attempts->previousPageUrl()">Sebelumnya</x-button>
                        @else
                            <span class="inline-flex min-h-[44px] items-center rounded-control border border-lms-border px-4 text-sm text-lms-muted" aria-disabled="true">Sebelumnya</span>
                        @endif
                        @if ($attempts->nextPageUrl())
                            <x-button variant="secondary" :href="$attempts->nextPageUrl()">Berikutnya</x-button>
                        @else
                            <span class="inline-flex min-h-[44px] items-center rounded-control border border-lms-border px-4 text-sm text-lms-muted" aria-disabled="true">Berikutnya</span>
                        @endif
                    </div>
                </nav>
            @endif
        </section>
    </div>
</x-student-dashboard-layout>
