<x-app-layout>
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('lecturer.courses.index') }}" class="text-indigo-600 hover:underline">Kelola Mata Kuliah</a>
                <span class="mx-1">/</span>
                <a href="{{ route('lecturer.students.index', $course) }}" class="text-indigo-600 hover:underline">{{ $course->name }}</a>
                <span class="mx-1">/</span>
                Daftarkan Mahasiswa
            </p>
            <h1 class="mt-3 text-2xl font-bold text-gray-900">Daftarkan Mahasiswa</h1>
            <p class="mt-1 text-sm text-gray-500">Pilih satu atau beberapa mahasiswa untuk didaftarkan ke {{ $course->name }}.</p>
        </div>

        @include('lecturer.courses._tabs')
        @include('lecturer._alerts')

        <form method="GET" action="{{ route('lecturer.students.create', $course) }}"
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
                        <a href="{{ route('lecturer.students.create', $course) }}"
                            class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <form method="POST" action="{{ route('lecturer.students.store', $course) }}"
            class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            @csrf

            <div class="p-5 sm:p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Mahasiswa Belum Terdaftar</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Pilih mahasiswa yang ingin didaftarkan. Centang “Pilih semua” untuk memilih seluruh baris di halaman ini.
                </p>
                @error('user_ids')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('user_ids.*')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if ($available->isEmpty())
                <div class="p-6 text-gray-500">
                    {{ $q !== '' ? 'Tidak ada mahasiswa yang cocok dengan pencarian.' : 'Semua mahasiswa sudah terdaftar pada mata kuliah ini.' }}
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 w-16">
                                    <input type="checkbox"
                                        onclick="document.querySelectorAll('.student-checkbox').forEach((checkbox) => checkbox.checked = this.checked)"
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                        title="Pilih semua mahasiswa di halaman ini">
                                </th>
                                <th class="px-5 py-3 font-semibold">Nama</th>
                                <th class="px-5 py-3 font-semibold">Email</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($available as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <input type="checkbox" name="user_ids[]" value="{{ $user->id }}"
                                            @checked(in_array($user->id, old('user_ids', [])))
                                            class="student-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                        @error('user_ids.' . $loop->index)
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </td>
                                    <td class="px-5 py-4 font-medium text-gray-900">{{ $user->name }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $user->email }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-5 sm:p-6 border-t border-gray-100">
                    {{ $available->links() }}
                </div>

                <div class="p-5 sm:p-6 border-t border-gray-100 flex flex-wrap gap-3">
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                        Daftarkan yang Dipilih
                    </button>
                    <a href="{{ route('lecturer.students.index', $course) }}"
                        class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                        Batal
                    </a>
                </div>
            @endif
        </form>
    </div>
</x-app-layout>
