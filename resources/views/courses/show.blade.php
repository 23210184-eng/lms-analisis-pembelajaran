<x-lecturer-dashboard-layout :nav-course="$course">
    @php
        $masteredLabel = config('lms.status_labels.mastered');
        $practiceLabel = config('lms.status_labels.practice');
        $notMasteredLabel = config('lms.status_labels.not_mastered');
        $distribution = $summary['status_distribution'];
    @endphp

    <div x-data="{ showDeleteDialog: false }" class="mx-auto max-w-[1400px] space-y-6">
        <header class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="min-w-0">
                <a href="{{ route('courses.index') }}"
                    class="text-sm font-semibold text-[#0F6B5E] hover:text-[#0B5D51]">
                    &larr; Kembali ke daftar mata kuliah
                </a>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <x-status-tag variant="neutral" :label="$course->code" />
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-[#14231F] sm:text-3xl">
                    {{ $course->name }}
                </h1>
            </div>

            <div class="flex flex-wrap gap-2">
                <x-button variant="secondary" :href="route('courses.edit', $course)">
                    Ubah Mata Kuliah
                </x-button>

                <button type="button" @click="showDeleteDialog = true"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#FFD9D2] bg-[#FFD9D2]/40 px-4 py-2.5 text-sm font-semibold text-[#7A1F10] transition-colors hover:bg-[#FFD9D2]/70 focus:outline-none focus:ring-2 focus:ring-[#7A1F10] focus:ring-offset-2">
                    Hapus Mata Kuliah
                </button>
            </div>
        </header>

        @if (session('success'))
            <div class="rounded-xl border border-[#DDF1EC] bg-[#DDF1EC]/60 px-4 py-3 text-sm font-medium text-[#0B5D51]">
                {{ session('success') }}
            </div>
        @endif

        <section aria-label="Ringkasan mata kuliah" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <x-stat-card label="Mahasiswa" :value="$summary['student_count']" hint="Mahasiswa terdaftar." />

            <x-stat-card label="Materi" :value="$summary['material_count']" hint="Materi pembelajaran." />

            <x-stat-card label="Kuis" :value="$summary['quiz_count']" hint="Kuis yang tersedia." />

            <x-stat-card label="Rata-rata Nilai"
                :value="$summary['average_score'] !== null ? $summary['average_score'] : '—'"
                hint="Dari percobaan kuis yang sudah dinilai." />

            <x-stat-card label="Mahasiswa Berisiko"
                :value="$summary['at_risk_student_count']"
                :tone="$summary['at_risk_student_count'] > 0 ? 'risk' : 'teal'"
                hint="Risiko tinggi dan waspada berdasarkan aturan analisis." />
        </section>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-card class="h-full">
                <h2 class="text-lg font-semibold text-[#14231F]">Deskripsi Mata Kuliah</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#52625C]">
                    {{ $course->description ?: 'Belum ada deskripsi untuk mata kuliah ini.' }}
                </p>
            </x-card>

            <x-card padding="p-0" class="h-full">
                <div class="border-b border-[#DDE5E1] px-5 py-4">
                    <h2 class="text-lg font-semibold text-[#14231F]">Distribusi Status Mahasiswa</h2>
                    <p class="mt-0.5 text-sm text-[#52625C]">
                        Berdasarkan rata-rata nilai mahasiswa yang sudah dinilai.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-3">
                    <div class="rounded-xl bg-[#F4F6F5] p-4">
                        <x-status-tag variant="good" :label="$masteredLabel" />
                        <p class="mt-2 text-2xl font-bold text-[#14231F]">{{ $distribution['mastered'] }}</p>
                        <p class="text-xs text-[#52625C]">mahasiswa</p>
                    </div>
                    <div class="rounded-xl bg-[#F4F6F5] p-4">
                        <x-status-tag variant="warning" :label="$practiceLabel" />
                        <p class="mt-2 text-2xl font-bold text-[#14231F]">{{ $distribution['practice'] }}</p>
                        <p class="text-xs text-[#52625C]">mahasiswa</p>
                    </div>
                    <div class="rounded-xl bg-[#F4F6F5] p-4">
                        <x-status-tag variant="risk" :label="$notMasteredLabel" />
                        <p class="mt-2 text-2xl font-bold text-[#14231F]">{{ $distribution['not_mastered'] }}</p>
                        <p class="text-xs text-[#52625C]">mahasiswa</p>
                    </div>
                </div>
            </x-card>
        </div>

        <x-card padding="p-0">
            <div class="border-b border-[#DDE5E1] px-5 py-4">
                <h2 class="text-lg font-semibold text-[#14231F]">Daftar Kompetensi</h2>
                <p class="mt-0.5 text-sm text-[#52625C]">
                    Diurutkan dari penguasaan kelas terendah. Garis penanda menunjukkan target {{ config('lms.mastery.mastered') }}%.
                </p>
            </div>

            <div class="space-y-3 p-5">
                @forelse ($competencies as $item)
                    @php
                        $competencyVariant = match ($item['status']) {
                            $masteredLabel => 'good',
                            $practiceLabel => 'warning',
                            default => 'risk',
                        };
                    @endphp

                    <div class="rounded-xl border border-[#DDE5E1] p-4">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="text-sm font-semibold text-[#14231F]">{{ $item['competency']->name }}</h3>
                                @if ($item['competency']->description)
                                    <p class="mt-0.5 text-xs text-[#52625C]">{{ $item['competency']->description }}</p>
                                @endif
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <x-status-tag :variant="$competencyVariant" :label="$item['status']" />
                                <span class="text-sm font-bold text-[#14231F]">{{ $item['percentage'] }}%</span>
                            </div>
                        </div>

                        <x-progress-bar class="mt-3" :value="$item['percentage']" label="Penguasaan kelas" />

                        <p class="mt-2 text-xs text-[#52625C]">
                            Jawaban benar {{ $item['correct'] }} dari {{ $item['total'] }} soal.
                        </p>
                    </div>
                @empty
                    <x-empty-state
                        title="Belum ada data kompetensi"
                        description="Data kompetensi akan muncul setelah mahasiswa mengerjakan kuis yang sudah dinilai." />
                @endforelse
            </div>
        </x-card>

        <section aria-labelledby="quick-links-heading" class="space-y-3">
            <div>
                <h2 id="quick-links-heading" class="text-lg font-semibold text-[#14231F]">Kelola Pembelajaran</h2>
                <p class="mt-1 text-sm text-[#52625C]">
                    Pilih bagian yang ingin dikelola untuk mata kuliah ini.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <x-button variant="secondary" :href="route('courses.competencies.index', $course)" class="w-full">
                    Kelola Kompetensi
                </x-button>
                <x-button variant="secondary" :href="route('courses.materials.index', $course)" class="w-full">
                    Kelola Materi
                </x-button>
                <x-button variant="secondary" :href="route('courses.quizzes.index', $course)" class="w-full">
                    Kelola Kuis
                </x-button>
                <x-button variant="secondary" :href="route('courses.students.index', $course)" class="w-full">
                    Daftar Mahasiswa
                </x-button>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <x-button variant="secondary" :href="route('dosen.analysis.index', ['course' => $course->id])" class="w-full">
                    Analisis Kelas
                </x-button>
                <x-button :href="route('dosen.grades.index', ['course' => $course->id])" class="w-full">
                    Lihat Rekap Nilai Mata Kuliah
                </x-button>
            </div>
        </section>

        <div x-cloak x-show="showDeleteDialog" x-transition.opacity
            class="fixed inset-0 z-[70] flex items-center justify-center p-4"
            role="dialog" aria-modal="true" aria-labelledby="delete-course-title">
            <div class="absolute inset-0 bg-[#14231F]/50" @click="showDeleteDialog = false"></div>

            <div class="relative w-full max-w-lg rounded-2xl border border-[#DDE5E1] bg-white p-6 shadow-xl">
                <h2 id="delete-course-title" class="text-lg font-bold text-[#14231F]">Hapus Mata Kuliah</h2>
                <p class="mt-2 text-sm text-[#52625C]">
                    Tindakan ini permanen dan tidak dapat dibatalkan.
                </p>

                <div class="mt-4 rounded-xl bg-[#F4F6F5] p-4 text-sm text-[#52625C]">
                    Data yang ikut terhapus:
                    <strong class="text-[#14231F]">{{ $summary['student_count'] }} pendaftaran mahasiswa</strong>,
                    <strong class="text-[#14231F]">{{ $summary['material_count'] }} materi</strong>, dan
                    <strong class="text-[#14231F]">{{ $summary['quiz_count'] }} kuis</strong>.
                </div>

                @if ($summary['has_attempt_history'])
                    <div class="mt-4 rounded-xl border border-[#FFD9D2] bg-[#FFD9D2]/40 p-4" role="alert">
                        <p class="text-sm font-semibold text-[#7A1F10]">
                            Mata kuliah ini sudah memiliki riwayat pengerjaan kuis dan tidak dapat dihapus
                        </p>
                        <p class="mt-1 text-xs text-[#7A1F10]">
                            Tombol hapus dinonaktifkan agar hasil dan riwayat belajar mahasiswa tetap tersimpan.
                        </p>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <x-button variant="secondary" type="button" @click="showDeleteDialog = false">
                            Tutup
                        </x-button>
                        <button type="button" disabled aria-disabled="true"
                            class="inline-flex min-h-[44px] cursor-not-allowed items-center justify-center rounded-xl bg-[#FFD9D2] px-4 py-2.5 text-sm font-semibold text-[#7A1F10]/60">
                            Hapus Mata Kuliah
                        </button>
                    </div>
                @else
                    <form method="POST" action="{{ route('courses.destroy', $course) }}"
                        class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        @csrf
                        @method('DELETE')

                        <x-button variant="secondary" type="button" @click="showDeleteDialog = false">
                            Batal
                        </x-button>
                        <button type="submit"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#C2412D] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#7A1F10] focus:outline-none focus:ring-2 focus:ring-[#7A1F10] focus:ring-offset-2">
                            Hapus Mata Kuliah
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-lecturer-dashboard-layout>
