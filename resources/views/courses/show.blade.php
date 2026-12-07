<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $course->name }}
        </h2>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        {{-- Navigasi --}}
        <div>
            <a href="{{ route('courses.index') }}" class="text-sm text-indigo-600 hover:underline">
                ← Kembali ke Mata Kuliah Saya
            </a>

            <h3 class="text-2xl font-bold text-gray-800 mt-3">
                {{ $course->name }}
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Kode Mata Kuliah: {{ $course->code }}
            </p>
        </div>

        {{-- Progres Mata Kuliah --}}
        <div class="bg-white border border-gray-100 shadow-sm rounded-xl p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                <div>
                    <h4 class="font-bold text-gray-800">
                        Progres Belajar
                    </h4>
                    <p class="text-sm text-gray-500 mt-1">
                        Pantau penyelesaian materi pada mata kuliah ini.
                    </p>
                </div>

                <span class="text-lg font-bold text-indigo-600">
                    {{ $progress }}%
                </span>
            </div>

            <div class="w-full bg-gray-100 rounded-full h-3">
                <div class="bg-indigo-600 h-3 rounded-full transition-all" style="width: {{ $progress }}%">
                </div>
            </div>

            <p class="text-sm text-gray-500 mt-3">
                {{ $done }} dari {{ $total }} materi telah diselesaikan.
            </p>
        </div>

        {{-- Daftar Topik dan Materi --}}
        <div>
            <div class="mb-4">
                <h4 class="text-xl font-bold text-gray-800">
                    Topik dan Materi Pembelajaran
                </h4>
                <p class="text-sm text-gray-500 mt-1">
                    Pelajari materi berdasarkan urutan topik yang tersedia.
                </p>
            </div>

            @forelse ($course->topics as $topic)
                <div class="bg-white border border-gray-100 shadow-sm rounded-xl p-6 mb-5">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">
                                Topik {{ $topic->order }}
                            </p>

                            <h5 class="text-lg font-bold text-gray-800 mt-1">
                                {{ $topic->title }}
                            </h5>
                        </div>

                        <span class="text-sm text-gray-500">
                            {{ $topic->materials->count() }} materi
                        </span>
                    </div>

                    {{-- Materi --}}
                    <div class="divide-y divide-gray-100">
                        @forelse ($topic->materials as $material)
                            @php
                                $isDone = in_array($material->id, $doneIds);
                            @endphp

                            <a href="{{ route('materials.show', $material) }}"
                                class="flex items-center gap-3 py-4 hover:bg-gray-50 transition rounded-lg px-2">

                                <span
                                    class="flex-shrink-0 w-7 h-7 rounded-full flex items-center justify-center
                                    {{ $isDone ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                    {{ $isDone ? '✓' : '○' }}
                                </span>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $material->title }}
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $isDone ? 'Sudah selesai dipelajari' : 'Belum selesai dipelajari' }}
                                    </p>
                                </div>

                                <span class="text-xs uppercase font-semibold text-gray-500">
                                    {{ $material->type }}
                                </span>

                                <span class="text-gray-400">→</span>
                            </a>
                        @empty
                            <p class="py-4 text-sm text-gray-500">
                                Belum ada materi untuk topik ini.
                            </p>
                        @endforelse
                    </div>

                    {{-- Kuis --}}
                    @if ($topic->questions_count > 0)
                        @php $last = $lastScores->get($topic->id); @endphp
                        <div class="mt-4 pt-4 border-t flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">Kuis Topik</p>
                                <p class="text-sm text-gray-500">
                                    {{ $topic->questions_count }} soal · Nilai terakhir:
                                    @if ($last !== null)
                                        <span
                                            class="font-semibold {{ $last >= config('lms.strong_score', 75) ? 'text-green-600' : ($last >= config('lms.weak_score', 60) ? 'text-yellow-600' : 'text-red-600') }}">
                                            @score($last)
                                        </span>
                                    @else
                                        <span class="text-gray-400">belum ada</span>
                                    @endif
                                </p>
                            </div>
                            <a href="{{ route('quiz.show', $topic) }}"
                                class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                                {{ $last !== null ? 'Kerjakan Lagi' : 'Mulai Kuis' }}
                            </a>
                        </div>
                    @endif

                </div>
            @empty
                <div class="bg-white border border-gray-100 shadow-sm rounded-xl p-6 text-gray-500">
                    Belum ada topik pembelajaran untuk mata kuliah ini.
                </div>
            @endforelse
        </div>

    </div>
</x-app-layout>
