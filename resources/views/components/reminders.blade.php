@php
    $reminders = auth()->user()->reminders()->whereNull('read_at')->with('course')->latest()->get();
@endphp

@if ($reminders->isNotEmpty())
    <div class="bg-amber-50 border border-amber-200 rounded-lg p-5 space-y-3">
        <h4 class="font-semibold text-amber-800">Pengingat dari Dosen</h4>

        @foreach ($reminders as $reminder)
            <div class="bg-white rounded-lg p-4 border border-amber-100">
                <p class="text-xs text-gray-400">
                    {{ $reminder->course->name }} · {{ $reminder->created_at->diffForHumans() }}
                </p>
                <p class="text-sm text-gray-700 mt-1 whitespace-pre-line">{{ $reminder->message }}</p>

                <div class="mt-3 flex items-center gap-4">
                    <a href="{{ route('recommendations.index') }}"
                        class="text-xs font-semibold text-indigo-600 hover:underline">
                        Lihat Rekomendasi
                    </a>
                    <form method="POST" action="{{ route('reminders.read', $reminder) }}">
                        @csrf
                        <button class="text-xs text-gray-500 hover:underline">Tandai sudah dibaca</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
