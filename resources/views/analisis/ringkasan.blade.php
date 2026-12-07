<x-app-layout>
    @php
        $average = $summary['average'] ?? null;
        $progress = (int) ($summary['progress'] ?? 0);
        $done = (int) ($summary['done'] ?? 0);
        $total = (int) ($summary['total'] ?? 0);
        $attempts = (int) ($summary['attempts'] ?? 0);
        $highest = $summary['highest'] ?? null;
        $lowest = $summary['lowest'] ?? null;
        $status = $summary['status'] ?? 'Belum Ada Data';
        $reasons = $summary['reasons'] ?? [];

        $statusStyle = match ($status) {
            'Aman' => [
                'badge' => 'bg-green-100 text-green-700',
                'panel' => 'bg-green-50 border-green-200',
                'dot' => 'bg-green-500',
            ],
            'Perlu Perhatian' => [
                'badge' => 'bg-yellow-100 text-yellow-700',
                'panel' => 'bg-yellow-50 border-yellow-200',
                'dot' => 'bg-yellow-500',
            ],
            'Berisiko' => [
                'badge' => 'bg-red-100 text-red-700',
                'panel' => 'bg-red-50 border-red-200',
                'dot' => 'bg-red-500',
            ],
            default => [
                'badge' => 'bg-gray-100 text-gray-700',
                'panel' => 'bg-gray-50 border-gray-200',
                'dot' => 'bg-gray-400',
            ],
        };

        $topics = collect([$highest, $lowest])
            ->filter()
            ->unique('title')
            ->values();

        $chartCount = $topics->count();
        $chartLeft = 90;
        $chartRight = 840;
        $chartTop = 25;
        $chartBottom = 245;
        $chartHeight = $chartBottom - $chartTop;
        $slotWidth = $chartCount > 0 ? ($chartRight - $chartLeft) / $chartCount : 0;
        $barWidth = min(100, $slotWidth * 0.4);
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @include('analisis._tabs')

        {{-- Judul halaman --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Ringkasan Umum
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Pantau gambaran umum perkembangan belajar, pencapaian nilai,
                dan progres penyelesaian materi.
            </p>
        </div>

        {{-- Status belajar --}}
        <div class="rounded-xl border p-5 {{ $statusStyle['panel'] }}">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-gray-600">
                        Status Belajar
                    </p>
                    <h2 class="mt-1 text-xl font-bold text-gray-900">
                        {{ $status }}
                    </h2>
                </div>

                <span
                    class="inline-flex items-center gap-2 w-fit rounded-full px-3 py-1.5 text-sm font-semibold {{ $statusStyle['badge'] }}">
                    <span class="w-2 h-2 rounded-full {{ $statusStyle['dot'] }}"></span>
                    {{ $status }}
                </span>
            </div>

            @if (!empty($reasons))
                <div class="mt-4 pt-4 border-t border-gray-200/70">
                    <p class="text-sm font-semibold text-gray-800 mb-2">
                        Keterangan
                    </p>

                    <ul class="space-y-2">
                        @foreach ($reasons as $reason)
                            <li class="flex items-start gap-2 text-sm text-gray-600">
                                <span class="text-gray-400">•</span>
                                <span>{{ $reason }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Statistik utama --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Rata-rata Nilai</p>
                <p class="text-3xl font-bold text-indigo-600 mt-2">
                    {{ $average !== null ? number_format($average, 1) : '—' }}
                </p>
                <p class="text-xs text-gray-400 mt-1">Dari seluruh pengerjaan kuis</p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Progres Belajar</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $progress }}%
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    {{ $done }} dari {{ $total }} materi selesai
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Total Percobaan Kuis</p>
                <p class="text-3xl font-bold text-purple-600 mt-2">
                    {{ $attempts }}
                </p>
                <p class="text-xs text-gray-400 mt-1">Jumlah pengerjaan kuis</p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Materi Diselesaikan</p>
                <p class="text-3xl font-bold text-green-600 mt-2">
                    {{ $done }} / {{ $total }}
                </p>
                <p class="text-xs text-gray-400 mt-1">Materi dari mata kuliah diikuti</p>
            </div>

        </div>

        {{-- Visualisasi progres belajar --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900">
                    Progres Penyelesaian Materi
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Perbandingan jumlah materi yang sudah dan belum diselesaikan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

                <div class="flex flex-col items-center justify-center">
                    <div class="relative w-48 h-48">
                        <svg viewBox="0 0 200 200" class="w-full h-full -rotate-90">
                            <circle cx="100" cy="100" r="78" fill="none" stroke="#e5e7eb"
                                stroke-width="18" />
                            <circle cx="100" cy="100" r="78" fill="none" stroke="#4f46e5"
                                stroke-width="18" stroke-linecap="round" stroke-dasharray="{{ 2 * pi() * 78 }}"
                                stroke-dashoffset="{{ 2 * pi() * 78 * (1 - min(100, max(0, $progress)) / 100) }}" />
                        </svg>

                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-4xl font-bold text-indigo-600">
                                {{ $progress }}%
                            </span>
                            <span class="text-xs text-gray-500 mt-1">
                                Progres selesai
                            </span>
                        </div>
                    </div>
                </div>

                <div class="space-y-5">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-indigo-600"></span>
                                <span class="text-sm text-gray-600">Materi selesai</span>
                            </div>
                            <span class="font-semibold text-gray-900">
                                {{ $done }} materi
                            </span>
                        </div>

                        <div class="h-3 rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full bg-indigo-600"
                                style="width: {{ min(100, max(0, $progress)) }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-gray-300"></span>
                                <span class="text-sm text-gray-600">Belum selesai</span>
                            </div>
                            <span class="font-semibold text-gray-900">
                                {{ max(0, $total - $done) }} materi
                            </span>
                        </div>

                        <div class="h-3 rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full bg-gray-300"
                                style="width: {{ $total > 0 ? (max(0, $total - $done) / $total) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="rounded-lg bg-indigo-50 p-4">
                        <p class="text-sm font-medium text-indigo-800">
                            Ringkasan Progres
                        </p>
                        <p class="text-sm text-indigo-700 mt-1">
                            Kamu telah menyelesaikan {{ $done }} dari {{ $total }}
                            materi yang tersedia pada mata kuliah yang diikuti.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Grafik perbandingan topik --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="text-lg font-semibold text-gray-900">
                    Perbandingan Nilai Topik
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Perbandingan rata-rata nilai pada topik dengan hasil tertinggi
                    dan terendah.
                </p>
            </div>

            @if ($topics->isNotEmpty())

                <div class="flex flex-wrap gap-5 text-sm mb-5">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-green-500"></span>
                        <span class="text-gray-600">Topik tertinggi</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-orange-500"></span>
                        <span class="text-gray-600">Topik terendah</span>
                    </div>
                </div>

                <div class="w-full overflow-x-auto">
                    <svg viewBox="0 0 900 310" class="w-full min-w-[500px]" role="img"
                        aria-label="Grafik perbandingan nilai topik tertinggi dan terendah">

                        @foreach ([0, 20, 40, 60, 80, 100] as $value)
                            @php
                                $y = $chartBottom - ($value / 100) * $chartHeight;
                            @endphp

                            <line x1="{{ $chartLeft }}" y1="{{ $y }}" x2="{{ $chartRight }}"
                                y2="{{ $y }}" stroke="#e5e7eb" stroke-dasharray="4 4" />

                            <text x="72" y="{{ $y + 4 }}" text-anchor="end" font-size="12" fill="#6b7280">
                                {{ $value }}
                            </text>
                        @endforeach

                        <line x1="{{ $chartLeft }}" y1="{{ $chartTop }}" x2="{{ $chartLeft }}"
                            y2="{{ $chartBottom }}" stroke="#9ca3af" />
                        <line x1="{{ $chartLeft }}" y1="{{ $chartBottom }}" x2="{{ $chartRight }}"
                            y2="{{ $chartBottom }}" stroke="#9ca3af" />

                        @foreach ($topics as $index => $topic)
                            @php
                                $value = min(100, max(0, (int) $topic['avg']));
                                $barHeight = ($value / 100) * $chartHeight;
                                $x = $chartLeft + $slotWidth * $index + ($slotWidth - $barWidth) / 2;
                                $y = $chartBottom - $barHeight;
                                $isHighest = $highest && $topic['title'] === $highest['title'];
                                $barColor = $isHighest ? '#22c55e' : '#f97316';
                            @endphp

                            <rect x="{{ $x }}" y="{{ $y }}" width="{{ $barWidth }}"
                                height="{{ $barHeight }}" rx="7" fill="{{ $barColor }}">
                                <title>{{ $topic['title'] }}: {{ $value }}</title>
                            </rect>

                            <text x="{{ $x + $barWidth / 2 }}" y="{{ max(16, $y - 10) }}" text-anchor="middle"
                                font-size="14" font-weight="bold" fill="#374151">
                                {{ $value }}
                            </text>

                            <text x="{{ $x + $barWidth / 2 }}" y="270" text-anchor="middle" font-size="12"
                                fill="#6b7280">
                                {{ $index + 1 }}
                            </text>
                        @endforeach

                        <text x="465" y="300" text-anchor="middle" font-size="12" fill="#6b7280">
                            Topik pembelajaran
                        </text>
                    </svg>
                </div>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @if ($highest)
                        <div class="rounded-lg border border-green-100 bg-green-50 p-4">
                            <p class="text-xs font-medium text-green-700">
                                Topik dengan nilai tertinggi
                            </p>
                            <p class="mt-1 font-semibold text-gray-900">
                                {{ $highest['title'] }}
                            </p>
                            <p class="mt-1 text-2xl font-bold text-green-600">
                                {{ $highest['avg'] }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $highest['attempts'] }} kali pengerjaan
                            </p>
                        </div>
                    @endif

                    @if ($lowest)
                        <div class="rounded-lg border border-orange-100 bg-orange-50 p-4">
                            <p class="text-xs font-medium text-orange-700">
                                Topik dengan nilai terendah
                            </p>
                            <p class="mt-1 font-semibold text-gray-900">
                                {{ $lowest['title'] }}
                            </p>
                            <p class="mt-1 text-2xl font-bold text-orange-600">
                                {{ $lowest['avg'] }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $lowest['attempts'] }} kali pengerjaan
                            </p>
                        </div>
                    @endif
                </div>
            @else
                <div class="py-12 text-center">
                    <p class="font-medium text-gray-700">
                        Belum ada data nilai topik.
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        Kerjakan kuis terlebih dahulu untuk melihat perbandingan topik.
                    </p>
                </div>
            @endif
        </div>

        {{-- Kriteria status belajar --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">
                    Kriteria Status Belajar
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Status ditentukan berdasarkan rata-rata nilai kuis dan progres belajar.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Kriteria</th>
                            <th class="px-5 py-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Aman
                                </span>
                            </td>
                            <td class="px-5 py-4">Nilai ≥ 75 dan progres ≥ 60%</td>
                            <td class="px-5 py-4 text-gray-600">Nilai dan progres belajar sudah baik.</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                    Perlu Perhatian
                                </span>
                            </td>
                            <td class="px-5 py-4">Tidak memenuhi kriteria Aman maupun Berisiko</td>
                            <td class="px-5 py-4 text-gray-600">Masih ada aspek belajar yang perlu ditingkatkan.</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Berisiko
                                </span>
                            </td>
                            <td class="px-5 py-4">Nilai &lt; 60 atau progres &lt; 30%</td>
                            <td class="px-5 py-4 text-gray-600">Membutuhkan perhatian dan perbaikan belajar.</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                    Belum Ada Data
                                </span>
                            </td>
                            <td class="px-5 py-4">Belum mengerjakan kuis</td>
                            <td class="px-5 py-4 text-gray-600">Status belajar belum dapat ditentukan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
