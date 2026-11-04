<x-lecturer-dashboard-layout :nav-course="$course">
    <div class="mx-auto max-w-3xl space-y-6">
        <header>
            <a href="{{ route('courses.show', $course) }}"
                class="text-sm font-semibold text-[#0F6B5E] hover:text-[#0B5D51]">
                &larr; Kembali ke detail mata kuliah
            </a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[#14231F] sm:text-3xl">
                Ubah Mata Kuliah
            </h1>
            <p class="mt-1 text-sm text-[#52625C]">
                Perbarui informasi dasar {{ $course->name }}.
            </p>
        </header>

        <x-card>
            <form method="POST" action="{{ route('courses.update', $course) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-semibold text-[#14231F]">
                        Nama Mata Kuliah
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" required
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
                    <input type="text" id="code" name="code" value="{{ old('code', $course->code) }}" required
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
                        class="mt-2 block w-full rounded-xl border border-[#DDE5E1] bg-white px-3 py-2.5 text-sm text-[#14231F] shadow-sm focus:border-[#0F6B5E] focus:outline-none focus:ring-2 focus:ring-[#0F6B5E]/20">{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <p id="description-error" class="mt-1.5 text-sm text-[#7A1F10]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-[#DDE5E1] pt-5 sm:flex-row sm:justify-end">
                    <x-button variant="secondary" :href="route('courses.show', $course)">
                        Batal
                    </x-button>
                    <x-button type="submit">
                        Simpan Perubahan
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-lecturer-dashboard-layout>
