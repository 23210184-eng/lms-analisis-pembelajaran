<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Pengaturan Sistem</h2>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @include('admin.partials.messages')

        <div class="bg-white border rounded-xl p-6 max-w-3xl">
            <h3 class="text-lg font-semibold text-gray-900">Ambang Batas Rekomendasi</h3>
            <p class="text-sm text-gray-500 mt-1">
                Atur batas nilai yang digunakan untuk membedakan penguasaan materi mahasiswa.
            </p>

            <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="weak_threshold" class="block text-sm font-medium text-gray-700">
                        Ambang batas materi lemah
                    </label>
                    <div class="mt-1 flex items-center gap-3">
                        <input id="weak_threshold" name="weak_threshold" type="number" min="0" max="100"
                            required value="{{ old('weak_threshold', $settings['weak_threshold']) }}"
                            class="rounded-lg border-gray-300 w-32">
                        <span class="text-sm text-gray-500">Nilai di bawah angka ini dianggap lemah.</span>
                    </div>
                </div>

                <div>
                    <label for="mastered_threshold" class="block text-sm font-medium text-gray-700">
                        Ambang batas materi dikuasai
                    </label>
                    <div class="mt-1 flex items-center gap-3">
                        <input id="mastered_threshold" name="mastered_threshold" type="number" min="1"
                            max="100" required
                            value="{{ old('mastered_threshold', $settings['mastered_threshold']) }}"
                            class="rounded-lg border-gray-300 w-32">
                        <span class="text-sm text-gray-500">Nilai mulai angka ini dianggap dikuasai.</span>
                    </div>
                </div>

                <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-600">
                    Contoh pengaturan saat ini:
                    <ul class="list-disc pl-5 mt-2 space-y-1">
                        <li>Di bawah {{ $settings['weak_threshold'] }}: Lemah</li>
                        <li>{{ $settings['weak_threshold'] }} sampai
                            {{ $settings['mastered_threshold'] - 1 }}: Cukup</li>
                        <li>{{ $settings['mastered_threshold'] }} ke atas: Kuat</li>
                    </ul>
                </div>

                <button class="px-5 py-2.5 bg-blue-600 text-white rounded-lg">
                    Simpan Pengaturan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
