<x-lecturer-dashboard-layout>
    <div class="mx-auto max-w-[1400px] space-y-6">
        <x-page-header
            title="Ubah Materi"
            subtitle="Mata kuliah: {{ $course->name }} ({{ $course->code }})"
        />

        @if ($competencies->isEmpty())
            <x-alert type="warning" role="alert" class="max-w-[720px]">
                Materi memerlukan kompetensi. Buat kompetensi terlebih dahulu sebelum menyimpan perubahan.
                <a href="{{ route('courses.competencies.create', $course) }}" class="font-semibold underline hover:no-underline">
                    Tambah kompetensi
                </a>
            </x-alert>
        @endif

        <x-card class="max-w-[720px]">
            <form method="POST" action="{{ route('courses.materials.update', [$course, $material]) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="space-y-1.5">
                    <label for="competency_id" class="block text-[13px] font-semibold text-lms-text">
                        Kompetensi
                    </label>

                    <select
                        id="competency_id"
                        name="competency_id"
                        @class([
                            'block h-11 min-h-[44px] w-full rounded-control border bg-lms-surface px-3 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('competency_id'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('competency_id'),
                        ])
                    >
                        <option value="">Pilih Kompetensi</option>
                        @foreach ($competencies as $competency)
                            <option value="{{ $competency->id }}" @selected(old('competency_id', $material->competency_id) == $competency->id)>
                                {{ $competency->name }}
                            </option>
                        @endforeach
                    </select>

                    <p class="text-[13px] text-lms-muted">
                        Pilih kompetensi yang paling sesuai dengan isi materi.
                    </p>

                    @error('competency_id')
                        <p id="competency-id-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="title" class="block text-[13px] font-semibold text-lms-text">
                        Judul Materi
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $material->title) }}"
                        required
                        @class([
                            'block h-11 min-h-[44px] w-full rounded-control border bg-lms-surface px-3 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('title'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('title'),
                        ])
                    >

                    <p class="text-[13px] text-lms-muted">
                        Judul akan tampil pada daftar materi mahasiswa.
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
                        id="description"
                        name="description"
                        rows="4"
                        @class([
                            'block min-h-[110px] w-full rounded-control border bg-lms-surface px-3 py-2.5 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('description'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('description'),
                        ])
                    >{{ old('description', $material->description) }}</textarea>

                    <p class="text-[13px] text-lms-muted">
                        Opsional. Ringkas isi materi dalam satu atau dua kalimat.
                    </p>

                    @error('description')
                        <p id="description-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="content" class="block text-[13px] font-semibold text-lms-text">
                        Isi Materi
                    </label>

                    <textarea
                        id="content"
                        name="content"
                        rows="10"
                        @class([
                            'block min-h-[220px] w-full rounded-control border bg-lms-surface px-3 py-2.5 text-sm text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2',
                            'border-[#E4B4AB] focus:border-[#E4B4AB]' => $errors->has('content'),
                            'border-[#CBD6D1] focus:border-lms-accent' => ! $errors->has('content'),
                        ])
                    >{{ old('content', $material->content) }}</textarea>

                    <p class="text-[13px] text-lms-muted">
                        Opsional. Tulis penjelasan materi yang akan dibaca mahasiswa.
                    </p>

                    @error('content')
                        <p id="content-error" class="text-[13px] font-medium text-[#7A1F10]" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <x-button type="submit" :disabled="$competencies->isEmpty()">Simpan</x-button>
                    <x-button variant="secondary" :href="route('courses.materials.index', $course)">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-lecturer-dashboard-layout>
