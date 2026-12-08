
@php
    $weakScore = (int) config('lms.weak_score', 60);
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Analisis Kelas Â· Saran untuk Dosen
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none mx-auto sm:px-6 lg:px-8 space-y-6">

            @include('lecturer.analysis._tabs')
            @include('lecturer._alerts')

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 text-lg">
                    Rekomendasi Pembelajaran
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Saran disusun berdasarkan hasil kuis mahasiswa pada setiap topik.
                </p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-5">
                    <div class="rounded-lg bg-red-50 p-4">
                        <p class="text-sm text-red-700">Prioritas Tinggi</p>
                        <p class="text-3xl font-bold text-red-600">
                            {{ $data['high_count'] }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-yellow-50 p-4">
                        <p class="text-sm text-yellow-700">Prioritas Sedang</p>
                        <p class="text-3xl font-bold text-yellow-600">
                            {{ $data['medium_count'] }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-green-50 p-4">
                        <p class="text-sm text-green-700">Prioritas Rendah</p>
                        <p class="text-3xl font-bold text-green-600">
                            {{ $data['low_count'] }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-sm text-gray-600">Belum Ada Data</p>
                        <p class="text-3xl font-bold text-gray-500">
                            {{ $data['no_data_count'] }}
                        </p>
                    </div>
                </div>
            </div>

            @forelse ($data['topics'] as $topic)
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex flex-wrap justify-between gap-3">
                        <div>
                            <p class="text-xs text-gray-400">
                                Topik {{ $topic['order'] }}
                            </p>
                            <h3 class="text-lg font-semibold text-gray-800">
                                {{ $topic['title'] }}
                            </h3>
                        </div>

                        @if ($topic['priority'] === 'Tinggi')
                            <span class="h-fit rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                Prioritas Tinggi
                            </span>
                        @elseif ($topic['priority'] === 'Sedang')
                            <span class="h-fit rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                Prioritas Sedang
                            </span>
                        @elseif ($topic['priority'] === 'Rendah')
                            <span class="h-fit rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                Prioritas Rendah
                            </span>
                        @else
                            <span class="h-fit rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                Belum Ada Data
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-5">
                        <div>
                            <p class="text-xs text-gray-500">Rata-rata nilai</p>
                            <p class="text-xl font-semibold text-gray-800">
                                @score($topic['average'] ?? null)
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Sudah mengerjakan</p>
                            <p class="text-xl font-semibold text-gray-800">
                                {{ $topic['attempted'] }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Belum mencapai {{ $weakScore }}</p>
                            <p class="text-xl font-semibold text-red-600">
                                {{ $topic['not_passed'] }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Belum mengerjakan</p>
                            <p class="text-xl font-semibold text-gray-500">
                                {{ $topic['not_attempted'] }}
                            </p>
                        </div>
                    </div>

                    @if ($topic['not_passed_rate'] !== null)
                        <div class="mt-5">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">
                                    Mahasiswa yang belum mencapai nilai {{ $weakScore }}
                                </span>
                                <strong class="text-red-600">
                                    {{ $topic['not_passed_rate'] }}%
                                </strong>
                            </div>

                            <div class="w-full h-2 rounded-full bg-gray-200">
                                <div
                                    class="h-2 rounded-full bg-red-500"
                                    style="width: {{ $topic['not_passed_rate'] }}%">
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="mt-5 rounded-lg bg-indigo-50 p-4">
                        <p class="text-sm font-semibold text-indigo-800">
                            Saran tindakan dosen
                        </p>
                        <p class="text-sm text-gray-700 mt-1">
                            {{ $topic['advice'] }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Belum ada topik pada mata kuliah ini.
                </div>
            @endforelse

            <p class="text-xs text-gray-400">
                Persentase dihitung dari mahasiswa yang sudah mengerjakan kuis.
                Mahasiswa yang belum mengerjakan tidak dimasukkan sebagai mahasiswa
                yang belum menguasai.
            </p>
        </div>
    </div>
</x-app-layout>


