@php
    $tabs = [
        [
            'label' => 'Topik & Materi',
            'url' => route('lecturer.topics.index', $course),
            'active' => request()->routeIs('lecturer.topics.*', 'lecturer.materials.*'),
        ],
        [
            'label' => 'Tugas',
            'url' => route('lecturer.assignments.index', $course),
            'active' => request()->routeIs('lecturer.assignments.*'),
        ],
        [
            'label' => 'Bank Soal & Kuis',
            'url' => route('lecturer.questions.index', $course),
            'active' => request()->routeIs('lecturer.questions.*'),
        ],
        [
            'label' => 'Mahasiswa',
            'url' => route('lecturer.students.index', $course),
            'active' => request()->routeIs('lecturer.students.*'),
        ],
    ];
@endphp

<div class="flex flex-wrap gap-2 border-b">
    @foreach ($tabs as $tab)
        <a href="{{ $tab['url'] }}"
            class="px-4 py-2 text-sm font-medium -mb-px border-b-2
                {{ $tab['active'] ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            {{ $tab['label'] }}
        </a>
    @endforeach
</div>
