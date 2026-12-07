<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-2xl text-gray-800">Beranda</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Ringkasan aktivitas dan progres belajar kamu.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        {{-- Sapaan --}}
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
            <p class="text-sm font-medium text-indigo-600">Selamat datang kembali,</p>
            <h3 class="text-2xl lg:text-3xl font-bold text-gray-800 mt-2">
                {{ auth()->user()->name }}
            </h3>
            <p class="text-gray-500 mt-2">
                Pantau perkembangan belajarmu dan lanjutkan langkah menuju target akademikmu.
            </p>
        </section>

        <x-reminders />

        {{-- Ringkasan Progres --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h4 class="text-lg font-bold text-gray-800">Progres Belajar</h4>
                        <p class="text-sm text-gray-500 mt-1">
                            Persentase materi yang sudah kamu selesaikan.
                        </p>
                    </div>

                    <span class="text-3xl font-bold text-indigo-600">
                        {{ $progress }}%
                    </span>
                </div>

                <div class="w-full bg-gray-100 rounded-full h-4 overflow-hidden">
                    <div class="bg-indigo-600 h-4 rounded-full transition-all duration-500"
                        style="width: {{ $progress }}%">
                    </div>
                </div>

                <div class="flex justify-between items-center mt-4 text-sm">
                    <span class="text-gray-500">Materi selesai</span>
                    <span class="font-semibold text-gray-800">
                        {{ $done }} dari {{ $total }} materi
                    </span>
                </div>
            </div>

            <div class="bg-indigo-600 rounded-2xl shadow-sm p-6 lg:p-8 text-white flex flex-col justify-between">
                <div>
                    <p class="text-indigo-100 text-sm">Total materi selesai</p>
                    <h4 class="text-4xl font-bold mt-3">{{ $done }}</h4>
                    <p class="text-indigo-100 text-sm mt-2">
                        Dari {{ $total }} materi pembelajaran.
                    </p>
                </div>

                <a href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center mt-6 px-4 py-3 rounded-xl bg-white text-indigo-700 font-semibold text-sm hover:bg-indigo-50 transition">
                    Lihat Mata Kuliah
                    <span class="ml-2">&rarr;</span>
                </a>
            </div>
        </section>

        {{-- Deadline dan Rekomendasi --}}
        <section class="grid grid-cols-1 xl:grid-cols-2 gap-6">

            {{-- Deadline Terdekat --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <div>
                        <h4 class="text-lg font-bold text-gray-800">Deadline Terdekat</h4>
                        <p class="text-sm text-gray-500 mt-1">
                            Tugas yang perlu kamu perhatikan.
                        </p>
                    </div>

                    <span class="text-2xl">📅</span>
                </div>

                @forelse ($deadlines as $task)
                    <div class="border-b border-gray-100 last:border-0 py-4">
                        <p class="font-semibold text-gray-800">
                            {{ $task->title }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $task->course->name }}
                        </p>

                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <span class="text-xs text-gray-500">
                                {{ $task->due_date->translatedFormat('d M Y, H:i') }}
                            </span>

                            <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded-full">
                                {{ $task->due_date->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center">
                        <p class="text-gray-400 text-sm">
                            Tidak ada deadline dalam waktu dekat.
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- 3 Rekomendasi Teratas --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <div>
                        <h4 class="text-lg font-bold text-gray-800">
                            Rekomendasi Hari Ini
                        </h4>
                        <p class="text-sm text-gray-500 mt-1">
                            Tiga prioritas belajar yang disarankan.
                        </p>
                    </div>

                    <span class="text-2xl">💡</span>
                </div>

                @forelse ($recommendations as $rec)
                    @if ($loop->iteration <= 3)
                        @php
                            $recBadge = match ($rec['priority_label']) {
                                'Tinggi' => 'bg-red-100 text-red-700',
                                'Sedang' => 'bg-yellow-100 text-yellow-700',
                                default => 'bg-blue-100 text-blue-700',
                            };
                        @endphp

                        <a href="{{ $rec['steps'][0]['url'] ?? route('recommendations.index') }}"
                            class="block border-b border-gray-100 last:border-0 py-4 hover:bg-gray-50 rounded-lg transition px-2">

                            <div class="flex justify-between items-start gap-3">
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-800">
                                        {{ $rec['topic'] }}
                                    </p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $rec['course'] }}
                                    </p>
                                </div>

                                <span
                                    class="shrink-0 px-3 py-1 rounded-full text-xs font-semibold {{ $recBadge }}">
                                    {{ $rec['priority_label'] }}
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 mt-3">
                                {{ $rec['reasons'][0] ?? 'Disarankan untuk meningkatkan pemahaman materi.' }}
                            </p>

                            @if (!empty($rec['steps']))
                                <p class="text-sm text-indigo-600 font-medium mt-3">
                                    {{ $rec['steps'][0]['label'] }} &rarr;
                                </p>
                            @endif
                        </a>
                    @endif
                @empty
                    <div class="py-10 text-center">
                        <p class="text-gray-400 text-sm">
                            Belum ada rekomendasi belajar saat ini.
                        </p>
                    </div>
                @endforelse

                <a href="{{ route('recommendations.index') }}"
                    class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-800 mt-5">
                    Lihat semua rekomendasi &rarr;
                </a>
            </div>
        </section>

    </div>
</x-app-layout>
