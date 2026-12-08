<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Analisis Kelas</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none mx-auto sm:px-6 lg:px-8">

            @if ($items->isEmpty())
                <div class="bg-white shadow-sm rounded-lg p-6 text-gray-500">
                    Kamu belum mengampu kelas mana pun.
                </div>
            @else
                <div class="grid md:grid-cols-2 gap-6">
                    @foreach ($items as $class)
                        <a href="{{ route('lecturer.analysis.summary', $class['course']) }}"
                            class="block bg-white shadow-sm rounded-lg p-6 hover:shadow-md transition">
                            <p class="text-xs font-semibold text-indigo-600">{{ $class['course']->code }}</p>
                            <h3 class="text-lg font-bold text-gray-800">{{ $class['course']->name }}</h3>

                            <div class="grid grid-cols-3 gap-3 mt-4 text-center">
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="text-xl font-bold text-gray-800">{{ $class['student_count'] }}</p>
                                    <p class="text-xs text-gray-500">Mahasiswa</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="text-xl font-bold text-indigo-600">@score($class['class_average'] ?? null)
                                    </p>
                                    <p class="text-xs text-gray-500">Rata-rata</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="text-xl font-bold text-red-600">{{ $class['status_counts']['Berisiko'] }}
                                    </p>
                                    <p class="text-xs text-gray-500">Berisiko</p>
                                </div>
                            </div>

                            <p class="mt-4 text-sm text-indigo-600 font-semibold">Buka analisis →</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>


