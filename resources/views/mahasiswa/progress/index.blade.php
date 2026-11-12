<x-student-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-5">
        <x-page-header title="Capaian per kompetensi" subtitle="Perkembangan penguasaan kompetensi berdasarkan pengerjaan kuis kamu.">
            <x-slot name="actions"><x-button variant="secondary" :href="route('mahasiswa.analysis')">Kembali ke Analisis Belajar</x-button></x-slot>
        </x-page-header>
        <x-card>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div><h2 class="text-lg font-extrabold text-lms-text">Progres Kompetensi</h2><p class="mt-1 text-[13px] text-lms-muted">Mata kuliah: {{ $course?->name ?? 'Semua mata kuliah' }}</p></div>
                <form method="GET" action="{{ route('mahasiswa.progress') }}" class="flex flex-wrap items-end gap-2">
                    <x-select-field label="Mata kuliah" name="course" :value="$course?->id ?? request('course')" :options="$courses->pluck('name', 'id')" placeholder="Semua mata kuliah" />
                    <x-button type="submit">Terapkan</x-button>
                </form>
            </div>
            <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-[13px] text-lms-muted">
                @foreach (['terkuat' => 'Kompetensi terkuat', 'terlemah' => 'Kompetensi terlemah'] as $key => $label)
                    <p>{{ $label }}: <strong class="text-lms-text">{{ $extremes[$key] ? $extremes[$key]['competency']->name.' '.$extremes[$key]['percentage'].'%' : 'Belum ada data' }}</strong></p>
                @endforeach
            </div>
        </x-card>
        <div class="space-y-4">
            @forelse ($progress as $item)
                @php
                    $statusVariant = match ($item['status']) {
                        config('lms.status_labels.mastered') => 'good',
                        config('lms.status_labels.practice') => 'warning',
                        default => 'risk',
                    };
                    $barWidth = max(0, min(100, $item['percentage']));
                @endphp
                <x-card>
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div><h2 class="text-lg font-extrabold text-lms-text">{{ $item['competency']->name }}</h2><p class="mt-1 text-[13px] text-lms-muted">{{ $item['course']?->name }}</p></div>
                        @if ($item['total_questions'] > 0)
                            <div class="text-right"><p class="text-sm font-bold text-lms-text">{{ $item['percentage'] }}%</p><x-status-tag :variant="$statusVariant" :label="$item['status']" /></div>
                        @else
                            <x-status-tag variant="neutral" label="Belum ada data" />
                        @endif
                    </div>
                    @if ($item['total_questions'] > 0)
                        <p class="mt-3 text-[13px] text-lms-muted">{{ $item['correct_count'] }} dari {{ $item['total_questions'] }} jawaban benar</p>
                        <div class="relative mt-2 h-[10px] overflow-hidden rounded-[6px] bg-lms-neutral-soft" role="progressbar" aria-valuenow="{{ $item['percentage'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Penguasaan {{ $item['competency']->name }}">
                            <span class="absolute inset-y-0 z-10 border-l-2 border-dashed border-lms-warning-bar" style="left: 80%" aria-hidden="true"></span>
                            <span class="block h-full rounded-[6px] bg-lms-accent" style="width: {{ $barWidth }}%"></span>
                        </div>
                    @else
                        <p class="mt-3 text-[13px] text-lms-muted">Belum ada data</p>
                    @endif
                </x-card>
            @empty
                <x-empty-state title="Belum ada data progres kompetensi" description="Kerjakan kuis yang sudah dinilai untuk melihat capaian kompetensimu.">
                    <x-slot name="action"><x-button variant="secondary" :href="route('mahasiswa.analysis')">Kembali ke Analisis Belajar</x-button></x-slot>
                </x-empty-state>
            @endforelse
        </div>
    </div>
</x-student-dashboard-layout>
