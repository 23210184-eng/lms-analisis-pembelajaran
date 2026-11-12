<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <x-page-header
            title="Tambah Kuis"
            subtitle="Mata kuliah: {{ $course->name }} ({{ $course->code }})"
        />

        <x-card class="max-w-[720px]">
            <form method="POST" action="{{ route('courses.quizzes.store', $course) }}" class="space-y-5">
                @csrf

                <div class="space-y-1.5">
                    <label for="title" class="block text-[13px] font-semibold text-lms-text">
                        Judul Kuis
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title') }}"
                        required
                        placeholder="Contoh: Kuis Perulangan PHP"
                        @class([
                            'block h-11 min-h-[44px] w-full rounded-control border bg-lms-surface px-3 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('title'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('title'),
                        ])
                    >

                    <p class="text-[13px] text-lms-muted">
                        Judul akan tampil pada daftar kuis mahasiswa.
                    </p>

                    @error('title')
                        <p id="title-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="description" class="block text-[13px] font-semibold text-lms-text">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        placeholder="Masukkan deskripsi kuis"
                        @class([
                            'block min-h-[110px] w-full rounded-control border bg-lms-surface px-3 py-2.5 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('description'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('description'),
                        ])
                    >{{ old('description') }}</textarea>

                    <p class="text-[13px] text-lms-muted">
                        Opsional. Jelaskan cakupan atau tujuan kuis.
                    </p>

                    @error('description')
                        <p id="description-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <x-button type="submit">Simpan</x-button>
                    <x-button variant="secondary" :href="route('courses.quizzes.index', $course)">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-lecturer-dashboard-layout>
