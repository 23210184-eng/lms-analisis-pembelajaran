<x-app-layout>
    @php
        $fmt = function ($seconds) {
            $seconds = max(0, (int) $seconds);
            $hours = intdiv($seconds, 3600);
            $minutes = intdiv($seconds % 3600, 60);

            if ($hours > 0) {
                return $hours . ' jam ' . $minutes . ' menit';
            }

            return $minutes . ' menit';
        };

        $weeks = collect($activity['weeks'] ?? []);
        $hours = $activity['hours'] ?? array_fill(0, 24, 0);

        $totalSeconds = (int) ($activity['total_seconds'] ?? 0);
        $weekSeconds = (int) ($activity['week_seconds'] ?? 0);
        $activeDays = (int) ($activity['active_days_this_week'] ?? 0);
        $peakHour = $activity['peak_hour'] ?? null;
        $daysInactive = $activity['days_inactive'] ?? null;

        $totalLogins = $weeks->sum('logins');
        $totalActiveDays = $weeks->sum('days');
        $maxWeeklyDays = max(1, $weeks->max('days') ?? 0);
        $maxLogins = max(1, $weeks->max('logins') ?? 0);
        $maxHourlyActivity = max(1, ...array_map('intval', $hours));

        $lastActive = $activity['last_active'] ?? null;
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @include('analisis._tabs')

        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pola Aktivitas</h1>
            <p class="mt-1 text-sm text-gray-500">
                Pantau kebiasaan dan konsistensi aktivitas belajarmu.
            </p>
        </div>

        @if (!($activity['has_data'] ?? false))

            <div class="bg-white border border-gray-200 rounded-xl p-8 text-center">
                <div class="text-4xl mb-3">📚</div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Belum Ada Aktivitas Belajar
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    Aktivitasmu akan ditampilkan setelah kamu mulai membuka materi atau mengerjakan kuis.
                </p>
            </div>
        @else
            {{-- Ringkasan aktivitas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Total Waktu Belajar</p>
                    <p class="mt-2 text-2xl font-bold text-indigo-600">
                        {{ $fmt($totalSeconds) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Berdasarkan aktivitas membuka materi
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Waktu Belajar Minggu Ini</p>
                    <p class="mt-2 text-2xl font-bold text-blue-600">
                        {{ $fmt($weekSeconds) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Durasi membuka materi
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Hari Aktif Minggu Ini</p>
                    <p class="mt-2 text-2xl font-bold text-green-600">
                        {{ $activeDays }} hari
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Dari 7 hari dalam seminggu
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Login (4 Minggu)</p>
                    <p class="mt-2 text-2xl font-bold text-purple-600">
                        {{ $totalLogins }} kali
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Total login selama periode pengamatan
                    </p>
                </div>

            </div>


            {{-- Aktivitas mingguan --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Aktivitas Empat Minggu Terakhir
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Perbandingan hari aktif dan jumlah login setiap minggu.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($weeks as $week)
                        @php
                            $daysWidth = ((int) $week['days'] / 7) * 100;
                            $loginWidth = $maxLogins > 0 ? ((int) $week['logins'] / $maxLogins) * 100 : 0;
                        @endphp

                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="font-semibold text-gray-800">
                                    {{ $week['label'] }}
                                </h3>
                                <span class="text-xs text-gray-500">
                                    {{ $week['days'] }} hari aktif
                                </span>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between text-xs mb-2">
                                        <span class="text-gray-600">Hari aktif</span>
                                        <span class="font-semibold text-green-700">
                                            {{ $week['days'] }}/7 hari
                                        </span>
                                    </div>
                                    <div class="h-3 rounded-full bg-gray-200 overflow-hidden">
                                        <div class="h-full bg-green-500 rounded-full"
                                            style="width: {{ $daysWidth }}%">
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between text-xs mb-2">
                                        <span class="text-gray-600">Login</span>
                                        <span class="font-semibold text-indigo-700">
                                            {{ $week['logins'] }} kali
                                        </span>
                                    </div>
                                    <div class="h-3 rounded-full bg-gray-200 overflow-hidden">
                                        <div class="h-full bg-indigo-500 rounded-full"
                                            style="width: {{ $loginWidth }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-5 mt-5 pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <span class="w-3 h-3 rounded-sm bg-green-500"></span>
                        Hari aktif
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <span class="w-3 h-3 rounded-sm bg-indigo-500"></span>
                        Jumlah login
                    </div>
                </div>
            </div>


            {{-- Pola jam aktivitas --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
                <div class="mb-5">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Pola Jam Aktivitas Belajar
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Jumlah aktivitas membuka materi, menyelesaikan materi, dan mengumpulkan kuis berdasarkan jam.
                    </p>
                </div>

                <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-12 gap-2">
                    @foreach ($hours as $hour => $count)
                        @php
                            $intensity = $count > 0 ? max(20, ($count / $maxHourlyActivity) * 100) : 0;
                        @endphp

                        <div class="text-center">
                            <div class="h-16 rounded-lg flex items-center justify-center text-sm font-semibold
                            {{ $count > 0 ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-50 text-gray-300' }}"
                                style="{{ $count > 0 ? 'background-color: rgba(99, 102, 241, ' . (0.15 + ($intensity / 100) * 0.65) . ');' : '' }}">
                                {{ $count }}
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ sprintf('%02d', $hour) }}.00
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 p-4 rounded-lg bg-indigo-50">
                    <p class="text-sm text-indigo-700 font-medium">
                        Jam aktivitas tertinggi
                    </p>
                    <p class="text-xl font-bold text-indigo-900 mt-1">
                        @if ($peakHour !== null)
                            {{ sprintf('%02d', $peakHour) }}.00–{{ sprintf('%02d', ($peakHour + 1) % 24) }}.00
                        @else
                            Belum tersedia
                        @endif
                    </p>
                </div>
            </div>

            {{-- Konsistensi belajar --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
                <h2 class="text-lg font-semibold text-gray-900">
                    Konsistensi Belajar
                </h2>
                <p class="text-sm text-gray-500 mt-1 mb-5">
                    Informasi aktivitas terakhirmu.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="p-4 rounded-lg bg-gray-50">
                        <p class="text-sm text-gray-500">Terakhir Aktif</p>
                        <p class="mt-2 font-semibold text-gray-900">
                            {{ $lastActive ? $lastActive->translatedFormat('d F Y, H:i') : 'Belum tersedia' }}
                        </p>
                    </div>

                    <div class="p-4 rounded-lg bg-gray-50">
                        <p class="text-sm text-gray-500">Jarak dari Aktivitas Terakhir</p>
                        <p class="mt-2 font-semibold text-gray-900">
                            @if ($daysInactive !== null)
                                @if ($daysInactive === 0)
                                    Hari ini
                                @else
                                    {{ $daysInactive }} hari yang lalu
                                @endif
                            @else
                                Belum tersedia
                            @endif
                        </p>
                    </div>

                </div>

                @if ($daysInactive !== null && $daysInactive >= 7)
                    <div class="mt-4 p-4 rounded-lg bg-yellow-50 text-yellow-800 text-sm">
                        Kamu sudah tidak tercatat beraktivitas selama {{ $daysInactive }} hari.
                        Yuk, mulai belajar kembali!
                    </div>
                @elseif ($daysInactive !== null && $daysInactive <= 2)
                    <div class="mt-4 p-4 rounded-lg bg-green-50 text-green-800 text-sm">
                        Bagus! Kamu masih aktif belajar. Pertahankan konsistensimu.
                    </div>
                @endif
            </div>

        @endif

    </div>

</x-app-layout>
