<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <x-page-header
            title="Pilihan Jawaban"
            subtitle="Pertanyaan: {{ $question->question }}"
        >
            <x-slot name="actions">
                <x-button :href="route('courses.quizzes.questions.options.create', [$course, $quiz, $question])">
                    + Tambah Pilihan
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

        @if ($options->isEmpty())
            <x-empty-state
                title="Belum ada pilihan jawaban"
                description="Tambahkan pilihan jawaban pertama dan tandai satu sebagai jawaban benar."
            >
                <x-slot name="action">
                    <x-button :href="route('courses.quizzes.questions.options.create', [$course, $quiz, $question])">
                        + Tambah Pilihan
                    </x-button>
                </x-slot>
            </x-empty-state>
        @else
            <x-data-table label="Daftar pilihan jawaban">
                <table class="w-full min-w-[560px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-lms-border">
                            <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Pilihan Jawaban</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Status</th>
                            <th scope="col" class="px-3 py-3 text-right text-xs font-semibold text-lms-muted">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($options as $option)
                            <tr class="border-b border-[#EEF2F0] last:border-0">
                                <th scope="row" class="px-3 py-3 text-left align-top text-sm font-semibold text-lms-text">
                                    {{ $option->option }}
                                </th>
                                <td class="px-3 py-3 align-top text-sm">
                                    @if ($option->is_correct)
                                        <x-status-tag variant="good" label="Jawaban benar" />
                                    @else
                                        <x-status-tag variant="neutral" label="Bukan jawaban benar" />
                                    @endif
                                </td>
                                <td class="px-3 py-3 align-top text-sm">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <a href="{{ route('courses.quizzes.questions.options.edit', [$course, $quiz, $question, $option]) }}"
                                            class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-white px-3 py-2 text-[13px] font-semibold text-lms-accent-ink transition-colors hover:bg-lms-accent-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                            Ubah
                                        </a>

                                        <x-confirm-dialog
                                            :action="route('courses.quizzes.questions.options.destroy', [$course, $quiz, $question, $option])"
                                            title="Hapus pilihan jawaban?"
                                            description="Pilihan jawaban ini akan dihapus dari pertanyaan."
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
