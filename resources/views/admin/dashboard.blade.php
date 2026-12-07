<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Panel Admin</h2>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Administrasi Sistem LMS</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola pengguna, mata kuliah, pengaturan, dan aktivitas administrasi.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
            @foreach ([['Total Pengguna', $userCount], ['Mahasiswa', $studentCount], ['Dosen', $lecturerCount], ['Admin', $adminCount], ['Mata Kuliah', $courseCount]] as [$label, $value])
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            <a href="{{ route('admin.users.index') }}" class="bg-white border rounded-xl p-5 hover:border-blue-400">
                <h3 class="font-semibold text-gray-900">Kelola Pengguna</h3>
                <p class="text-sm text-gray-500 mt-2">Tambah pengguna, ubah peran, dan hapus akun.</p>
            </a>

            <a href="{{ route('admin.courses.index') }}" class="bg-white border rounded-xl p-5 hover:border-blue-400">
                <h3 class="font-semibold text-gray-900">Kelola Mata Kuliah</h3>
                <p class="text-sm text-gray-500 mt-2">Atur kode, nama, dan dosen pengampu.</p>
            </a>

            <a href="{{ route('admin.settings') }}" class="bg-white border rounded-xl p-5 hover:border-blue-400">
                <h3 class="font-semibold text-gray-900">Pengaturan Sistem</h3>
                <p class="text-sm text-gray-500 mt-2">Atur ambang batas rekomendasi pembelajaran.</p>
            </a>

            <a href="{{ route('admin.logs.index') }}" class="bg-white border rounded-xl p-5 hover:border-blue-400">
                <h3 class="font-semibold text-gray-900">Log Sistem</h3>
                <p class="text-sm text-gray-500 mt-2">Lihat riwayat aktivitas administrasi.</p>
            </a>
        </div>

        <div class="bg-white border rounded-xl overflow-hidden">
            <div class="p-5 border-b">
                <h3 class="font-semibold text-gray-900">Aktivitas Administrasi Terbaru</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left px-5 py-3">Waktu</th>
                            <th class="text-left px-5 py-3">Admin</th>
                            <th class="text-left px-5 py-3">Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($recentLogs as $log)
                            <tr>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    {{ $log->created_at?->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-3">{{ $log->user?->name ?? 'Pengguna tidak tersedia' }}</td>
                                <td class="px-5 py-3">{{ $log->description ?? $log->action }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-6 text-center text-gray-500">
                                    Belum ada aktivitas administrasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
