
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Laporan Pembelajaran</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="space-y-2">
                <p class="text-sm text-gray-500">
                    {{ $course->code }} · {{ $course->name }}
                </p>
                @include('lecturer._alerts')
                @include('lecturer.analysis._tabs')
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Laporan Hasil Pembelajaran</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Dibuat {{ now()->format('d M Y, H:i') }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('lecturer.reports.export', $course) }}"
                       class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-medium hover:bg-green-700">
                        Ekspor Excel
                    </a>

                    <a href="{{ route('lecturer.reports.print', $course) }}"
                       target="_blank"
                       class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                        Cetak / PDF
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Jumlah Mahasiswa</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $summary['student_count'] }}</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Rata-rata Kelas</p>
                    <p class="text-3xl font-bold text-indigo-600">
                        {{ $summary['mean'] !== null ? $summary['mean'] : '-' }}
                    </p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Tingkat Kelulusan</p>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $summary['pass_rate'] !== null ? $summary['pass_rate'] . '%' : '-' }}
                    </p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Topik Dianalisis</p>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ $topics['topics']->whereNotNull('average')->count() }}
                    </p>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Status Mahasiswa</h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                    @foreach ([
                        'Aman' => 'green',
                        'Perlu Perhatian' => 'yellow',
                        'Berisiko' => 'red',
                        'Belum Ada Data' => 'gray',
                    ] as $status => $color)
                        <div class="bg-{{ $color }}-50 rounded-lg p-4">
                            <p class="text-2xl font-bold text-{{ $color }}-600">
                                {{ $summary['status_counts'][$status] }}
                            </p>
                            <p class="text-xs text-gray-600">{{ $status }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Daftar Nilai Mahasiswa</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500">
                                <th class="py-3 pr-4">No</th>
                                <th class="py-3 pr-4">Nama Mahasiswa</th>
                                <th class="py-3 pr-4">Email</th>
                                <th class="py-3 pr-4">Rata-rata Nilai</th>
                                <th class="py-3 pr-4">Progres</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($students as $student)
                                <tr>
                                    <td class="py-3 pr-4">{{ $loop->iteration }}</td>
                                    <td class="py-3 pr-4 font-medium text-gray-800">{{ $student['name'] }}</td>
                                    <td class="py-3 pr-4 text-gray-500">{{ $student['email'] }}</td>
                                    <td class="py-3 pr-4">
                                        {{ $student['average'] !== null ? $student['average'] : '-' }}
                                    </td>
                                    <td class="py-3 pr-4">{{ $student['progress'] }}%</td>
                                    <td class="py-3">
                                        @php
                                            $statusClass = match ($student['status']) {
                                                'Aman' => 'bg-green-100 text-green-700',
                                                'Perlu Perhatian' => 'bg-yellow-100 text-yellow-700',
                                                'Berisiko' => 'bg-red-100 text-red-700',
                                                default => 'bg-gray-100 text-gray-600',
                                            };
                                        @endphp
                                        <span class="px-2 py-1 rounded-full text-xs {{ $statusClass }}">
                                            {{ $student['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-5 text-center text-gray-500">
                                        Belum ada mahasiswa terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-1">Analisis Penguasaan Topik</h3>
                <p class="text-sm text-gray-500 mb-4">
                    Nilai minimal lulus: {{ $topics['pass_score'] }}.
                    Rata-rata dihitung dari seluruh percobaan kuis per mahasiswa.
                </p>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500">
                                <th class="py-3 pr-4">Topik</th>
                                <th class="py-3 pr-4">Rata-rata</th>
                                <th class="py-3 pr-4">Mengerjakan</th>
                                <th class="py-3 pr-4">Belum Mengerjakan</th>
                                <th class="py-3 pr-4">Lulus</th>
                                <th class="py-3">Kelulusan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($topics['topics'] as $topic)
                                <tr>
                                    <td class="py-3 pr-4 font-medium">{{ $topic['title'] }}</td>
                                    <td class="py-3 pr-4">{{ $topic['average'] ?? '-' }}</td>
                                    <td class="py-3 pr-4">{{ $topic['attempted'] }}</td>
                                    <td class="py-3 pr-4">{{ $topic['not_attempted'] }}</td>
                                    <td class="py-3 pr-4">{{ $topic['pass'] }}</td>
                                    <td class="py-3">{{ $topic['pass_rate'] !== null ? $topic['pass_rate'] . '%' : '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-5 text-center text-gray-500">
                                        Belum ada topik pada mata kuliah ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

