<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <x-page-header
            title="Daftar Kompetensi"
            subtitle="Mata kuliah: {{ $course->name }} ({{ $course->code }})"
        >
            <x-slot name="actions">
                <x-button :href="route('courses.competencies.create', $course)">
                    Tambah Kompetensi
                </x-button>
            </x-slot>
        </x-page-header>

        @if (session('success'))
            <x-alert type="success" role="alert">
                {{ session('success') }}
            </x-alert>
        @endif

        @if (session('error'))
            <x-alert type="error" role="alert">
                {{ session('error') }}
            </x-alert>
        @endif

        @if ($competencies->isEmpty())
            <x-empty-state
                title="Belum ada kompetensi"
                description="Tambahkan kompetensi pertama agar materi dan soal dapat dikaitkan dengan capaian pembelajaran."
            >
                <x-slot name="action">
                    <x-button :href="route('courses.competencies.create', $course)">
                        Tambah Kompetensi
                    </x-button>
                </x-slot>
            </x-empty-state>
        @else
            <x-data-table label="Daftar kompetensi {{ $course->name }}">
                <table class="w-full min-w-[560px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-lms-border">
                            <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Kompetensi</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Deskripsi</th>
                            <th scope="col" class="px-3 py-3 text-right text-xs font-semibold text-lms-muted">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($competencies as $competency)
                            <tr class="border-b border-[#EEF2F0] last:border-0">
                                <th scope="row" class="px-3 py-3 text-left align-top text-sm font-semibold text-lms-text">
                                    {{ $competency->name }}
                                </th>
                                <td class="px-3 py-3 align-top text-sm text-lms-muted">
                                    {{ $competency->description ?: 'Belum ada deskripsi kompetensi.' }}
                                </td>
                                <td class="px-3 py-3 align-top text-sm">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <a href="{{ route('courses.competencies.edit', [$course, $competency]) }}"
                                            class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-white px-3 py-2 text-[13px] font-semibold text-lms-accent-ink transition-colors hover:bg-lms-accent-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                            Ubah
                                        </a>

                                        <x-confirm-dialog
                                            :action="route('courses.competencies.destroy', [$course, $competency])"
                                            title="Hapus kompetensi?"
                                            description="Kompetensi ini, materi yang memakainya, dan soal terkait akan ikut terhapus."
                                        >
                                            <button type="submit"
                                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-[#E4B4AB] bg-white px-3 py-2 text-[13px] font-semibold text-[#7A1F10] transition-colors hover:bg-[#FFD9D2]/40 focus:outline-none focus:ring-2 focus:ring-[#7A1F10] focus:ring-offset-2">
                                                Hapus
                                            </button>
                                        </x-confirm-dialog>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-data-table>
        @endif
    </div>
</x-lecturer-dashboard-layout>
