<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @include('analisis._tabs')

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Perkembangan Nilai
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Pantau perkembangan nilai kuis dan bandingkan hasilmu dengan rata-rata kelas.
            </p>
        </div>

        {{-- Statistik nilai --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Rata-rata Nilai</p>
                <p class="text-3xl font-bold text-indigo-600 mt-2">
                    @score($averageScore)
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Nilai Tertinggi</p>
                <p class="text-3xl font-bold text-green-600 mt-2">
                    @score($highestScore)
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Nilai Terendah</p>
                <p class="text-3xl font-bold text-orange-600 mt-2">
                    @score($lowestScore)
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Total Pengerjaan</p>
                <p class="text-3xl font-bold text-purple-600 mt-2">
                    {{ $totalAttempts }}
                </p>
            </div>

        </div>

        {{-- Grafik perkembangan --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="text-lg font-semibold text-gray-900">
                    Grafik Perkembangan Nilai
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Perbandingan nilai pengerjaanmu dengan rata-rata mahasiswa
                    terdaftar pada topik yang sama.
                </p>
            </div>

            @if ($chartItems->isNotEmpty())

                <div class="flex flex-wrap gap-5 text-sm mb-5">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-indigo-600"></span>
                        <span class="text-gray-600">Nilai Saya</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-orange-500"></span>
                        <span class="text-gray-600">Rata-rata Kelas</span>
                    </div>
                </div>

                <div class="w-full overflow-x-auto">
                    <svg viewBox="0 0 900 320" class="w-full min-w-[600px]" role="img"
                        aria-label="Grafik perkembangan nilai dan rata-rata kelas">

                        @foreach ([0, 25, 50, 75, 100] as $value)
                            @php
                                $y = 260 - ($value / 100) * 230;
                            @endphp

                            <line x1="60" y1="{{ $y }}" x2="840" y2="{{ $y }}"
                                stroke="#e5e7eb" stroke-dasharray="4 4" />

                            <text x="42" y="{{ $y + 4 }}" text-anchor="end" font-size="12" fill="#6b7280">
                                {{ $value }}
                            </text>
                        @endforeach

                        <line x1="60" y1="30" x2="60" y2="260" stroke="#9ca3af" />
                        <line x1="60" y1="260" x2="840" y2="260" stroke="#9ca3af" />

                        @if ($chartItems->count() > 1)
                            <polyline points="{{ $scorePoints }}" fill="none" stroke="#4f46e5" stroke-width="3"
                                stroke-linecap="round" stroke-linejoin="round" />
                        @endif

                        @if ($classPoints !== '' && $chartItems->count() > 1)
                            <polyline points="{{ $classPoints }}" fill="none" stroke="#f97316" stroke-width="3"
                                stroke-dasharray="7 5" stroke-linecap="round" stroke-linejoin="round" />
                        @endif

                        @foreach ($chartItems as $item)
                            <circle cx="{{ $item['x'] }}" cy="{{ $item['score_y'] }}" r="5" fill="#4f46e5">
                                <title>
                                    {{ $item['topic'] }} - Nilai saya: @score($item['score'])
                                </title>
                            </circle>

                            @if ($item['class_y'] !== null)
                                <circle cx="{{ $item['x'] }}" cy="{{ $item['class_y'] }}" r="4" fill="#f97316">
                                    <title>
                                        {{ $item['topic'] }} - Rata-rata kelas: @score($item['class_average'])
                                    </title>
                                </circle>
                            @endif

                            <text x="{{ $item['x'] }}" y="282" text-anchor="middle" font-size="11" fill="#6b7280">
                                {{ $item['number'] }}
                            </text>
                        @endforeach

                        <text x="450" y="310" text-anchor="middle" font-size="12" fill="#6b7280">
                            Urutan pengerjaan kuis
                        </text>
                    </svg>
                </div>

                <p class="text-xs text-gray-400 mt-3">
                    Angka pada sumbu bawah menunjukkan urutan pengerjaan kuis.
                    Rata-rata kelas dihitung berdasarkan pengerjaan pada topik yang sama.
                </p>
            @else
                <div class="py-12 text-center">
                    <p class="font-medium text-gray-700">
                        Belum ada data perkembangan nilai.
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        Kerjakan kuis terlebih dahulu untuk melihat grafik.
                    </p>
                </div>

            @endif
        </div>

        {{-- Ringkasan per topik --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">
                    Ringkasan Nilai per Topik
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Rata-rata, nilai terbaik, dan hasil pengerjaan terakhir.
                </p>
            </div>

            @if ($topicSummary->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3">Mata Kuliah</th>
                                <th class="px-5 py-3">Topik</th>
                                <th class="px-5 py-3">Pengerjaan</th>
                                <th class="px-5 py-3">Rata-rata</th>
                                <th class="px-5 py-3">Terbaik</th>
                                <th class="px-5 py-3">Terakhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($topicSummary as $item)
                                <tr>
                                    <td class="px-5 py-4">{{ $item['course'] }}</td>
                                    <td class="px-5 py-4 font-medium text-gray-900">{{ $item['topic'] }}</td>
                                    <td class="px-5 py-4">{{ $item['attempts'] }} kali</td>
                                    <td class="px-5 py-4">@score($item['average'])</td>
                                    <td class="px-5 py-4 text-green-600 font-semibold">@score($item['best'])</td>
                                    <td class="px-5 py-4">@score($item['latest'])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="p-6 text-sm text-gray-500">
                    Belum ada ringkasan nilai per topik.
                </p>
            @endif
        </div>

    </div>
</x-app-layout>
