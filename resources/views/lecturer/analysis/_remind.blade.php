@if (in_array($studentId, $pending))
    <span class="px-2 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
        Pengingat terkirim · belum dibaca
    </span>
@else
    <form method="POST" action="{{ route('lecturer.analysis.remind', [$course, $studentId]) }}" x-data="{ note: false }"
        class="space-y-2">
        @csrf
        <input x-show="note" style="display: none;" type="text" name="note" maxlength="300"
            placeholder="Catatan untuk mahasiswa (opsional)" class="w-full rounded-lg border-gray-300 text-xs">
        <div class="flex items-center gap-2">
            <button class="px-3 py-1 rounded bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">
                Kirim Pengingat
            </button>
            <button type="button" @click="note = !note" class="text-xs text-gray-500 hover:underline">
                + catatan
            </button>
        </div>
    </form>
@endif
