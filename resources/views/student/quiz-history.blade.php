@php
    $fmt = fn($value) => rtrim(rtrim(number_format((float) $value, 1, '.', ''), '0'), '.');
@endphp

<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @include('analisis._tabs')

        {{-- Judul halaman --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Riwayat Kuis
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Lihat kembali seluruh pengerjaan kuis, nilai, dan hasil belajarmu.
            </p>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">
                    Total Pengerjaan Kuis
                </p>
                <p class="mt-2 text-3xl font-bold text-indigo-600">
                    {{ $totalAttempts }}
                </p>
                <p class="mt-1 text-xs text-gray-400">
                    Seluruh percobaan kuis yang tercatat
                </p>
            </div>
        </div>

        {{-- Daftar riwayat --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

            <div class="p-5 sm:p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">
                    Daftar Pengerjaan Kuis
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Riwayat disusun dari pengerjaan terbaru.
                </p>
            </div>

            @if ($history->isNotEmpty())
                <div class="divide-y divide-gray-100">

                    @foreach ($history as $item)
                        <div class="p-5 sm:px-6 hover:bg-gray-50 transition">

                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                                {{-- Informasi kuis --}}
                                <div class="min-w-0">
                                    <p class="text-xs font-medium uppercase tracking-wide text-indigo-600">
                                        {{ $item->course_name }}
                                    </p>

                                    <h3 class="mt-1 text-base font-semibold text-gray-900">
                                        {{ $item->topic_title }}
                                    </h3>

                                    <p class="mt-2 text-sm text-gray-500">
                                        Dikerjakan:
                                        {{ $item->created_at
                                            ? \Illuminate\Support\Carbon::parse($item->created_at)->translatedFormat('d F Y, H:i')
                                            : 'Tanggal tidak tersedia' }}
                                    </p>
                                </div>

                                {{-- Nilai dan tombol --}}
                                <div class="flex items-center justify-between lg:justify-end gap-5">

                                    <div>
                                        <p class="text-xs text-gray-500">
                                            Nilai
                                        </p>
                                        <p class="mt-1 text-2xl font-bold text-indigo-600">
                                            {{ $fmt($item->score) }}
                                        </p>
                                    </div>

                                    <a href="{{ route('quiz.result', $item->id) }}"
                                        class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                                        Lihat Hasil
                                        <span class="ml-2">→</span>
                                    </a>

                                </div>
                            </div>

                        </div>
                    @endforeach

                </div>
            @else
                <div class="py-14 px-5 text-center">
                    <div class="text-4xl mb-3">📝</div>

                    <h3 class="text-lg font-semibold text-gray-900">
                        Belum Ada Riwayat Kuis
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Kamu belum mengerjakan kuis.
                        Riwayat pengerjaan akan muncul setelah kamu menyelesaikan kuis.
                    </p>
                </div>
            @endif

        </div>

    </div>
</x-app-layout>
