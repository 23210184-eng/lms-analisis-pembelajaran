<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <header>
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#0F6B5E]">
                Analisis Pembelajaran
            </p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#14231F] sm:text-3xl">
                Mahasiswa
            </h1>
            <p class="mt-1 max-w-2xl text-sm text-[#52625C]">
                Daftar mahasiswa pada mata kuliah yang Anda ampu, diurutkan dari risiko belajar tertinggi.
            </p>
        </header>

        <section class="rounded-xl border border-[#DDE5E1] bg-white p-5">
            <form method="GET" action="{{ route('dosen.students.index') }}"
                class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">
                <div>
                    <label for="q" class="block text-sm font-medium text-[#52625C]">Cari mahasiswa</label>
                    <input id="q" name="q" type="search" value="{{ $search }}"
                        placeholder="Nama atau email"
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

                <div>
                    <label for="status" class="block text-sm font-medium text-[#52625C]">Status risiko</label>
                    <select id="status" name="status"
                        class="mt-1 block w-full rounded-lg border-[#DDE5E1] text-sm shadow-sm focus:border-[#0F6B5E] focus:ring-[#0F6B5E]">
                        <option value="">Semua status</option>
                        <option value="risiko_tinggi" @selected($status === 'risiko_tinggi')>Risiko tinggi</option>
                        <option value="waspada" @selected($status === 'waspada')>Waspada</option>
                        <option value="baik" @selected($status === 'baik')>Baik</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-[#0F6B5E] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0B5D51]">
                        Terapkan
                    </button>
                    <a href="{{ route('dosen.students.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-[#DDE5E1] px-4 py-2 text-sm font-semibold text-[#52625C] hover:bg-[#F4F6F5]">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <section class="rounded-xl border border-[#DDE5E1] bg-white">
            <div class="flex flex-col gap-1 border-b border-[#DDE5E1] px-5 py-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-[#14231F]">Daftar Mahasiswa</h2>
                    <p class="mt-1 text-sm text-[#52625C]">
                        Rata-rata nilai hanya dihitung dari percobaan kuis yang sudah dinilai.
                    </p>
                </div>
                <p class="text-sm text-[#52625C]">{{ $students->total() }} mahasiswa</p>
            </div>

            @if ($students->isEmpty())
                <div class="px-5 py-12 text-center">
                    <p class="font-semibold text-[#14231F]">
                        {{ $search !== '' || $selectedCourse !== null || $status !== null ? 'Mahasiswa tidak ditemukan' : 'Belum ada mahasiswa terdaftar' }}
                    </p>
                    <p class="mx-auto mt-2 max-w-md text-sm text-[#52625C]">
                        {{ $search !== '' || $selectedCourse !== null || $status !== null
                            ? 'Coba ubah kata kunci atau filter yang digunakan.'
                            : 'Mahasiswa yang mendaftar pada mata kuliah Anda akan muncul di sini.' }}
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#DDE5E1]">
                        <thead class="bg-[#F4F6F5]">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#52625C]">Mahasiswa</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#52625C]">Mata Kuliah</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-[#52625C]">Rata-rata</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#52625C]">Status Risiko</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#52625C]">Penyebab</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-[#52625C]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DDE5E1]">
                            @foreach ($students as $row)
                                <tr>
                                    <td class="px-4 py-4 text-sm">
                                        <p class="font-semibold text-[#14231F]">{{ $row['student']->name }}</p>
                                        <p class="text-xs text-[#52625C]">{{ $row['student']->email }}</p>
                                    </td>
                                    <td class="px-4 py-4 text-sm">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($row['courses'] as $studentCourse)
                                                <span class="inline-flex rounded-md bg-[#F4F6F5] px-2.5 py-1 text-xs font-medium text-[#52625C]">
                                                    {{ $studentCourse->code }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-center text-sm font-semibold text-[#14231F]">
                                        {{ $row['average_score'] ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                            'bg-[#FFD9D2] text-[#7A1F10]' => $row['risk_level'] === 'risiko_tinggi',
                                            'bg-[#FEF3C7] text-[#92400E]' => $row['risk_level'] === 'waspada',
                                            'bg-[#DDF1EC] text-[#0B5D51]' => $row['risk_level'] === 'baik',
                                        ])>
                                            {{ $row['risk_label'] }}
                                        </span>
                                    </td>
                                    <td class="max-w-xs px-4 py-4 text-sm text-[#52625C]">
                                        {{ $row['reason'] }}
                                    </td>
                                    <td class="px-4 py-4 text-right text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            @foreach ($row['courses'] as $studentCourse)
                                                <a href="{{ route('courses.students.show', [$studentCourse, $row['student']]) }}"
                                                    class="inline-flex items-center rounded-lg border border-[#DDE5E1] px-3 py-1.5 text-xs font-semibold text-[#0B5D51] hover:bg-[#DDF1EC]">
                                                    Detail {{ $studentCourse->code }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($students->hasPages())
                    <div class="border-t border-[#DDE5E1] px-5 py-4">
                        {{ $students->links() }}
                    </div>
                @endif
            @endif
        </section>
    </div>
</x-lecturer-dashboard-layout>
