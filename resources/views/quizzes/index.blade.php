@php($isLecturer = Auth::user()?->isDosen())

@if ($isLecturer)
    <x-lecturer-dashboard-layout>
        <div class="mx-auto max-w-[1400px] space-y-6">
            <x-page-header
                title="Daftar Kuis"
                subtitle="Mata kuliah: {{ $course->name }} ({{ $course->code }})"
            >
                <x-slot name="actions">
                    <x-button :href="route('courses.quizzes.create', $course)">
                        + Tambah Kuis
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

            @if ($quizzes->isEmpty())
                <x-empty-state
                    title="Belum ada kuis"
                    description="Tambahkan kuis pertama, lalu isi soal dan pilihan jawabannya."
                >
                    <x-slot name="action">
                        <x-button :href="route('courses.quizzes.create', $course)">
                            + Tambah Kuis
                        </x-button>
                    </x-slot>
                </x-empty-state>
            @else
                <x-data-table label="Daftar kuis {{ $course->name }}">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-lms-border">
                                <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-lms-muted">Kuis</th>
                                <th scope="col" class="px-3 py-3 text-right text-xs font-semibold text-lms-muted">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($quizzes as $quiz)
                                <tr class="border-b border-[#EEF2F0] last:border-0">
                                    <th scope="row" class="px-3 py-3 text-left align-top text-sm">
                                        <p class="font-semibold text-lms-text">{{ $quiz->title }}</p>
                                        <p class="mt-1 text-[13px] text-lms-muted">
                                            {{ $quiz->description ?: 'Belum ada deskripsi kuis.' }}
                                        </p>
                                    </th>
                                    <td class="px-3 py-3 align-top text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('courses.quizzes.questions.index', [$course, $quiz]) }}"
                                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-white px-3 py-2 text-[13px] font-semibold text-lms-accent-ink transition-colors hover:bg-lms-accent-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                                Kelola Soal
                                            </a>

                                            <a href="{{ route('courses.quizzes.edit', [$course, $quiz]) }}"
                                                class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-white px-3 py-2 text-[13px] font-semibold text-lms-accent-ink transition-colors hover:bg-lms-accent-soft focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                                                Ubah
                                            </a>

                                            <x-confirm-dialog
                                                :action="route('courses.quizzes.destroy', [$course, $quiz])"
                                                title="Hapus kuis?"
                                                description="Kuis ini beserta soal dan pilihan jawabannya akan ikut terhapus."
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
@else
    <x-student-dashboard-layout>
        <x-page-header title="Kuis" subtitle="Mata kuliah: {{ $course->name }}" />

        <div class="py-10">
            <div class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8">

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                                Daftar Kuis
                            </h1>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Mata Kuliah: {{ $course->name }}
                            </p>
                        </div>
                    </div>

                    @if ($quizzes->isEmpty())
                        <div class="mt-6 rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                            <h2 class="font-semibold text-gray-900 dark:text-white">
                                Belum ada kuis
                            </h2>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Belum ada kuis pada mata kuliah ini.
                            </p>
                        </div>
                    @else
                        <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
                            @foreach ($quizzes as $quiz)
                                <article class="flex flex-col rounded-lg border border-gray-200 p-5 dark:border-gray-700">
                                    <div class="min-w-0">
                                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                            {{ $quiz->title }}
                                        </h2>

                                        @if ($quiz->description)
                                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                                {{ $quiz->description }}
                                            </p>
                                        @else
                                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-500">
                                                Belum ada deskripsi kuis.
                                            </p>
                                        @endif
                                    </div>

                                    <div class="mt-auto flex flex-wrap items-center gap-2 pt-5">
                                        <a href="{{ route('mahasiswa.quizzes.take', $quiz) }}"
                                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                            Mulai Kuis
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>

                <div>
                    <a href="{{ route('mahasiswa.courses.show', $course) }}"
                        class="text-sm font-semibold text-emerald-600 hover:text-emerald-500 dark:text-emerald-400">
                        &larr; Kembali ke mata kuliah
                    </a>
                </div>

            </div>
        </div>
    </x-student-dashboard-layout>
@endif
