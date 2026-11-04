<x-lecturer-dashboard-layout>
    @php
        $filterBase = array_filter([
            'course' => $selectedCourse?->id,
            'q' => $search !== '' ? $search : null,
        ], fn ($value) => $value !== null);
        $activeItems = $tab === 'materi' ? $materials : $quizzes;
    @endphp

    <div class="mx-auto max-w-[1400px] space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#0F6B5E]">
                    Pengelolaan Pembelajaran
                </p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#14231F] sm:text-3xl">
                    Materi &amp; Kuis
                </h1>
                <p class="mt-1 max-w-2xl text-sm text-[#52625C]">
                    Pantau materi dan kuis dari seluruh mata kuliah yang Anda ampu.
                </p>
            </div>

            @if ($selectedCourse !== null)
                <a href="{{ $tab === 'materi'
                    ? route('courses.materials.create', $selectedCourse)
                    : route('courses.quizzes.create', $selectedCourse) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-[#0F6B5E] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#0B5D51]">
                    Tambah {{ $tab === 'materi' ? 'Materi' : 'Kuis' }}
                </a>
            @endif
        </header>

        @if (session('success'))
            <div class="rounded-xl border border-[#DDF1EC] bg-[#DDF1EC]/60 px-4 py-3 text-sm font-medium text-[#0B5D51]">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-[#FFD9D2] bg-[#FFD9D2]/40 px-4 py-3 text-sm font-medium text-[#7A1F10]">
                {{ session('error') }}
            </div>
        @endif

        <section class="rounded-xl border border-[#DDE5E1] bg-white p-5">
            <form method="GET" action="{{ route('dosen.content.index') }}"
                class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div>
                    <label for="q" class="block text-sm font-medium text-[#52625C]">Cari judul</label>
                    <input id="q" name="q" type="search" value="{{ $search }}"
                        placeholder="Judul materi atau kuis"
                        class="mt-1 block w-full rounded-lg border-[#DDE5E1] text-sm shadow-sm focus:border-[#0F6B5E] focus:ring-[#0F6B5E]">
                </div>

                <div>
                    <label for="course" class="block text-sm font-medium text-[#52625C]">Mata kuliah</label>
                    <select id="course" name="course"
                        class="mt-1 block w-full rounded-lg border-[#DDE5E1] text-sm shadow-sm focus:border-[#0F6B5E] focus:ring-[#0F6B5E]">
                        <option value="">Semua mata kuliah</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected($selectedCourse?->id === $course->id)>
                                {{ $course->name }} ({{ $course->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2 lg:col-span-2">
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-[#0F6B5E] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0B5D51]">
                        Terapkan
                    </button>
                    <a href="{{ route('dosen.content.index', ['tab' => $tab]) }}"
                        class="inline-flex items-center justify-center rounded-lg border border-[#DDE5E1] px-4 py-2 text-sm font-semibold text-[#52625C] hover:bg-[#F4F6F5]">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <div class="flex gap-2">
            <a href="{{ route('dosen.content.index', array_merge($filterBase, ['tab' => 'materi'])) }}"
                @class([
                    'inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold',
                    'bg-[#0F6B5E] text-white' => $tab === 'materi',
                    'border border-[#DDE5E1] bg-white text-[#52625C] hover:bg-[#F4F6F5]' => $tab !== 'materi',
                ])>
                Materi
            </a>
            <a href="{{ route('dosen.content.index', array_merge($filterBase, ['tab' => 'kuis'])) }}"
                @class([
                    'inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold',
                    'bg-[#0F6B5E] text-white' => $tab === 'kuis',
                    'border border-[#DDE5E1] bg-white text-[#52625C] hover:bg-[#F4F6F5]' => $tab !== 'kuis',
                ])>
                Kuis
            </a>
        </div>

        <section class="rounded-xl border border-[#DDE5E1] bg-white">
            <div class="flex flex-col gap-1 border-b border-[#DDE5E1] px-5 py-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-[#14231F]">
                        Daftar {{ $tab === 'materi' ? 'Materi' : 'Kuis' }}
                    </h2>
                    <p class="mt-1 text-sm text-[#52625C]">
                        {{ $tab === 'materi'
                            ? 'Materi beserta kompetensi terkait, jika ada.'
                            : 'Jumlah soal, jumlah pengerjaan, dan rata-rata nilai kuis.' }}
                    </p>
                </div>
                <p class="text-sm text-[#52625C]">{{ $activeItems->total() }} data</p>
            </div>

            @if ($activeItems->isEmpty())
                <div class="px-5 py-12 text-center">
                    <p class="font-semibold text-[#14231F]">
                        {{ $search !== '' || $selectedCourse !== null
                            ? 'Data tidak ditemukan'
                            : 'Belum ada '.($tab === 'materi' ? 'materi' : 'kuis') }}
                    </p>
                    <p class="mx-auto mt-2 max-w-md text-sm text-[#52625C]">
                        {{ $search !== '' || $selectedCourse !== null
                            ? 'Coba ubah kata kunci atau filter yang digunakan.'
                            : 'Data akan muncul setelah ditambahkan melalui mata kuliah.' }}
                    </p>
                </div>
            @elseif ($tab === 'materi')
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#DDE5E1]">
                        <thead class="bg-[#F4F6F5]">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#52625C]">Materi</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#52625C]">Mata Kuliah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#52625C]">Kompetensi</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-[#52625C]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DDE5E1]">
                            @foreach ($materials as $material)
                                <tr>
                                    <td class="px-4 py-4 text-sm">
                                        <p class="font-semibold text-[#14231F]">{{ $material->title }}</p>
                                        @if ($material->description)
                                            <p class="mt-1 max-w-xl text-xs text-[#52625C]">{{ $material->description }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-sm text-[#52625C]">
                                        {{ $material->course?->name }} ({{ $material->course?->code }})
                                    </td>
                                    <td class="px-4 py-4 text-sm text-[#52625C]">
                                        {{ $material->competency?->name ?? 'Tanpa kompetensi' }}
                                    </td>
                                    <td class="px-4 py-4 text-right text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('courses.materials.edit', [$material->course, $material]) }}"
                                                class="inline-flex items-center rounded-lg border border-[#DDE5E1] px-3 py-1.5 text-xs font-semibold text-[#0B5D51] hover:bg-[#DDF1EC]">
                                                Edit
                                            </a>

                                            <form action="{{ route('courses.materials.destroy', [$material->course, $material]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="inline-flex items-center rounded-lg bg-[#C2412D] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#A73523]">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#DDE5E1]">
                        <thead class="bg-[#F4F6F5]">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#52625C]">Kuis</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#52625C]">Mata Kuliah</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-[#52625C]">Jumlah Soal</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-[#52625C]">Attempt</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-[#52625C]">Rata-rata</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-[#52625C]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DDE5E1]">
                            @foreach ($quizzes as $quiz)
                                <tr>
                                    <td class="px-4 py-4 text-sm">
                                        <p class="font-semibold text-[#14231F]">{{ $quiz->title }}</p>
                                        @if ($quiz->description)
                                            <p class="mt-1 max-w-xl text-xs text-[#52625C]">{{ $quiz->description }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-sm text-[#52625C]">
                                        {{ $quiz->course?->name }} ({{ $quiz->course?->code }})
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-center text-sm text-[#52625C]">
                                        {{ $quiz->questions_count }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-center text-sm text-[#52625C]">
                                        {{ $quiz->attempts_count }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-center text-sm font-semibold text-[#14231F]">
                                        {{ $quiz->average_score !== null ? (int) round((float) $quiz->average_score) : '—' }}
                                    </td>
                                    <td class="px-4 py-4 text-right text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('courses.quizzes.questions.index', [$quiz->course, $quiz]) }}"
                                                class="inline-flex items-center rounded-lg bg-[#0F6B5E] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#0B5D51]">
                                                Kelola Soal
                                            </a>

                                            <a href="{{ route('courses.quizzes.edit', [$quiz->course, $quiz]) }}"
                                                class="inline-flex items-center rounded-lg border border-[#DDE5E1] px-3 py-1.5 text-xs font-semibold text-[#0B5D51] hover:bg-[#DDF1EC]">
                                                Edit
                                            </a>

                                            <form action="{{ route('courses.quizzes.destroy', [$quiz->course, $quiz]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kuis ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="inline-flex items-center rounded-lg bg-[#C2412D] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#A73523]">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($activeItems->hasPages())
                <div class="border-t border-[#DDE5E1] px-5 py-4">
                    {{ $activeItems->links() }}
                </div>
            @endif
        </section>
    </div>
</x-lecturer-dashboard-layout>
