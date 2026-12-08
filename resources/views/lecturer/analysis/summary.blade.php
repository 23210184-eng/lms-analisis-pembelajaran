<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Analisis Kelas Â· Ringkasan Kelas</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none mx-auto sm:px-6 lg:px-8 space-y-6">

            @include('lecturer.analysis._tabs')
            @include('lecturer._alerts')

            @if ($data['scored_count'] === 0)
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Belum ada mahasiswa yang mengerjakan kuis, jadi nilai kelas belum bisa dianalisis.
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white shadow-sm rounded-lg p-5">
                        <p class="text-sm text-gray-500">Rata-rata Kelas</p>
                        <p class="text-3xl font-bold text-indigo-600">@score($data['mean'])</p>
                        <p class="text-xs text-gray-400 mt-1">median @score($data['median']) Â· simpangan baku
                            @score($data['std'])</p>
                    </div>
                    <div class="bg-white shadow-sm rounded-lg p-5">
                        <p class="text-sm text-gray-500">Nilai Tertinggi</p>
                        <p class="text-3xl font-bold text-green-600">@score($data['highest']['average'])</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $data['highest']['name'] }}</p>
                    </div>
                    <div class="bg-white shadow-sm rounded-lg p-5">
                        <p class="text-sm text-gray-500">Nilai Terendah</p>
                        <p class="text-3xl font-bold text-red-600">@score($data['lowest']['average'])</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $data['lowest']['name'] }}</p>
                    </div>
                    <div class="bg-white shadow-sm rounded-lg p-5">
                        <p class="text-sm text-gray-500">Mahasiswa Lulus</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $data['pass_rate'] }}%</p>
                        <p class="text-xs text-gray-400 mt-1">rata-rata nilai â‰¥ {{ $data['pass_score'] }}</p>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h4 class="font-semibold text-gray-800 mb-1">Sebaran Nilai (Histogram)</h4>
                    <p class="text-xs text-gray-400 mb-4">
                        Jumlah mahasiswa menurut rata-rata nilai kuisnya. {{ $data['scored_count'] }} dari
                        {{ $data['student_count'] }} mahasiswa sudah punya nilai.
                    </p>
                    <div class="relative h-64"><canvas id="histChart"></canvas></div>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h4 class="font-semibold text-gray-800 mb-3">Sebaran Status Mahasiswa</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                        <div class="bg-green-50 rounded-lg p-4">
                            <p class="text-2xl font-bold text-green-600">{{ $data['status_counts']['Aman'] }}</p>
                            <p class="text-xs text-gray-500">Aman</p>
                        </div>
                        <div class="bg-yellow-50 rounded-lg p-4">
                            <p class="text-2xl font-bold text-yellow-600">
                                {{ $data['status_counts']['Perlu Perhatian'] }}</p>
                            <p class="text-xs text-gray-500">Perlu Perhatian</p>
                        </div>
                        <div class="bg-red-50 rounded-lg p-4">
                            <p class="text-2xl font-bold text-red-600">{{ $data['status_counts']['Berisiko'] }}</p>
                            <p class="text-xs text-gray-500">Berisiko</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-2xl font-bold text-gray-500">{{ $data['status_counts']['Belum Ada Data'] }}
                            </p>
                            <p class="text-xs text-gray-500">Belum Ada Data</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if ($data['scored_count'] > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script>
            new Chart(document.getElementById('histChart'), {
                type: 'bar',
                data: {
                    labels: @json($data['labels']),
                    datasets: [{
                        label: 'Jumlah mahasiswa',
                        data: @json($data['bins']),
                        backgroundColor: ['#dc2626', '#ef4444', '#ca8a04', '#eab308', '#22c55e', '#16a34a'],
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
                        x: {
                            title: {
                                display: true,
                                text: 'Rata-rata nilai'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            },
                            title: {
                                display: true,
                                text: 'Mahasiswa'
                            }
                        }
                    }
                }
            });
        </script>
    @endif
</x-app-layout>

