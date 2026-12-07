<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pola Aktivitas Belajar
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Aktivitas Belajar Saya
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Ringkasan kebiasaan belajar dan aktivitas mengakses materi.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <p class="text-sm text-gray-500">Total Waktu Belajar</p>
                    <h3 class="text-2xl font-bold text-indigo-600 mt-2">
                        {{ floor($totalMinutes / 60) }} jam
                        {{ $totalMinutes % 60 }} menit
                    </h3>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <p class="text-sm text-gray-500">Hari Aktif</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">
                        {{ $activeDays }} hari
                    </h3>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <p class="text-sm text-gray-500">Kunjungan Materi</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2">
                        {{ $totalVisits }}
                    </h3>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <p class="text-sm text-gray-500">Rata-rata per Kunjungan</p>
                    <h3 class="text-2xl font-bold text-purple-600 mt-2">
                        {{ $averageMinutes }} menit
                    </h3>
                </div>

            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <h3 class="font-semibold text-lg text-gray-800 mb-6">
                    Aktivitas 7 Hari Terakhir
                </h3>

                @php
                    $maxMinutes = max(1, $dailyActivity->max('minutes'));
                @endphp

                <div class="grid grid-cols-7 gap-3 items-end h-56">
                    @foreach ($dailyActivity as $day)
                        <div class="flex flex-col items-center justify-end h-full">
                            <span class="text-xs text-gray-500 mb-2">
                                {{ $day['minutes'] }} mnt
                            </span>

                            <div class="w-full max-w-12 bg-indigo-500 rounded-t-md"
                                style="height: {{ max(4, ($day['minutes'] / $maxMinutes) * 130) }}px"></div>

                            <span class="text-xs text-gray-600 mt-3">
                                {{ $day['label'] }}
                            </span>

                            <span class="text-xs text-gray-400">
                                {{ $day['date'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-3">
                    Kebiasaan Waktu Belajar
                </h3>

                @if ($mostActiveHour !== null)
                    <p class="text-gray-600">
                        Berdasarkan kunjungan materi dalam 7 hari terakhir,
                        jam aktivitas tertinggi adalah sekitar
                        <strong>{{ $mostActiveHour }}:00</strong>.
                    </p>
                @else
                    <p class="text-gray-500">
                        Belum ada data aktivitas belajar dalam 7 hari terakhir.
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
