<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $material->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <p class="text-sm text-gray-500">
                <a href="{{ route('courses.index') }}" class="hover:underline">Mata Kuliah</a> /
                <a href="{{ route('courses.show', $course) }}" class="hover:underline">{{ $course->name }}</a> /
                {{ $material->topic->title }}
            </p>

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Isi materi --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <span
                    class="inline-block px-2 py-1 rounded bg-indigo-50 text-indigo-600 text-xs font-semibold uppercase">
                    {{ $material->type }}
                </span>
                <h3 class="text-2xl font-bold text-gray-800 mt-2">{{ $material->title }}</h3>
                <div class="mt-4 text-gray-700 whitespace-pre-line leading-relaxed">
                    {{ $material->content ?? 'Isi materi belum tersedia.' }}</div>
            </div>

            {{-- Aksi --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="w-40">
                    @if ($prev)
                        <a href="{{ route('materials.show', $prev) }}" class="text-sm text-gray-600 hover:underline">
                            ← Sebelumnya
                        </a>
                    @endif
                </div>

                <form method="POST" action="{{ route('materials.toggle', $material) }}">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2 rounded-lg font-semibold text-sm
                                {{ $isDone ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                        {{ $isDone ? '✓ Sudah selesai (klik untuk batalkan)' : 'Tandai selesai' }}
                    </button>
                </form>

                <div class="w-40 text-right">
                    @if ($next)
                        <a href="{{ route('materials.show', $next) }}" class="text-sm text-gray-600 hover:underline">
                            Berikutnya →
                        </a>
                    @endif
                </div>
            </div>
            <script>
                (function() {
                    const logId = {{ $logId }};
                    const url = "{{ route('activity.heartbeat') }}";
                    const token = document.querySelector('meta[name="csrf-token"]').content;

                    // Setiap 30 detik, selama tab terlihat, kirim sinyal "masih belajar"
                    setInterval(function() {
                        if (document.visibilityState !== 'visible') return;

                        fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token,
                            },
                            body: JSON.stringify({
                                log_id: logId
                            }),
                        }).catch(function() {});
                    }, 30000);
                })();
            </script>

        </div>
    </div>
</x-app-layout>
