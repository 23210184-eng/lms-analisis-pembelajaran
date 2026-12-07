@php
    $tabs = [
        ['Ringkasan Kelas', 'lecturer.analysis.summary'],
        ['Penguasaan Topik', 'lecturer.analysis.topics'],
        ['Saran untuk Dosen', 'lecturer.analysis.suggestions'],
        ['Keaktifan', 'lecturer.analysis.activity'],
        ['Mahasiswa Berisiko', 'lecturer.analysis.risk'],
        ['Butir Soal', 'lecturer.analysis.items'],
        ['Kelompok Belajar', 'lecturer.analysis.clusters'],
	['Laporan', 'lecturer.reports.show'],
    ];

    $others = auth()->user()->taughtCourses()->where('id', '!=', $course->id)->orderBy('code')->get();
@endphp

<p class="text-sm text-gray-500">
    <a href="{{ route('lecturer.analysis.index') }}" class="hover:underline">Analisis Kelas</a> /
    {{ $course->code }} {{ $course->name }}
    @if ($others->isNotEmpty())
        · ganti kelas:
        @foreach ($others as $other)
            <a href="{{ route(request()->route()->getName(), $other) }}"
                class="text-indigo-600 hover:underline">{{ $other->code }}</a>
            @if (!$loop->last)
                ,
            @endif
        @endforeach
    @endif
</p>

<div class="flex flex-wrap gap-2 border-b">
    @foreach ($tabs as [$label, $routeName])
        <a href="{{ route($routeName, $course) }}"
            class="px-4 py-2 text-sm font-medium -mb-px border-b-2
                {{ request()->routeIs($routeName) ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            {{ $label }}
        </a>
    @endforeach
</div>
