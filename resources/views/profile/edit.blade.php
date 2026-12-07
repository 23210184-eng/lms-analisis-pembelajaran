<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profil dan Pengaturan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6"></div>

        {{-- Informasi profil --}}
        <div class="p-4 sm:p-8 bg-white shadow-sm rounded-xl">
            <div class="w-full"></div>
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    {{-- Target nilai dan notifikasi --}}
    <div class="p-4 sm:p-8 bg-white shadow-sm rounded-xl">
        <div class="w-full">
            <h3 class="text-lg font-semibold text-gray-800">
                Pengaturan Belajar
            </h3>

            <p class="text-sm text-gray-500 mt-1 mb-6">
                Atur target nilai dan jenis pemberitahuan yang ingin kamu terima.
            </p>

            @if (session('preferences-updated'))
                <div class="mb-4 rounded-lg bg-green-50 text-green-700 p-3 text-sm">
                    {{ session('preferences-updated') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.preferences.update') }}">
                @csrf
                @method('PATCH')

                <div>
                    <label for="target_score" class="block text-sm font-medium text-gray-700">
                        Target nilai
                    </label>

                    <input id="target_score" name="target_score" type="number" min="0" max="100"
                        value="{{ old('target_score', $user->target_score ?? 75) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                    @error('target_score')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-gray-500 mt-1">
                        Masukkan target nilai antara 0 sampai 100.
                    </p>
                </div>

                <div class="mt-6 space-y-4">
                    <label class="flex items-start gap-3">
                        <input type="hidden" name="notify_recommendations" value="0">
                        <input type="checkbox" name="notify_recommendations" value="1" @checked(old('notify_recommendations', $user->notify_recommendations))
                            class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm">

                        <span>
                            <span class="block text-sm font-medium text-gray-800">
                                Notifikasi rekomendasi
                            </span>
                            <span class="block text-xs text-gray-500">
                                Pemberitahuan ketika ada rekomendasi belajar.
                            </span>
                        </span>
                    </label>

                    <label class="flex items-start gap-3">
                        <input type="hidden" name="notify_deadlines" value="0">
                        <input type="checkbox" name="notify_deadlines" value="1" @checked(old('notify_deadlines', $user->notify_deadlines))
                            class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm">

                        <span>
                            <span class="block text-sm font-medium text-gray-800">
                                Notifikasi deadline
                            </span>
                            <span class="block text-xs text-gray-500">
                                Pengingat tugas yang mendekati batas pengumpulan.
                            </span>
                        </span>
                    </label>

                    <label class="flex items-start gap-3">
                        <input type="hidden" name="notify_learning_reminders" value="0">
                        <input type="checkbox" name="notify_learning_reminders" value="1"
                            @checked(old('notify_learning_reminders', $user->notify_learning_reminders)) class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm">

                        <span>
                            <span class="block text-sm font-medium text-gray-800">
                                Pengingat belajar
                            </span>
                            <span class="block text-xs text-gray-500">
                                Pengingat untuk kembali melanjutkan aktivitas belajar.
                            </span>
                        </span>
                    </label>

                    @error('notify_recommendations')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('notify_deadlines')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('notify_learning_reminders')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6">
                    <button type="submit"
                        class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Ubah password --}}
    <div class="p-4 sm:p-8 bg-white shadow-sm rounded-xl">
        <div class="w-full">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    {{-- Hapus akun --}}
    <div class="p-4 sm:p-8 bg-white shadow-sm rounded-xl">
        <div class="w-full">
            @include('profile.partials.delete-user-form')
        </div>
    </div>

    </div>
    </div>
</x-app-layout>
