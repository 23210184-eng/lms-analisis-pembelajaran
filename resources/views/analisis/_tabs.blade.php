@php
    $tabs = [
        ['route' => 'analisis.ringkasan', 'label' => 'Ringkasan Umum'],
        ['route' => 'analisis.topik', 'label' => 'Penguasaan Topik'],
        ['route' => 'analisis.perkembangan-nilai', 'label' => 'Perkembangan Nilai'],
        ['route' => 'analisis.aktivitas', 'label' => 'Pola Aktivitas'],
        ['route' => 'student.quiz-history', 'label' => 'Riwayat Kuis'],
    ];
@endphp

<div class="flex flex-wrap gap-2 border-b border-gray-200">
    @foreach ($tabs as $tab)
        <a href="{{ route($tab['route']) }}"
            class="px-4 py-3 text-sm font-medium -mb-px border-b-2 transition
                {{ request()->routeIs($tab['route'])
                    ? 'border-indigo-600 text-indigo-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            {{ $tab['label'] }}
        </a>
    @endforeach
</div>
