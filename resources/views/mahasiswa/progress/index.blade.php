<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Progres Kompetensi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Progres Kompetensi Mahasiswa
                </h1>

                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Perkembangan penguasaan kompetensi berdasarkan agregasi seluruh
                    pengerjaan kuis. Diurutkan dari kompetensi yang paling perlu
                    ditingkatkan.
                </p>
                <p>Mata kuliah: {{ $course?->name ?? 'Semua mata kuliah' }}</p>
                <form method="GET" action="{{ route('mahasiswa.progress') }}">
                    <label for="course">Filter mata kuliah</label>
                    <select id="course" name="course">
                        <option value="">Semua mata kuliah</option>
                        @foreach ($courses as $availableCourse)
                            <option value="{{ $availableCourse->id }}" @selected($course?->is($availableCourse))>{{ $availableCourse->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Terapkan</button>
                </form>
                @foreach (['terkuat' => 'Kompetensi terkuat', 'terlemah' => 'Kompetensi terlemah'] as $key => $label)
                    <p>{{ $label }}: {{ $extremes[$key] ? $extremes[$key]['competency']->name.' '.$extremes[$key]['percentage'].'%' : 'Belum ada data' }}</p>
                @endforeach

                <div class="mt-6 space-y-4">

                    @forelse ($progress as $item)

                        <div class="p-5 bg-gray-100 dark:bg-gray-700 rounded-lg">

                            <div class="flex justify-between items-center gap-3">

                                <div>
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        {{ $item['competency']->name }}
                                    </h2>

                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ $item['course']?->name }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                        Persentase penguasaan:
                                        <strong>{{ $item['percentage'] }}%</strong>
                                        ({{ $item['correct_count'] }}/{{ $item['total_questions'] }} benar)
                                    </p>
                                </div>

                                <div>
                                    @if ($item['status'] === config('lms.status_labels.mastered'))
                                        <span class="inline-block px-3 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold">
                                            {{ $item['status'] }}
                                        </span>
                                    @elseif ($item['status'] === config('lms.status_labels.practice'))
                                        <span class="inline-block px-3 py-2 bg-yellow-500 text-white rounded-lg text-sm font-semibold">
                                            {{ $item['status'] }}
                                        </span>
                                    @else
                                        <span class="inline-block px-3 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold">
                                            {{ $item['status'] }}
                                        </span>
                                    @endif
                                </div>

                            </div>

                            <div class="mt-4 w-full bg-gray-300 dark:bg-gray-600 rounded-full h-3">
                                <div
                                    class="bg-blue-600 h-3 rounded-full"
                                    style="width: {{ $item['percentage'] }}%"
                                ></div>
                            </div>

                        </div>

                    @empty

                        <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                            <p class="text-gray-700 dark:text-gray-300">
                                Belum ada data progres kompetensi.
                            </p>
                        </div>

                    @endforelse

                </div>

                <div class="mt-8">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="text-blue-600 hover:text-blue-800">
                        &larr; Kembali ke Dashboard
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
