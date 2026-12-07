<x-app-layout>
    @php
        $topics = collect($mastery['topics'] ?? []);
        $counts = $mastery['counts'] ?? [
            'Kuat' => 0,
            'Cukup' => 0,
            'Lemah' => 0,
        ];

        // Nilai bulat tampil tanpa desimal (85), selain itu satu desimal (77.5)
        $fmt = fn($value) => rtrim(rtrim(number_format((float) $value, 1, '.', ''), '0'), '.');

        $getLevel = function ($avg) use ($weakThreshold, $masteredThreshold) {
            if ($avg >= $masteredThreshold) {
                return [
                    'label' => 'Kuat',
                    'class' => 'bg-green-100 text-green-700',
                    'bar' => '#16a34a',
                ];
            }

            if ($avg >= $weakThreshold) {
                return [
                    'label' => 'Cukup',
                    'class' => 'bg-yellow-100 text-yellow-700',
                    'bar' => '#eab308',
                ];
            }

            return [
                'label' => 'Lemah',
                'class' => 'bg-red-100 text-red-700',
                'bar' => '#dc2626',
            ];
        };

        $weakTopics = $topics->filter(fn($topic) => $topic['avg'] < $weakThreshold);

        // Ukuran grafik batang horizontal (tinggi mengikuti jumlah topik)
        $chartCount = $topics->count();
        $rowHeight = 46;
        $chartLeft = 250;
        $chartWidth = 560;
        $chartTop = 28;
        $axisY = $chartTop + $chartCount * $rowHeight;
        $svgHeight = $axisY + 50;
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @include('analisis._tabs')

        <div>
            <h1 class="text-2xl font-bold text-gray-900">Penguasaan Topik</h1>
            <p class="mt-1 text-sm text-gray-500">
                Lihat tingkat pemahamanmu pada setiap topik berdasarkan hasil kuis.
            </p>
        </div>

        {{-- Ringkasan kategori --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Topik Kuat</p>
                <p class="mt-2 text-3xl font-bold text-green-600">
                    {{ $counts['Kuat'] ?? 0 }}
                </p>
                <p class="mt-1 text-xs text-gray-500">Nilai rata-rata {{ $masteredThreshold }}–100</p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Topik Cukup</p>
                <p class="mt-2 text-3xl font-bold text-yellow-600">
                    {{ $counts['Cukup'] ?? 0 }}
                </p>
                <p class="mt-1 text-xs text-gray-500">Nilai rata-rata {{ $weakThreshold }}–{{ $masteredThreshold - 1 }}
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Topik Lemah</p>
                <p class="mt-2 text-3xl font-bold text-red-600">
                    {{ $counts['Lemah'] ?? 0 }}
                </p>
                <p class="mt-1 text-xs text-gray-500">Nilai rata-rata di bawah {{ $weakThreshold }}</p>
            </div>
        </div>


        {{-- Grafik penguasaan topik --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="text-lg font-semibold text-gray-900">
                    Grafik Penguasaan Topik
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Perbandingan nilai rata-rata pada setiap topik.
                </p>
            </div>

            @if ($topics->isNotEmpty())
                <div class="flex flex-wrap gap-5 text-sm mb-5">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-sm bg-green-500"></span>
                        <span class="text-gray-600">Kuat ({{ $masteredThreshold }}–100)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-sm bg-yellow-500"></span>
                        <span class="text-gray-600">Cukup ({{ $weakThreshold }}–{{ $masteredThreshold - 1 }})</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-sm bg-red-500"></span>
                        <span class="text-gray-600">Lemah (&lt;{{ $weakThreshold }})</span>
                    </div>
                </div>

                <div class="w-full overflow-x-auto">
                    <svg viewBox="0 0 900 {{ $svgHeight }}" class="w-full min-w-[640px]" role="img"
                        aria-label="Grafik nilai penguasaan setiap topik">

                        {{-- Garis bantu vertikal dan angka sumbu --}}
                        @foreach ([0, 20, 40, 60, 80, 100] as $value)
                            @php
                                $x = $chartLeft + ($value / 100) * $chartWidth;
                            @endphp

                            <line x1="{{ $x }}" y1="{{ $chartTop }}" x2="{{ $x }}"
                                y2="{{ $axisY }}" stroke="#e5e7eb" stroke-dasharray="4 4" />

                            <text x="{{ $x }}" y="{{ $axisY + 18 }}" text-anchor="middle" font-size="12"
                                fill="#6b7280">
                                {{ $value }}
                            </text>
                        @endforeach

                        {{-- Garis batas kategori Lemah dan Kuat --}}
                        @foreach ([[$weakThreshold, '#dc2626', 'Lemah'], [$masteredThreshold, '#16a34a', 'Kuat']] as [$threshold, $color, $label])
                            @php
                                $x = $chartLeft + ($threshold / 100) * $chartWidth;
                            @endphp

                            <line x1="{{ $x }}" y1="{{ $chartTop }}" x2="{{ $x }}"
                                y2="{{ $axisY }}" stroke="{{ $color }}" stroke-width="1.5"
                                stroke-dasharray="6 3" />

                            <text x="{{ $x }}" y="{{ $chartTop - 8 }}" text-anchor="middle" font-size="11"
                                fill="{{ $color }}">
                                {{ $label }} {{ $threshold }}
                            </text>
                        @endforeach

                        {{-- Sumbu --}}
                        <line x1="{{ $chartLeft }}" y1="{{ $chartTop }}" x2="{{ $chartLeft }}"
                            y2="{{ $axisY }}" stroke="#9ca3af" />

                        <line x1="{{ $chartLeft }}" y1="{{ $axisY }}" x2="{{ $chartLeft + $chartWidth }}"
                            y2="{{ $axisY }}" stroke="#9ca3af" />

                        {{-- Satu baris per topik --}}
                        @foreach ($topics as $index => $topic)
                            @php
                                $avg = min(100, max(0, (float) $topic['avg']));
                                $level = $getLevel($avg);
                                $rowTop = $chartTop + $index * $rowHeight;
                                $barWidth = ($avg / 100) * $chartWidth;
                                $topicName = \Illuminate\Support\Str::limit($topic['title'], 30);
                                $courseName = \Illuminate\Support\Str::limit($topic['course'] ?? '', 36);
                            @endphp

                            <text x="{{ $chartLeft - 12 }}" y="{{ $rowTop + 20 }}" text-anchor="end" font-size="13"
                                font-weight="600" fill="#111827">
                                {{ $topicName }}
                            </text>

                            <text x="{{ $chartLeft - 12 }}" y="{{ $rowTop + 35 }}" text-anchor="end" font-size="11"
                                fill="#6b7280">
                                {{ $courseName }}
                            </text>

                            <rect x="{{ $chartLeft }}" y="{{ $rowTop + 10 }}" width="{{ $barWidth }}"
                                height="26" rx="5" fill="{{ $level['bar'] }}">
                                <title>
                                    {{ $topic['title'] }} ({{ $topic['course'] ?? '-' }}): {{ $fmt($avg) }}
                                </title>
                            </rect>

                            <text x="{{ $chartLeft + $barWidth + 8 }}" y="{{ $rowTop + 28 }}" font-size="12"
                                font-weight="600" fill="#374151">
                                {{ $fmt($avg) }}
                            </text>
                        @endforeach

                        <text x="{{ $chartLeft + $chartWidth / 2 }}" y="{{ $axisY + 40 }}" text-anchor="middle"
                            font-size="12" fill="#6b7280">
                            Nilai rata-rata
                        </text>
                    </svg>
                </div>

                <p class="text-xs text-gray-400 mt-3">
                    Garis putus-putus merah dan hijau menunjukkan batas kategori Lemah dan Kuat.
                    Arahkan kursor ke batang untuk melihat nama lengkap topik dan nilainya.
                </p>
            @else
                <div class="py-12 text-center">
                    <p class="font-medium text-gray-700">
                        Belum ada data penguasaan topik.
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        Kerjakan kuis terlebih dahulu untuk melihat grafik penguasaan.
                    </p>
                </div>
            @endif
        </div>


        {{-- Topik yang perlu ditingkatkan --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="text-lg font-semibold text-gray-900">
                    Topik yang Perlu Ditingkatkan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Prioritaskan topik dengan nilai penguasaan di bawah {{ $weakThreshold }}.
                </p>
            </div>

            @if ($weakTopics->isNotEmpty())
                <div class="space-y-4">
                    @foreach ($weakTopics as $topic)
                        @php
                            $avg = (float) $topic['avg'];
                            $level = $getLevel($avg);
                        @endphp

                        <div class="border border-gray-100 rounded-lg p-4">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div>
                                    <p class="font-medium text-gray-900">
                                        {{ $topic['title'] }}
                                    </p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $topic['course'] ?? '-' }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-semibold text-gray-700">
                                        {{ $fmt($avg) }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $level['class'] }}">
                                        {{ $level['label'] }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-3 h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full"
                                    style="width: {{ $avg }}%; background-color: {{ $level['bar'] }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-6 text-center">
                    <p class="font-medium text-gray-700">
                        Tidak ada topik dalam kategori lemah.
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        Pertahankan hasil belajarmu!
                    </p>
                </div>
            @endif
        </div>

        {{-- Detail seluruh topik --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">
                    Detail Penguasaan Seluruh Topik
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Rincian nilai dan tingkat penguasaan setiap topik.
                </p>
            </div>

            @if ($topics->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 font-semibold">No.</th>
                                <th class="px-5 py-3 font-semibold">Topik</th>
                                <th class="px-5 py-3 font-semibold">Mata Kuliah</th>
                                <th class="px-5 py-3 font-semibold">Rata-rata</th>
                                <th class="px-5 py-3 font-semibold">Percobaan</th>
                                <th class="px-5 py-3 font-semibold">Kategori</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($topics as $index => $topic)
                                @php
                                    $avg = (float) $topic['avg'];
                                    $level = $getLevel($avg);
                                @endphp

                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4 text-gray-500">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-5 py-4 font-medium text-gray-900">
                                        {{ $topic['title'] }}
                                    </td>
                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $topic['course'] ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 font-medium text-gray-900">
                                        {{ $fmt($avg) }}
                                    </td>
                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $topic['attempts'] }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-medium {{ $level['class'] }}">
                                            {{ $level['label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center text-sm text-gray-500">
                    Belum ada data topik untuk ditampilkan.
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
