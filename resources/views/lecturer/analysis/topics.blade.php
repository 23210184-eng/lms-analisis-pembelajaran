@php
    $topics = $data['topics'];

    $colors = $topics->map(
        fn($t) => $t['average'] === null
            ? '#9ca3af'
            : ($t['average'] >= $masteredThreshold
                ? '#16a34a'
                : ($t['average'] >= $weakThreshold
                    ? '#ca8a04'
                    : '#dc2626')),
    );

    $hasData = $topics->whereNotNull('average')->isNotEmpty();
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Analisis Kelas · Penguasaan Topik</h2>
    </x-slot>

    @php
        $topics = $data['topics'];
        $colors = $topics->map(
            fn($t) => $t['average'] === null
                ? '#9ca3af'
                : ($t['average'] >= 75
                    ? '#16a34a'
                    : ($t['average'] >= 60
                        ? '#ca8a04'
                        : '#dc2626')),
        );
        $hasData = $topics->whereNotNull('average')->isNotEmpty();
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @include('lecturer.analysis._tabs')
            @include('lecturer._alerts')

            @if (!$hasData)
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Belum ada nilai kuis di kelas ini.
                </div>
            @else
                @if ($data['weakest'])
                    <div class="bg-red-50 border border-red-200 rounded-lg p-5">
                        <p class="text-sm text-red-700 font-semibold">Topik dengan nilai terendah</p>
                        <p class="text-xl font-bold text-gray-800 mt-1">
                            {{ $data['weakest']['title'] }}
                            <span class="text-red-600">(rata-rata {{ $data['weakest']['average'] }})</span>
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            Hanya {{ $data['weakest']['pass_rate'] }}% mahasiswa yang lulus. Pertimbangkan memperkuat
                            materi atau mengulas topik ini di kelas.
                        </p>
                    </div>
                @endif

                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h4 class="font-semibold text-gray-800 mb-4">Rata-rata Nilai Kelas per Topik</h4>
                    <div class="flex flex-wrap gap-4 text-xs mb-4">
                        <span class="text-green-600">
                            ● Kuat ({{ $masteredThreshold }}–100)
                        </span>
                        <span class="text-yellow-600">
                            ● Cukup ({{ $weakThreshold }}–{{ $masteredThreshold - 1 }})
                        </span>
                        <span class="text-red-600">
                            ● Lemah (di bawah {{ $weakThreshold }})
                        </span>
                    </div>
                    <div class="relative h-72"><canvas id="topicChart"></canvas></div>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h4 class="font-semibold text-gray-800 mb-3">Persentase Mahasiswa yang Lulus per Topik</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="py-2 pr-4">Topik</th>
                                    <th class="py-2 pr-4 text-right">Rata-rata</th>
                                    <th class="py-2 pr-4 w-56">Lulus</th>
                                    <th class="py-2 pr-4 text-right">Sudah kuis</th>
                                    <th class="py-2 text-right">Belum kuis</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @foreach ($topics as $t)
                                    <tr class="border-b last:border-0">
                                        <td class="py-3 pr-4 font-medium text-gray-800">{{ $t['order'] }}.
                                            {{ $t['title'] }}</td>
                                        <td class="py-3 pr-4 text-right">
                                            @if ($t['average'] !== null)
                                                <div
                                                    class="font-semibold
            {{ $t['average'] >= $masteredThreshold
                ? 'text-green-600'
                : ($t['average'] >= $weakThreshold
                    ? 'text-yellow-600'
                    : 'text-red-600') }}">
                                                    {{ $t['average'] }}
                                                </div>

                                                <span class="text-xs text-gray-500">
                                                    {{ $t['average'] >= $masteredThreshold ? 'Kuat' : ($t['average'] >= $weakThreshold ? 'Cukup' : 'Lemah') }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3 pr-4">
                                            @if ($t['pass_rate'] !== null)
                                                <div class="flex items-center gap-2">
                                                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                                                        <div class="h-2 rounded-full {{ $t['pass_rate'] >= 70 ? 'bg-green-500' : ($t['pass_rate'] >= 50 ? 'bg-yellow-400' : 'bg-red-500') }}"
                                                            style="width: {{ $t['pass_rate'] }}%"></div>
                                                    </div>
                                                    <span class="text-xs font-semibold w-20 text-right">
                                                        {{ $t['pass_rate'] }}%
                                                        ({{ $t['pass'] }}/{{ $t['attempted'] }})
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3 pr-4 text-right">{{ $t['attempted'] }}</td>
                                        <td class="py-3 text-right">{{ $t['not_attempted'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-4 text-xs text-gray-400">
                        Lulus: nilai rata-rata mahasiswa pada topik ≥ {{ $data['pass_score'] }}. Persentase dihitung
                        dari mahasiswa
                        yang sudah mengerjakan kuis topik tersebut.
                    </p>
                </div>
            @endif
        </div>
    </div>

    @if ($hasData)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script>
            new Chart(document.getElementById('topicChart'), {
                type: 'bar',
                data: {
                    labels: @json($topics->pluck('title')),
                    datasets: [{
                        label: 'Rata-rata nilai',
                        data: @json($topics->pluck('average')),
                        backgroundColor: @json($colors),
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            min: 0,
                            max: 100,
                            title: {
                                display: true,
                                text: 'Nilai'
                            }
                        }
                    }
                }
            });
        </script>
    @endif
</x-app-layout>
