<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <x-page-header
            title="Ubah Kompetensi"
            subtitle="Mata kuliah: {{ $course->name }} ({{ $course->code }})"
        />

        <x-card class="max-w-[720px]">
            <form method="POST" action="{{ route('courses.competencies.update', [$course, $competency]) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="space-y-1.5">
                    <label for="name" class="block text-[13px] font-semibold text-lms-text">
                        Nama Kompetensi
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $competency->name) }}"
                        required
                        @class([
                            'block h-11 min-h-[44px] w-full rounded-control border bg-lms-surface px-3 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('name'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('name'),
                        ])
                    >

                    <p class="text-[13px] text-lms-muted">
                        Gunakan nama capaian pembelajaran yang singkat dan jelas.
                    </p>

                    @error('name')
                        <p id="name-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="description" class="block text-[13px] font-semibold text-lms-text">
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        @class([
                            'block min-h-[120px] w-full rounded-control border bg-lms-surface px-3 py-2.5 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('description'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('description'),
                        ])
                    >{{ old('description', $competency->description) }}</textarea>

                    <p class="text-[13px] text-lms-muted">
                        Opsional. Jelaskan perilaku atau pengetahuan yang diukur.
                    </p>

                    @error('description')
                        <p id="description-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <x-button type="submit">Simpan</x-button>
                    <x-button variant="secondary" :href="route('courses.competencies.index', $course)">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-lecturer-dashboard-layout>
