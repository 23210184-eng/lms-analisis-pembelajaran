<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Analisis Kelas Â· Butir Soal</h2>
    </x-slot>

    @php
        $diffBadge = [
            'Mudah' => 'bg-green-100 text-green-700',
            'Sedang' => 'bg-yellow-100 text-yellow-700',
            'Sulit' => 'bg-red-100 text-red-700',
        ];
        $discBadge = [
            'Sangat baik' => 'bg-green-100 text-green-700',
            'Baik' => 'bg-green-100 text-green-700',
            'Cukup' => 'bg-yellow-100 text-yellow-700',
            'Kurang baik' => 'bg-red-100 text-red-700',
            'Negatif' => 'bg-red-100 text-red-700',
            'Data belum cukup' => 'bg-gray-100 text-gray-500',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-none mx-auto sm:px-6 lg:px-8 space-y-6">

            @include('lecturer.analysis._tabs')
            @include('lecturer._alerts')

            @if ($data['analyzed'] === 0)
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Belum ada jawaban kuis yang tercatat untuk soal di kelas ini. Analisis butir soal muncul setelah
                    mahasiswa mengerjakan kuis.
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <div class="bg-white shadow-sm rounded-lg p-5">
                        <p class="text-sm text-gray-500">Soal Dianalisis</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $data['analyzed'] }}</p>
                    </div>
                    <div class="bg-white shadow-sm rounded-lg p-5">
                        <p class="text-sm text-gray-500">Mudah</p>
                        <p class="text-3xl font-bold text-green-600">{{ $data['counts']['Mudah'] }}</p>
                    </div>
                    <div class="bg-white shadow-sm rounded-lg p-5">
                        <p class="text-sm text-gray-500">Sedang</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ $data['counts']['Sedang'] }}</p>
                    </div>
                    <div class="bg-white shadow-sm rounded-lg p-5">
                        <p class="text-sm text-gray-500">Sulit</p>
                        <p class="text-3xl font-bold text-red-600">{{ $data['counts']['Sulit'] }}</p>
                    </div>
                    <div class="bg-white shadow-sm rounded-lg p-5">
                        <p class="text-sm text-gray-500">Perlu Diperbaiki</p>
                        <p class="text-3xl font-bold text-red-600">{{ $data['flagged']->count() }}</p>
                    </div>
                </div>

                {{-- Soal yang perlu diperbaiki --}}
                <div
                    class="bg-white shadow-sm rounded-lg p-6 border-l-4 {{ $data['flagged']->isEmpty() ? 'border-green-500' : 'border-red-500' }}">
                    <h4 class="font-semibold text-gray-800 mb-3">Soal yang Perlu Diperbaiki</h4>

                    @forelse ($data['flagged'] as $f)
                        <div class="border-b last:border-0 py-3">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <p class="font-medium text-gray-800">
                                    <span class="text-xs text-gray-400">{{ $f['topic'] }} Â· soal
                                        {{ $f['number'] }}</span><br>
                                    {{ $f['question']->text }}
                                </p>
                                <a href="{{ route('lecturer.questions.edit', $f['question']) }}"
                                    class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200 text-sm">Ubah soal</a>
                            </div>
                            <ul class="mt-2 list-disc list-inside text-sm text-red-700 space-y-1">
                                @foreach ($f['issues'] as $issue)
                                    <li>{{ $issue }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @empty
                        <p class="text-sm text-gray-600">Semua soal yang dianalisis dalam kondisi baik.</p>
                    @endforelse
                </div>

                {{-- Semua soal --}}
                <h4 class="font-semibold text-gray-800">Semua Soal</h4>

                @foreach ($data['items'] as $item)
                    <div class="bg-white shadow-sm rounded-lg p-5" x-data="{ open: false }">
                        <p class="text-xs text-gray-400">{{ $item['topic'] }} Â· soal {{ $item['number'] }}</p>
                        <p class="font-semibold text-gray-800 mt-1">{{ $item['question']->text }}</p>

                        @if ($item['answered'] === 0)
                            <p class="mt-2 text-sm text-gray-400">Belum ada jawaban.</p>
                        @else
                            <div class="flex flex-wrap items-center gap-3 mt-3 text-sm">
                                <span class="text-gray-500">{{ $item['answered'] }} jawaban</span>
                                <span>
                                    Tingkat kesulitan:
                                    <b>{{ round($item['p'] * 100) }}% benar</b>
                                    <span
                                        class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $diffBadge[$item['difficulty']] }}">
                                        {{ $item['difficulty'] }}
                                    </span>
                                </span>
                                <span>
                                    Daya pembeda:
                                    <b>{{ $item['d'] === null ? '-' : number_format($item['d'], 2, ',', '') }}</b>
                                    <span
                                        class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $discBadge[$item['discrimination']] }}">
                                        {{ $item['discrimination'] }}
                                    </span>
                                </span>
                                @if (count($item['issues']))
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Perlu diperbaiki
                                    </span>
                                @endif
                            </div>

                            <button type="button" @click="open = !open"
                                class="mt-3 text-sm text-indigo-600 hover:underline">
                                <span x-text="open ? 'Sembunyikan sebaran jawaban' : 'Lihat sebaran jawaban'"></span>
                            </button>

                            <div x-show="open" style="display: none;" class="mt-3 space-y-2">
                                @foreach ($item['choices'] as $choice)
                                    <div>
                                        <div class="flex justify-between text-sm">
                                            <span
                                                class="{{ $choice['correct'] ? 'text-green-700 font-semibold' : 'text-gray-600' }}">
                                                {{ $choice['correct'] ? 'âœ“' : 'â—‹' }} {{ $choice['text'] }}
                                            </span>
                                            <span class="text-gray-500">{{ $choice['percent'] }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full {{ $choice['correct'] ? 'bg-green-500' : 'bg-gray-400' }}"
                                                style="width: {{ $choice['percent'] }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach

                {{-- Penjelasan rumus --}}
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h4 class="font-semibold text-gray-800 mb-3">Cara membaca analisis ini</h4>
                    <div class="grid md:grid-cols-2 gap-6 text-sm text-gray-700">
                        <div>
                            <p class="font-semibold mb-1">Tingkat kesulitan (p)</p>
                            <p class="text-gray-500 mb-2">Proporsi mahasiswa yang menjawab benar.</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>p â‰¥ 70%: Mudah</li>
                                <li>30% â‰¤ p &lt; 70%: Sedang</li>
                                <li>p &lt; 30%: Sulit</li>
                            </ul>
                        </div>
                        <div>
                            <p class="font-semibold mb-1">Daya pembeda (D)</p>
                            <p class="text-gray-500 mb-2">Proporsi benar kelompok atas (27% nilai tertinggi) dikurangi
                                kelompok bawah (27% terendah).</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>D â‰¥ 0,40: Sangat baik Â· 0,30-0,39: Baik Â· 0,20-0,29: Cukup</li>
                                <li>D &lt; 0,20: Kurang baik Â· D &lt; 0: Negatif (periksa kunci jawaban)</li>
                            </ul>
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-gray-400">
                        Soal ditandai perlu diperbaiki jika terlalu sulit (p &lt; 20%), terlalu mudah (p &gt; 90%), atau
                        daya pembeda &lt; 0,20.
                        Daya pembeda baru dihitung jika ada minimal 4 percobaan kuis pada topik tersebut.
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

