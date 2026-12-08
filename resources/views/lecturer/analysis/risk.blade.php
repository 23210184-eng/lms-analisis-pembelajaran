<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Analisis Kelas Â· Mahasiswa Berisiko</h2>
    </x-slot>

    @php
        $pending = $data['pending'];
        $levelBadge = [
            'Tinggi' => 'bg-red-100 text-red-700',
            'Sedang' => 'bg-yellow-100 text-yellow-700',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-none mx-auto sm:px-6 lg:px-8 space-y-6">

            @include('lecturer.analysis._tabs')
            @include('lecturer._alerts')

            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Risiko Tinggi</p>
                    <p class="text-3xl font-bold text-red-600">{{ $data['counts']['Tinggi'] }}</p>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Risiko Sedang</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $data['counts']['Sedang'] }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h4 class="font-semibold text-gray-800 mb-4">Daftar Mahasiswa Berisiko</h4>

                @if ($data['rows']->isEmpty())
                    <p class="text-sm text-gray-500">Tidak ada mahasiswa berisiko di kelas ini.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="py-2 pr-4">Mahasiswa</th>
                                    <th class="py-2 pr-4">Level risiko</th>
                                    <th class="py-2 pr-4">Penyebab utama</th>
                                    <th class="py-2 w-72">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @foreach ($data['rows'] as $r)
                                    <tr class="border-b last:border-0 align-top">
                                        <td class="py-3 pr-4">
                                            <p class="font-medium text-gray-800">{{ $r['name'] }}</p>
                                            <p class="text-xs text-gray-400">
                                                nilai @score($r['average'] ?? null) Â· progres {{ $r['progress'] }}%
                                            </p>
                                        </td>
                                        <td class="py-3 pr-4">
                                            <span
                                                class="px-2 py-1 rounded-full text-xs font-semibold {{ $levelBadge[$r['level']] }}">
                                                {{ $r['level'] }}
                                            </span>
                                        </td>
                                        <td class="py-3 pr-4 text-xs text-gray-600">
                                            @foreach ($r['factors'] as $factor)
                                                <p>{{ $factor }}</p>
                                            @endforeach
                                        </td>
                                        <td class="py-3">
                                            @include('lecturer.analysis._remind', [
                                                'studentId' => $r['id'],
                                            ])
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-4 text-xs text-gray-400">
                        Faktor risiko: rata-rata nilai &lt; {{ config('lms.weak_score', 60) }}, progres
                        &lt; {{ config('lms.risk_progress', 30) }}%, atau tidak login
                        â‰¥ {{ config('lms.inactive_days', 7) }} hari.
                        Dua faktor atau lebih = Tinggi, satu faktor = Sedang. Pengingat muncul di Beranda mahasiswa.
                    </p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

