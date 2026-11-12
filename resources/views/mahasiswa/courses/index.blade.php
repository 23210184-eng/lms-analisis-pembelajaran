<x-student-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <x-page-header title="Mata Kuliah" subtitle="Pilih mata kuliah untuk mulai belajar" />
        <div class="grid grid-cols-[repeat(auto-fit,minmax(340px,1fr))] gap-4">
            @forelse ($courses as $course)
                <article class="flex flex-col gap-4 rounded-card border border-lms-border bg-white p-[22px]">
                    @if (in_array($course->id, $enrolledCourseIds))
                        <x-status-tag variant="good" label="Sudah terdaftar" />
                    @else
                        <x-status-tag variant="neutral" label="Belum terdaftar" />
                    @endif
                    <div>
                        <h2 class="text-[18px] font-extrabold text-lms-text">{{ $course->name }}</h2>
                        <p class="mt-1 text-[13px] text-lms-muted">{{ $course->code }} · {{ $course->lecturer?->name ?? 'Belum ditentukan' }} ({{ $course->lecturer?->email ?? 'Email tidak tersedia' }})</p>
                    </div>
                    @if (in_array($course->id, $enrolledCourseIds))
                        <x-button :href="route('mahasiswa.courses.show', $course)" class="mt-auto w-full">Masuk Kelas</x-button>
                    @else
                        <form method="POST" action="{{ route('mahasiswa.courses.enroll', $course) }}" class="mt-auto">
                            @csrf
                            <x-button type="submit" variant="secondary" class="w-full">Daftar</x-button>
                        </form>
                    @endif
                </article>
            @empty
                <x-empty-state title="Belum ada mata kuliah" description="Mata kuliah yang tersedia akan muncul di sini." />
            @endforelse
        </div>
        @if ($courses->hasPages())
            <nav class="flex flex-wrap items-center justify-between gap-3" aria-label="Pagination mata kuliah">
                <p class="text-[13px] text-lms-muted">Halaman {{ $courses->currentPage() }} dari {{ $courses->lastPage() }}</p>
                {{ $courses->onEachSide(0)->links() }}
            </nav>
        @endif
    </div>
</x-student-dashboard-layout>
