<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Analisis Kelas Â· Keaktifan Mahasiswa</h2>
    </x-slot>

    @php
        $fmtMin = fn(int $m) => $m >= 60 ? intdiv($m, 60) . ' jam ' . $m % 60 . ' mnt' : $m . ' mnt';
        $loginLabel = fn($d) => $d === null ? 'Belum pernah' : ($d === 0 ? 'Hari ini' : $d . ' hari lalu');
        $pending = $data['pending'];
    @endphp

    <div class="py-8">
        <div class="max-w-none mx-auto sm:px-6 lg:px-8 space-y-6">

            @include('lecturer.analysis._tabs')
            @include('lecturer._alerts')

            {{-- Peringkat keaktifan --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h4 class="font-semibold text-gray-800 mb-1">Peringkat Keaktifan</h4>
                <p class="text-xs text-gray-400 mb-4">
                    Berdasarkan {{ $data['window'] }} hari terakhir, diurutkan dari hari aktif terbanyak, lalu total
                    waktu belajar.
                    Aktivitas dihitung di seluruh platform.
                </p>

                @if ($data['ranking']->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada mahasiswa terdaftar.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="py-2 pr-3">#</th>
                                    <th class="py-2 pr-4">Mahasiswa</th>
                                    <th class="py-2 pr-4 w-48">Hari aktif</th>
                                    <th class="py-2 pr-4 text-right">Waktu belajar</th>
                                    <th class="py-2 pr-4 text-right">Kuis</th>
                                    <th class="py-2 pr-4 text-right">Materi selesai</th>
                                    <th class="py-2">Terakhir login</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @foreach ($data['ranking'] as $s)
                                    <tr class="border-b last:border-0">
                                        <td class="py-3 pr-3 font-bold text-gray-400">{{ $s['rank'] }}</td>
                                        <td class="py-3 pr-4 font-medium text-gray-800">{{ $s['name'] }}</td>
                                        <td class="py-3 pr-4">
                                            <div class="flex items-center gap-2">
                                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                                    <div class="bg-indigo-600 h-2 rounded-full"
                                                        style="width: {{ round(($s['active_days'] / $data['window']) * 100) }}%">
                                                    </div>
                                                </div>
                                                <span class="text-xs font-semibold w-12 text-right">
                                                    {{ $s['active_days'] }}/{{ $data['window'] }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3 pr-4 text-right">{{ $fmtMin($s['study_minutes']) }}</td>
                                        <td class="py-3 pr-4 text-right">{{ $s['quizzes'] }}</td>
                                        <td class="py-3 pr-4 text-right">{{ $s['completed'] }}</td>
                                        <td class="py-3">{{ $loginLabel($s['last_login_days']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Mahasiswa pasif --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex items-center justify-between mb-1">
                    <h4 class="font-semibold text-gray-800">Mahasiswa Pasif</h4>
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                        {{ $data['passive']->count() }} mahasiswa
                    </span>
                </div>
                <p class="text-xs text-gray-400 mb-4">
                    Tidak login selama {{ $data['inactive_days'] }} hari atau lebih.
                </p>

                @forelse ($data['passive'] as $s)
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b last:border-0 py-3">
                        <div>
                            <p class="font-medium text-gray-800">{{ $s['name'] }}</p>
                            <p class="text-sm text-red-600 font-semibold">
                                {{ $s['last_login_days'] === null ? 'Belum pernah login' : 'Tidak login ' . $s['last_login_days'] . ' hari' }}
                            </p>
                        </div>
                        <div class="w-full md:w-80">
                            @include('lecturer.analysis._remind', ['studentId' => $s['id']])
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Semua mahasiswa aktif login dalam {{ $data['inactive_days'] }}
                        hari terakhir.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

