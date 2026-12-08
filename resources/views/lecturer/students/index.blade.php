<x-app-layout>
    @php
        $statusBadge = [
            'Aman' => 'bg-green-100 text-green-700',
            'Perlu Perhatian' => 'bg-yellow-100 text-yellow-700',
            'Berisiko' => 'bg-red-100 text-red-700',
            'Belum Ada Data' => 'bg-gray-100 text-gray-600',
        ];
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="text-indigo-600 hover:underline">Kelola Mata Kuliah</a>
                <span class="mx-1">/</span>
                {{ $course->name }}
            </p>
            <div class="mt-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Mahasiswa</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Pantau mahasiswa terdaftar dan daftarkan mahasiswa baru ke mata kuliah ini.
                    </p>
                </div>
                <a href="{{ route('lecturer.students.create', $course) }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                    Daftarkan Mahasiswa
                </a>
            </div>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        <form method="GET" action="{{ route('lecturer.students.index', $course) }}"
            class="bg-white rounded-xl border border-gray-200 p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <label for="q" class="sr-only">Cari mahasiswa</label>
                    <input id="q" type="search" name="q" value="{{ $q }}"
                        placeholder="Cari nama atau email mahasiswa..."
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                        Cari
                    </button>
                    @if ($q !== '')
                        <a href="{{ route('lecturer.students.index', $course) }}"
                            class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">
                    Mahasiswa Terdaftar ({{ $class['student_count'] }})
                </h2>
                @if ($q !== '')
                    <p class="mt-1 text-sm text-gray-500">
                        Menampilkan {{ $students->count() }} hasil untuk “{{ $q }}”.
                    </p>
                @endif
            </div>

            @if ($students->isEmpty())
                <div class="p-6 text-gray-500">
                    {{ $q !== '' ? 'Tidak ada mahasiswa terdaftar yang cocok dengan pencarian.' : 'Belum ada mahasiswa terdaftar.' }}
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Mahasiswa</th>
                                <th class="px-5 py-3 font-semibold text-right">Rata-rata</th>
                                <th class="px-5 py-3 font-semibold">Progres</th>
                                <th class="px-5 py-3 font-semibold">Status</th>
                                <th class="px-5 py-3 font-semibold">Terakhir Aktif</th>
                                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($students as $student)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-gray-900">{{ $student['name'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $student['email'] }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-right text-gray-700">@score($student['average'] ?? null)</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2 min-w-28">
                                            <div class="h-2 flex-1 rounded-full bg-gray-100 overflow-hidden">
                                                <div class="h-full rounded-full bg-indigo-600" style="width: {{ $student['progress'] }}%"></div>
                                            </div>
                                            <span class="text-xs text-gray-600 w-10 text-right">{{ $student['progress'] }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusBadge[$student['status']] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ $student['status'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-gray-700">
                                        @if ($student['days_inactive'] === null)
                                            Belum pernah
                                        @elseif ($student['days_inactive'] === 0)
                                            Hari ini
                                        @else
                                            {{ $student['days_inactive'] }} hari lalu
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end">
                                            <form method="POST"
                                                action="{{ route('lecturer.students.destroy', [$course, $student['id']]) }}"
                                                onsubmit="return confirm('Keluarkan mahasiswa ini dari mata kuliah? Nilai dan progresnya tetap tersimpan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100">
                                                    Keluarkan
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
