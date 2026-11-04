<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <header>
            <a href="{{ route('courses.index') }}"
                class="text-sm font-semibold text-[#0F6B5E] hover:text-[#0B5D51]">
                &larr; Kembali ke daftar mata kuliah
            </a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[#14231F] sm:text-3xl">
                Tambah Mata Kuliah
            </h1>
            <p class="mt-1 text-sm text-[#52625C]">
                Isi informasi dasar mata kuliah yang akan Anda ampu.
            </p>
        </header>

        <x-card>
            <form method="POST" action="{{ route('courses.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-[#14231F]">
                        Nama Mata Kuliah
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}"
                        class="mt-2 block min-h-[44px] w-full rounded-xl border border-[#DDE5E1] bg-white px-3 py-2.5 text-sm text-[#14231F] shadow-sm focus:border-[#0F6B5E] focus:outline-none focus:ring-2 focus:ring-[#0F6B5E]/20">
                    @error('name')
                        <p id="name-error" class="mt-1.5 text-sm text-[#7A1F10]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="block text-sm font-semibold text-[#14231F]">
                        Kode Mata Kuliah
                    </label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" required
                        aria-describedby="{{ $errors->has('code') ? 'code-error' : '' }}"
                        class="mt-2 block min-h-[44px] w-full rounded-xl border border-[#DDE5E1] bg-white px-3 py-2.5 text-sm text-[#14231F] shadow-sm focus:border-[#0F6B5E] focus:outline-none focus:ring-2 focus:ring-[#0F6B5E]/20">
                    @error('code')
                        <p id="code-error" class="mt-1.5 text-sm text-[#7A1F10]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-[#14231F]">
                        Deskripsi
                    </label>
                    <textarea id="description" name="description" rows="5"
                        aria-describedby="{{ $errors->has('description') ? 'description-error' : '' }}"
                        class="mt-2 block w-full rounded-xl border border-[#DDE5E1] bg-white px-3 py-2.5 text-sm text-[#14231F] shadow-sm focus:border-[#0F6B5E] focus:outline-none focus:ring-2 focus:ring-[#0F6B5E]/20">{{ old('description') }}</textarea>
                    @error('description')
                        <p id="description-error" class="mt-1.5 text-sm text-[#7A1F10]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-[#DDE5E1] pt-5 sm:flex-row sm:justify-end">
                    <x-button variant="secondary" :href="route('courses.index')">
                        Batal
                    </x-button>
                    <x-button type="submit">
                        Simpan Mata Kuliah
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-lecturer-dashboard-layout>
