<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#0F6B5E]">
                    Pengelolaan Pembelajaran
                </p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#14231F] sm:text-3xl">
                    Mata Kuliah
                </h1>
                <p class="mt-1 max-w-2xl text-sm text-[#52625C]">
                    Kelola mata kuliah, materi, dan kuis yang Anda ampu.
                </p>
            </div>

            <x-button :href="route('courses.create')">
                Tambah Mata Kuliah
            </x-button>
        </header>

        @if (session('error'))
            <div class="rounded-xl border border-[#FFD9D2] bg-[#FFD9D2]/40 px-4 py-3 text-sm font-medium text-[#7A1F10]">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="rounded-xl border border-[#DDF1EC] bg-[#DDF1EC]/60 px-4 py-3 text-sm font-medium text-[#0B5D51]">
                {{ session('success') }}
            </div>
        @endif

        @if ($summaries->isEmpty())
            <x-empty-state
                title="Belum ada mata kuliah"
                description="Tambahkan mata kuliah pertama untuk mulai mengelola kompetensi, materi, dan kuis.">
                <x-slot name="action">
                    <x-button :href="route('courses.create')">
                        Tambah Mata Kuliah Pertama
                    </x-button>
                </x-slot>
            </x-empty-state>
        @else
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 xl:grid-cols-3">
                @foreach ($summaries as $summary)
                    @php
                        $course = $summary['course'];
                        $hasRisk = $summary['at_risk_student_count'] > 0;
                    @endphp

                    <x-card padding="flex h-full flex-col gap-5 p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <span class="inline-flex rounded-md bg-[#F4F6F5] px-2.5 py-1 text-sm font-medium text-[#52625C]">
                                    {{ $course->code }}
                                </span>
                                <h2 class="mt-3 text-lg font-semibold leading-snug text-[#14231F]">
                                    {{ $course->name }}
                                </h2>
                            </div>

                            <x-button variant="secondary" :href="route('courses.edit', $course)" class="shrink-0">
                                Ubah
                            </x-button>
                        </div>

                        @if ($course->description)
                            <p class="text-sm leading-relaxed text-[#52625C]">
                                {{ $course->description }}
                            </p>
                        @endif

                        <dl class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-[#F4F6F5] p-3">
                                <dt class="text-xs font-medium text-[#52625C]">Mahasiswa</dt>
                                <dd class="mt-1 text-xl font-bold text-[#14231F]">{{ $summary['student_count'] }}</dd>
                            </div>
                            <div class="rounded-xl bg-[#F4F6F5] p-3">
                                <dt class="text-xs font-medium text-[#52625C]">Materi</dt>
                                <dd class="mt-1 text-xl font-bold text-[#14231F]">{{ $summary['material_count'] }}</dd>
                            </div>
                            <div class="rounded-xl bg-[#F4F6F5] p-3">
                                <dt class="text-xs font-medium text-[#52625C]">Kuis</dt>
                                <dd class="mt-1 text-xl font-bold text-[#14231F]">{{ $summary['quiz_count'] }}</dd>
                            </div>
                            <div class="rounded-xl bg-[#F4F6F5] p-3">
                                <dt class="text-xs font-medium text-[#52625C]">Rata-rata Nilai</dt>
                                <dd class="mt-1 text-xl font-bold text-[#14231F]">
                                    {{ $summary['average_score'] !== null ? $summary['average_score'] : '—' }}
                                </dd>
                            </div>
                        </dl>

                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#DDE5E1] px-3 py-2.5">
                            <span class="text-sm font-medium text-[#52625C]">Mahasiswa berisiko</span>
                            <x-status-tag :variant="$hasRisk ? 'risk' : 'good'"
                                :label="$hasRisk ? $summary['at_risk_student_count'].' mahasiswa' : 'Tidak ada'" />
                        </div>

                        <div class="mt-auto space-y-2">
                            <x-button :href="route('courses.show', $course)" class="w-full">
                                Buka
                            </x-button>

                            <div class="grid grid-cols-2 gap-2">
                                <x-button variant="secondary" :href="route('courses.materials.index', $course)">
                                    Materi
                                </x-button>
                                <x-button variant="secondary" :href="route('courses.quizzes.index', $course)">
                                    Kuis
                                </x-button>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @endif
    </div>
</x-lecturer-dashboard-layout>
