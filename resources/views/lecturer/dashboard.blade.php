<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Beranda Dosen</h2>
    </x-slot>

    @php
        $pct = fn(int $n, int $total) => $total ? round(($n / $total) * 100) : 0;
        $levelBadge = [
            'Tinggi' => 'bg-red-100 text-red-700',
            'Sedang' => 'bg-yellow-100 text-yellow-700',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-none mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Sapaan --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <p class="text-gray-500">Selamat datang,</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ auth()->user()->name }}</h3>
                <p class="text-sm text-gray-500 mt-1">Kamu mengampu {{ $summary['classes'] }} kelas.</p>
            </div>

            <x-reminders />

            {{-- Ringkasan angka --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Kelas</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $summary['classes'] }}</p>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Mahasiswa</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $summary['students'] }}</p>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Rata-rata Nilai</p>
                    <p class="text-3xl font-bold text-indigo-600">@score($summary['average'] ?? null)</p>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Mahasiswa Berisiko</p>
                    <p class="text-3xl font-bold text-red-600">{{ $summary['at_risk'] }}</p>
                </div>
            </div>



            {{-- Ringkasan semua kelas --}}
            <div>
                <h4 class="font-semibold text-gray-800 mb-3">Ringkasan Kelas</h4>

                @if ($classes->isEmpty())
                    <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                        Kamu belum mengampu kelas mana pun.
                    </div>
                @else
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach ($classes as $class)
                            @php
                                $total = $class['student_count'];
                                $counts = $class['status_counts'];
                            @endphp
                            <div class="bg-white shadow-sm rounded-lg p-6">
                                <p class="text-xs font-semibold text-indigo-600">{{ $class['course']->code }}</p>
                                <h4 class="text-lg font-bold text-gray-800">{{ $class['course']->name }}</h4>
                                <p class="text-sm text-gray-500">{{ $total }} mahasiswa</p>

                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <p class="text-xs text-gray-500">Rata-rata nilai</p>
                                        <p class="text-2xl font-bold text-gray-800">@score($class['class_average'] ?? null)
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Rata-rata progres</p>
                                        <p class="text-2xl font-bold text-indigo-600">{{ $class['average_progress'] }}%
                                        </p>
                                    </div>
                                </div>

                                {{-- Sebaran status --}}
                                <div class="mt-4">
                                    <p class="text-xs text-gray-500 mb-1">Sebaran status mahasiswa</p>
                                    <div class="flex w-full h-3 rounded-full overflow-hidden bg-gray-200">
                                        <div class="bg-green-500" style="width: {{ $pct($counts['Aman'], $total) }}%">
                                        </div>
                                        <div class="bg-yellow-400"
                                            style="width: {{ $pct($counts['Perlu Perhatian'], $total) }}%"></div>
                                        <div class="bg-red-500"
                                            style="width: {{ $pct($counts['Berisiko'], $total) }}%"></div>
                                    </div>
                                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-600 mt-2">
                                        <span><span class="text-green-600">â—</span> Aman {{ $counts['Aman'] }}</span>
                                        <span><span class="text-yellow-500">â—</span> Perlu Perhatian
                                            {{ $counts['Perlu Perhatian'] }}</span>
                                        <span><span class="text-red-600">â—</span> Berisiko
                                            {{ $counts['Berisiko'] }}</span>
                                        @if ($counts['Belum Ada Data'] > 0)
                                            <span><span class="text-gray-400">â—</span> Belum ada data
                                                {{ $counts['Belum Ada Data'] }}</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Topik tersulit --}}
                                @if ($class['hardest_topic'])
                                    <p class="mt-4 text-sm text-gray-600">
                                        Topik tersulit:
                                        <span
                                            class="font-semibold text-gray-800">{{ $class['hardest_topic']['title'] }}</span>
                                        <span class="text-red-600">(rata-rata
                                            @score($class['hardest_topic']['avg']))</span>
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Peringatan mahasiswa berisiko --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-semibold text-gray-800">Peringatan: Mahasiswa Berisiko</h4>
                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                        {{ $warnings->count() }} peringatan
                    </span>
                </div>

                @if ($warnings->isEmpty())
                    <p class="text-sm text-gray-500">Tidak ada mahasiswa berisiko saat ini.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="py-2 pr-4">Mahasiswa</th>
                                    <th class="py-2 pr-4">Kelas</th>
                                    <th class="py-2 pr-4 text-right">Rata-rata</th>
                                    <th class="py-2 pr-4 text-right">Progres</th>
                                    <th class="py-2 pr-4">Level</th>
                                    <th class="py-2 pr-4">Terakhir aktif</th>
                                    <th class="py-2">Penyebab</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @foreach ($warnings as $w)
                                    @php
                                        $inactive = $w['last_login_days'];
                                        $longInactive = $inactive === null || $inactive >= config('lms.inactive_days', 7);
                                    @endphp
                                    <tr class="border-b last:border-0 align-top">
                                        <td class="py-3 pr-4">
                                            <p class="font-medium text-gray-800">{{ $w['name'] }}</p>
                                            <p class="text-xs text-gray-400">{{ $w['email'] }}</p>
                                        </td>
                                        <td class="py-3 pr-4">{{ $w['course_code'] }}</td>
                                        <td class="py-3 pr-4 text-right font-semibold text-red-600">@score($w['average'])
                                        </td>
                                        <td class="py-3 pr-4 text-right">{{ $w['progress'] }}%</td>
                                        <td class="py-3 pr-4">
                                            <span
                                                class="px-2 py-1 rounded-full text-xs font-semibold {{ $levelBadge[$w['level']] }}">
                                                {{ $w['level'] }}
                                            </span>
                                        </td>
                                        <td class="py-3 pr-4 {{ $longInactive ? 'text-red-600 font-semibold' : '' }}">
                                            @if ($inactive === null)
                                                Belum pernah
                                            @elseif ($inactive === 0)
                                                Hari ini
                                            @else
                                                {{ $inactive }} hari lalu
                                            @endif
                                        </td>
                                        <td class="py-3 text-xs text-gray-600">
                                            @foreach ($w['factors'] as $factor)
                                                <p>{{ $factor }}</p>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-4 text-xs text-gray-400">
                        Berisiko: rata-rata nilai &lt; {{ config('lms.weak_score', 60) }} atau progres belajar
                        &lt; {{ config('lms.risk_progress', 30) }}%. Aturannya sama dengan tab Analisis Kelas &gt;
                        Mahasiswa Berisiko. Tidak login â‰¥ {{ config('lms.inactive_days', 7) }} hari ditandai merah.
                    </p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

