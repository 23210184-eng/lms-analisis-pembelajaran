<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Kelola Pengguna</h2>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @include('admin.partials.messages')

        <div class="bg-white border rounded-xl p-5">
            <h3 class="font-semibold mb-4">Tambah Pengguna</h3>

            <form method="POST" action="{{ route('admin.users.store') }}"
                class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">
                @csrf

                <input name="name" value="{{ old('name') }}" required placeholder="Nama lengkap"
                    class="rounded-lg border-gray-300">
                <input name="email" type="email" value="{{ old('email') }}" required placeholder="Email"
                    class="rounded-lg border-gray-300">
                <input name="password" type="password" required placeholder="Password"
                    class="rounded-lg border-gray-300">
                <input name="password_confirmation" type="password" required placeholder="Ulangi password"
                    class="rounded-lg border-gray-300">
                <div class="flex gap-2">
                    <select name="role" required class="rounded-lg border-gray-300 flex-1">
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="dosen">Dosen</option>
                        <option value="admin">Admin</option>
                    </select>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">Tambah</button>
                </div>
            </form>
        </div>

        <form method="GET" class="flex flex-wrap gap-2">
            <input name="search" value="{{ request('search') }}" placeholder="Cari nama atau email"
                class="rounded-lg border-gray-300">
            <select name="role" class="rounded-lg border-gray-300">
                <option value="">Semua peran</option>
                @foreach (['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'admin' => 'Admin'] as $key => $label)
                    <option value="{{ $key }}" @selected(request('role') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="px-4 py-2 bg-gray-800 text-white rounded-lg">Cari</button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border rounded-lg">Reset</a>
        </form>

        <div class="bg-white border rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left px-4 py-3">Pengguna</th>
                            <th class="text-left px-4 py-3">Email</th>
                            <th class="text-left px-4 py-3">Peran dan Pembaruan</th>
                            <th class="text-left px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-4 font-medium">{{ $user->name }}</td>
                                <td class="px-4 py-4">{{ $user->email }}</td>
                                <td class="px-4 py-4">
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}"
                                        class="flex flex-wrap gap-2 items-center">
                                        @csrf
                                        @method('PUT')
                                        <input name="name" value="{{ $user->name }}" required
                                            class="rounded border-gray-300 text-sm w-36">
                                        <input name="email" type="email" value="{{ $user->email }}" required
                                            class="rounded border-gray-300 text-sm w-48">
                                        <select name="role" class="rounded border-gray-300 text-sm">
                                            @foreach (['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'admin' => 'Admin'] as $key => $label)
                                                <option value="{{ $key }}" @selected($user->role === $key)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input name="password" type="password" placeholder="Password baru (opsional)"
                                            class="rounded border-gray-300 text-sm w-44">
                                        <input name="password_confirmation" type="password"
                                            placeholder="Ulangi password" class="rounded border-gray-300 text-sm w-40">
                                        <button class="px-3 py-2 bg-blue-600 text-white rounded">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-4">
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-2 bg-red-600 text-white rounded">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    Pengguna tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
