<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Rekomendasi Belajar
        </h2>
    </x-slot>

    @php
        $border = [
            'Tinggi' => 'border-red-500',
            'Sedang' => 'border-yellow-500',
            'Rendah' => 'border-blue-400',
        ];

        $badge = [
            'Tinggi' => 'bg-red-100 text-red-700',
            'Sedang' => 'bg-yellow-100 text-yellow-700',
            'Rendah' => 'bg-blue-100 text-blue-700',
        ];
    @endphp

    <div class="py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="rounded-lg bg-green-50 text-green-700 p-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Ringkasan rekomendasi aktif --}}
            <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <p class="text-sm text-gray-500">Prioritas Tinggi</p>
                    <p class="text-3xl font-bold text-red-600 mt-2">
                        {{ $counts['Tinggi'] ?? 0 }}
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <p class="text-sm text-gray-500">Prioritas Sedang</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">
                        {{ $counts['Sedang'] ?? 0 }}
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <p class="text-sm text-gray-500">Prioritas Rendah</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">
                        {{ $counts['Rendah'] ?? 0 }}
                    </p>
                </div>
            </section>


            {{-- Materi yang Disarankan --}}
            <section class="space-y-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">
                        Materi yang Disarankan
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Materi dipilih berdasarkan hasil kuis dan progres penyelesaian belajarmu.
                    </p>
                </div>

                @php
                    $recommendedMaterials = $items->flatMap(function ($item) {
                        return collect($item['materials'] ?? [])->map(function ($material) use ($item) {
                            return array_merge($material, [
                                'topic' => $item['topic'],
                                'course' => $item['course'],
                                'priority_label' => $item['priority_label'],
                            ]);
                        });
                    });
                @endphp

                @forelse ($recommendedMaterials as $material)
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                            <div class="flex-1">
                                <p class="text-xs text-gray-400">
                                    {{ $material['course'] }} / {{ $material['topic'] }}
                                </p>

                                <h4 class="text-lg font-bold text-gray-800 mt-2">
                                    {{ $material['title'] }}
                                </h4>

                                <div class="flex flex-wrap items-center gap-2 mt-3">
                                    <span
                                        class="px-2 py-1 rounded-md bg-indigo-50 text-indigo-700 text-xs font-semibold uppercase">
                                        {{ $material['type'] }}
                                    </span>

                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-semibold {{ $badge[$material['priority_label']] ?? 'bg-gray-100 text-gray-700' }}">
                                        Prioritas {{ $material['priority_label'] }}
                                    </span>

                                    @if ($material['is_completed'])
                                        <span
                                            class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                            Sudah selesai
                                        </span>
                                    @else
                                        <span
                                            class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                                            Belum selesai
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-4">
                                    <p class="text-sm font-semibold text-gray-700">
                                        Alasan rekomendasi
                                    </p>
                                    <p class="text-sm text-gray-600 mt-1">
                                        {{ $material['reason'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0">
                                <a href="{{ $material['url'] }}"
                                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                                    Buka Materi
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="bg-white rounded-xl border border-gray-100 p-6">
                        <p class="font-semibold text-gray-800">
                            Belum ada materi yang perlu direkomendasikan.
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Terus pertahankan progres belajarmu dan selesaikan materi yang tersedia.
                        </p>
                    </div>
                @endforelse
            </section>

            {{-- Latihan Soal yang Disarankan --}}
            <section class="space-y-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">
                        Latihan Soal yang Disarankan
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Latihan dipilih berdasarkan hasil kuis dan target nilai belajarmu.
                    </p>
                </div>

                @php
                    $recommendedPractices = $items->filter(fn($item) => !empty($item['practice']))->values();
                @endphp

                @forelse ($recommendedPractices as $item)
                    @php
                        $practice = $item['practice'];
                    @endphp

                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                            <div class="flex-1">
                                <p class="text-xs text-gray-400">
                                    {{ $item['course'] }}
                                </p>

                                <h4 class="text-lg font-bold text-gray-800 mt-1">
                                    {{ $item['topic'] }}
                                </h4>

                                <div class="flex flex-wrap items-center gap-2 mt-3">
                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-semibold {{ $badge[$item['priority_label']] ?? 'bg-gray-100 text-gray-700' }}">
                                        Prioritas {{ $item['priority_label'] }}
                                    </span>

                                    <span
                                        class="px-2 py-1 rounded-md bg-indigo-50 text-indigo-700 text-xs font-semibold">
                                        {{ $practice['question_count'] }} soal tersedia
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-3 mt-4">
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <p class="text-xs text-gray-500">Rata-rata nilai</p>
                                        <p class="text-xl font-bold text-gray-800 mt-1">
                                            @score($practice['average'])
                                        </p>
                                    </div>

                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <p class="text-xs text-gray-500">Target nilai</p>
                                        <p class="text-xl font-bold text-indigo-600 mt-1">
                                            @score($practice['target_score'])
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <p class="text-sm font-semibold text-gray-700">
                                        Alasan rekomendasi
                                    </p>
                                    <p class="text-sm text-gray-600 mt-1">
                                        {{ $practice['reason'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0">
                                <a href="{{ $practice['url'] }}"
                                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                                    Kerjakan Latihan
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="bg-white rounded-xl border border-gray-100 p-6">
                        <p class="font-semibold text-gray-800">
                            Belum ada latihan yang perlu direkomendasikan.
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Hasil kuismu sudah memenuhi target atau belum tersedia soal untuk dikerjakan.
                        </p>
                    </div>
                @endforelse
            </section>

            {{-- Jalur Belajar --}}
            @php
                $learningPathItems = $items->filter(fn($item) => !empty($item['learning_path']));
            @endphp

            <section class="space-y-5">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">
                        Jalur Belajar
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Ikuti tahapan belajar berikut untuk meningkatkan pemahaman
                        dan mencapai target nilai.
                    </p>
                </div>

                @forelse ($learningPathItems as $item)
                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="text-sm text-gray-500">
                                    {{ $item['course'] }}
                                </p>
                                <h3 class="mt-1 text-lg font-semibold text-gray-900">
                                    {{ $item['topic'] }}
                                </h3>
                            </div>

                            <span @class([
                                'rounded-full px-3 py-1 text-xs font-semibold',
                                'bg-red-100 text-red-700' => $item['priority'] === 3,
                                'bg-amber-100 text-amber-700' => $item['priority'] === 2,
                                'bg-blue-100 text-blue-700' => $item['priority'] === 1,
                            ])>
                                Prioritas {{ $item['priority_label'] }}
                            </span>
                        </div>

                        <div class="space-y-4">
                            @foreach ($item['learning_path'] as $step)
                                <div class="flex gap-4">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">
                                            {{ $step['number'] }}
                                        </div>

                                        @if (!$loop->last)
                                            <div class="mt-2 min-h-8 w-px bg-gray-200"></div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1 pb-4">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="font-semibold text-gray-900">
                                                {{ $step['title'] }}
                                            </h4>

                                            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs text-gray-600">
                                                {{ $step['type'] }}
                                            </span>
                                        </div>

                                        <p class="mt-1 text-sm leading-6 text-gray-600">
                                            {{ $step['description'] }}
                                        </p>

                                        <a href="{{ $step['url'] }}"
                                            class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                            {{ $step['type'] === 'Evaluasi' ? 'Lihat Analisis' : 'Mulai Tahap Ini' }}
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center">
                        <h3 class="font-semibold text-gray-800">
                            Belum ada jalur belajar
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Jalur belajar akan muncul ketika ada materi atau latihan
                            yang perlu kamu selesaikan.
                        </p>
                    </div>
                @endforelse
            </section>



            {{-- Riwayat rekomendasi --}}
            <section class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Riwayat Rekomendasi
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Catatan rekomendasi yang pernah diberikan kepadamu.
                        </p>
                    </div>

                    <div class="flex gap-4 text-sm">
                        <span class="text-yellow-700">
                            Belum dikerjakan: {{ $historyCounts['pending'] }}
                        </span>
                        <span class="text-green-700">
                            Selesai: {{ $historyCounts['completed'] }}
                        </span>
                    </div>
                </div>

                @forelse ($history as $record)
                    <div class="border-t py-5 first:border-t-0">
                        <div class="flex flex-col lg:flex-row lg:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-semibold text-gray-800">
                                        {{ $record->topic_title }}
                                    </h4>

                                    @if ($record->status === 'completed')
                                        <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                            Selesai
                                        </span>
                                    @elseif ($record->status === 'obsolete')
                                        <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-600">
                                            Tidak berlaku lagi
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">
                                            Belum Dikerjakan
                                        </span>
                                    @endif

                                    <span
                                        class="px-2 py-1 rounded-full text-xs {{ $badge[$record->priority_label] ?? 'bg-gray-100 text-gray-700' }}">
                                        Prioritas {{ $record->priority_label }}
                                    </span>
                                </div>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $record->course_title ?? 'Mata kuliah tidak tersedia' }}
                                </p>

                                @if ($record->reason)
                                    <p class="text-sm text-gray-600 mt-2">
                                        {{ $record->reason }}
                                    </p>
                                @endif

                                <p class="text-xs text-gray-400 mt-2">
                                    Dibuat {{ $record->created_at->translatedFormat('d M Y, H:i') }}

                                    @if ($record->completed_at)
                                        · Diselesaikan {{ $record->completed_at->translatedFormat('d M Y, H:i') }}
                                    @endif
                                </p>

                                @if (!empty($record->steps))
                                    <div class="mt-3 space-y-1">
                                        @foreach ($record->steps as $step)
                                            <a href="{{ $step['url'] }}"
                                                class="block text-sm text-indigo-600 hover:underline">
                                                {{ $step['type'] }}: {{ $step['label'] }} →
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-start">
                                @if ($record->status === 'pending')
                                    <form method="POST"
                                        action="{{ route('recommendations.history.complete', $record) }}">
                                        @csrf

                                        <button type="submit"
                                            class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @elseif ($record->status === 'completed')
                                    <form method="POST"
                                        action="{{ route('recommendations.history.reopen', $record) }}">
                                        @csrf

                                        <button type="submit"
                                            class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                                            Kerjakan Lagi
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">
                        Belum ada riwayat rekomendasi.
                    </p>
                @endforelse

                <div class="mt-5">
                    {{ $history->links() }}
                </div>
            </section>

            </>
        </div>
</x-app-layout>
