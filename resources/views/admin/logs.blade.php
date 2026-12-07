<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Log Sistem</h2>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-5">
        @include('admin.partials.messages')

        <div>
            <h1 class="text-2xl font-bold text-gray-900">Riwayat Aktivitas Admin</h1>
            <p class="text-sm text-gray-500 mt-1">
                Catatan perubahan pengguna, mata kuliah, dan pengaturan sistem.
            </p>
        </div>

        <form method="GET" class="flex gap-2">
            <input name="search" value="{{ request('search') }}" placeholder="Cari aktivitas atau keterangan"
                class="rounded-lg border-gray-300 w-full max-w-md">
            <button class="px-4 py-2 bg-gray-800 text-white rounded-lg">Cari</button>
            <a href="{{ route('admin.logs.index') }}" class="px-4 py-2 border rounded-lg">Reset</a>
        </form>

        <div class="bg-white border rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left px-4 py-3">Waktu</th>
                            <th class="text-left px-4 py-3">Admin</th>
                            <th class="text-left px-4 py-3">Aktivitas</th>
                            <th class="text-left px-4 py-3">Alamat IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($logs as $log)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    {{ $log->created_at?->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-4 py-4">
                                    {{ $log->user?->name ?? 'Pengguna tidak tersedia' }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-medium">{{ $log->action }}</div>
                                    <div class="text-gray-500 mt-1">
                                        {{ $log->description ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-4 py-4">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada log administrasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">{{ $logs->links() }}</div>
        </div>
    </div>
</x-app-layout>
