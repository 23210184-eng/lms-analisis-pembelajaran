<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Mata Kuliah Saya
        </h2>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <div>
            <h3 class="text-2xl font-bold text-gray-800">
                Daftar Mata Kuliah
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Lihat mata kuliah yang kamu ikuti dan pantau progres belajarmu.
            </p>
        </div>

        @if ($items->isEmpty())
            <div class="bg-white shadow-sm rounded-xl p-8 text-center">
                <p class="text-gray-500">
                    Kamu belum terdaftar di mata kuliah mana pun.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach ($items as $item)
                    <a href="{{ route('courses.show', $item['course']) }}"
                        class="block bg-white border border-gray-100 shadow-sm rounded-xl p-6 hover:shadow-md hover:border-indigo-200 transition">

                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">
                                    {{ $item['course']->code }}
                                </p>

                                <h4 class="text-lg font-bold text-gray-800 mt-2">
                                    {{ $item['course']->name }}
                                </h4>
                            </div>

                            <span class="text-indigo-600 text-xl">→</span>
                        </div>

                        <p class="text-sm text-gray-500 mt-3">
                            {{ $item['topics'] }} topik
                            <span class="mx-1">·</span>
                            {{ $item['total'] }} materi
                        </p>

                        <div class="mt-6">
                            <div class="flex justify-between text-xs mb-2">
                                <span class="text-gray-500">
                                    {{ $item['done'] }} dari {{ $item['total'] }} materi selesai
                                </span>

                                <span class="font-semibold text-indigo-600">
                                    {{ $item['progress'] }}%
                                </span>
                            </div>

                            <div class="w-full bg-gray-100 rounded-full h-2.5">
                                <div class="bg-indigo-600 h-2.5 rounded-full transition-all"
                                    style="width: {{ $item['progress'] }}%">
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100 flex justify-between items-center">
                            <span class="text-sm font-medium text-indigo-600">
                                Buka Mata Kuliah
                            </span>
                            <span class="text-indigo-600">→</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>
