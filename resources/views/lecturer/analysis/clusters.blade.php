<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Analisis Kelas Â· Kelompok Belajar</h2>
    </x-slot>

    @php
        $fmtMin = fn(int $m) => $m >= 60 ? intdiv($m, 60) . ' jam ' . $m % 60 . ' mnt' : $m . ' mnt';
    @endphp

    <div class="py-8">
        <div class="max-w-none mx-auto sm:px-6 lg:px-8 space-y-6">

            @include('lecturer.analysis._tabs')
            @include('lecturer._alerts')

            {{-- Pilih jumlah kelompok --}}
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <span class="text-gray-500">Jumlah kelompok:</span>
                @foreach ([2, 3, 4] as $option)
                    <a href="{{ route('lecturer.analysis.clusters', ['course' => $course->id, 'k' => $option]) }}"
                        class="px-3 py-1 rounded-full border
                              {{ $data['k'] === $option ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                        {{ $option }}
                    </a>
                @endforeach
            </div>

            @if (!$data['enough'])
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Data belum cukup untuk pengelompokan. Dibutuhkan minimal {{ max(3, $data['k']) }} mahasiswa yang
                    sudah
                    punya nilai kuis (saat ini {{ $data['count'] }}).
                </div>
            @else
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h4 class="font-semibold text-gray-800 mb-1">Peta Kelompok Belajar</h4>
                    <p class="text-xs text-gray-400 mb-4">
                        Setiap titik adalah satu mahasiswa. Dikelompokkan dengan K-Means berdasarkan rata-rata nilai,
                        progres,
                        hari aktif, dan waktu belajar ({{ config('lms.activity.window_days', 30) }} hari terakhir).
                    </p>
                    <div class="relative h-80"><canvas id="clusterChart"></canvas></div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    @foreach ($data['clusters'] as $cluster)
                        <div class="bg-white shadow-sm rounded-lg p-6 border-t-4"
                            style="border-color: {{ $cluster['color'] }}">
                            <p class="text-xs font-semibold" style="color: {{ $cluster['color'] }}">
                                Kelompok {{ $cluster['letter'] }} Â· {{ $cluster['size'] }} mahasiswa
                            </p>
                            <h4 class="text-lg font-bold text-gray-800">{{ $cluster['title'] }}</h4>
                            <p class="text-sm text-gray-600 mt-1">{{ $cluster['advice'] }}</p>

                            <div class="grid grid-cols-4 gap-2 mt-4 text-center">
                                <div class="bg-gray-50 rounded-lg p-2">
                                    <p class="font-bold text-gray-800">@score($cluster['avg_average'])</p>
                                    <p class="text-[11px] text-gray-500">Nilai</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-2">
                                    <p class="font-bold text-gray-800">{{ $cluster['avg_progress'] }}%</p>
                                    <p class="text-[11px] text-gray-500">Progres</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-2">
                                    <p class="font-bold text-gray-800">{{ $cluster['avg_days'] }}</p>
                                    <p class="text-[11px] text-gray-500">Hari aktif</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-2">
                                    <p class="font-bold text-gray-800">{{ $fmtMin($cluster['avg_minutes']) }}</p>
                                    <p class="text-[11px] text-gray-500">Belajar</p>
                                </div>
                            </div>

                            <ul class="mt-4 divide-y text-sm">
                                @foreach ($cluster['members'] as $m)
                                    <li class="flex justify-between py-1.5">
                                        <span class="text-gray-800">{{ $m['name'] }}</span>
                                        <span class="text-gray-500">
                                            nilai @score($m['average']) Â· {{ $m['active_days'] }} hari aktif
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                @if ($data['excluded']->isNotEmpty())
                    <div class="bg-gray-50 border rounded-lg p-4 text-sm text-gray-600">
                        Belum diikutkan karena belum punya nilai kuis:
                        {{ $data['excluded']->pluck('name')->implode(', ') }}.
                    </div>
                @endif
            @endif
        </div>
    </div>


    @if ($data['enough'])
        @php
            $clusterChartDatasets = collect($data['clusters'])
                ->map(function ($cluster) {
                    return [
                        'label' => 'Kelompok ' . $cluster['letter'] . ': ' . $cluster['title'],
                        'backgroundColor' => $cluster['color'],
                        'pointRadius' => 7,
                        'data' => collect($cluster['members'])
                            ->map(
                                fn($member) => [
                                    'x' => $member['average'],
                                    'y' => $member['active_days'],
                                    'name' => $member['name'],
                                ],
                            )
                            ->values()
                            ->all(),
                    ];
                })
                ->values()
                ->all();
        @endphp

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

        <script>
            new Chart(document.getElementById('clusterChart'), {
                type: 'scatter',
                data: {
                    datasets: @json($clusterChartDatasets)
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            min: 0,
                            max: 100,
                            title: {
                                display: true,
                                text: 'Rata-rata nilai'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Hari aktif ({{ config('lms.activity.window_days', 30) }} hari terakhir)'
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    return ctx.raw.name +
                                        ' (nilai ' +
                                        Number(ctx.raw.x).toLocaleString('id-ID') +
                                        ', ' + ctx.raw.y + ' hari aktif)';
                                }
                            }
                        }
                    }
                }
            });
        </script>
    @endif

</x-app-layout>

