<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $course->name }}</h2>
    </x-slot>

    @php
        $statusBadge = [
            'Aman' => 'bg-green-100 text-green-700',
            'Perlu Perhatian' => 'bg-yellow-100 text-yellow-700',
            'Berisiko' => 'bg-red-100 text-red-700',
            'Belum Ada Data' => 'bg-gray-100 text-gray-600',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="hover:underline">Kelola Mata Kuliah</a> /
                {{ $course->name }}
            </p>

            @include('lecturer.courses._tabs')
            @include('lecturer._alerts')

            {{-- Daftarkan mahasiswa --}}
            <form method="POST" action="{{ route('lecturer.students.store', $course) }}"
                class="bg-white shadow-sm rounded-lg p-6 flex flex-wrap gap-3 items-end">
                @csrf
                <div class="flex-1 min-w-[240px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Daftarkan mahasiswa</label>
                    <select name="user_id" required class="w-full rounded-lg border-gray-300 text-sm"
                        @disabled($available->isEmpty())>
                        <option value="">
                            {{ $available->isEmpty() ? 'Semua mahasiswa sudah terdaftar' : 'Pilih mahasiswa...' }}
                        </option>
                        @foreach ($available as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700"
                    @disabled($available->isEmpty())>
                    Daftarkan
                </button>
            </form>

            {{-- Daftar mahasiswa --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h4 class="font-semibold text-gray-800 mb-4">
                    Mahasiswa Terdaftar ({{ $class['student_count'] }})
                </h4>

                @if ($class['students']->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada mahasiswa terdaftar.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b">
                                    <th class="py-2 pr-4">Mahasiswa</th>
                                    <th class="py-2 pr-4 text-right">Rata-rata</th>
                                    <th class="py-2 pr-4 text-right">Progres</th>
                                    <th class="py-2 pr-4">Status</th>
                                    <th class="py-2 pr-4">Terakhir aktif</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @foreach ($class['students'] as $s)
                                    <tr class="border-b last:border-0">
                                        <td class="py-3 pr-4">
                                            <p class="font-medium text-gray-800">{{ $s['name'] }}</p>
                                            <p class="text-xs text-gray-400">{{ $s['email'] }}</p>
                                        </td>
                                        <td class="py-3 pr-4 text-right">@score($s['average'] ?? null)</td>
                                        <td class="py-3 pr-4 text-right">{{ $s['progress'] }}%</td>
                                        <td class="py-3 pr-4">
                                            <span
                                                class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusBadge[$s['status']] ?? '' }}">
                                                {{ $s['status'] }}
                                            </span>
                                        </td>
                                        <td class="py-3 pr-4">
                                            @if ($s['days_inactive'] === null)
                                                Belum pernah
                                            @elseif ($s['days_inactive'] === 0)
                                                Hari ini
                                            @else
                                                {{ $s['days_inactive'] }} hari lalu
                                            @endif
                                        </td>
                                        <td class="py-3 text-right">
                                            <form method="POST"
                                                action="{{ route('lecturer.students.destroy', [$course, $s['id']]) }}"
                                                onsubmit="return confirm('Keluarkan mahasiswa ini dari mata kuliah? Nilai dan progresnya tetap tersimpan.')">
                                                @csrf @method('DELETE')
                                                <button
                                                    class="px-3 py-1 rounded bg-red-50 text-red-600 hover:bg-red-100 text-xs">
                                                    Keluarkan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
