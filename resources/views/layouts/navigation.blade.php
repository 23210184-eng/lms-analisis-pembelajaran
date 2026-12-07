@php
    $role = Auth::user()->role;
    $isAdmin = $role === 'admin';
    $isLecturer = $role === 'dosen';

    $homeRoute = $isAdmin ? 'admin.dashboard' : ($isLecturer ? 'lecturer.dashboard' : 'dashboard');

    $portalName = $isAdmin ? 'Panel Admin' : ($isLecturer ? 'LMS' : 'LMS ');
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between min-h-16 gap-3">
            <div class="flex items-center shrink-0">
                <a href="{{ route($homeRoute) }}" class="flex items-center gap-2">
                    <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    <span class="hidden lg:block font-bold text-gray-800">
                        {{ $portalName }}
                    </span>
                </a>
            </div>

            <div class="hidden lg:flex flex-1 items-center justify-center gap-3">
                @if ($isAdmin)
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        Beranda Admin
                    </x-nav-link>
                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                        Kelola Pengguna
                    </x-nav-link>
                    <x-nav-link :href="route('admin.courses.index')" :active="request()->routeIs('admin.courses.*')">
                        Kelola Mata Kuliah
                    </x-nav-link>
                    <x-nav-link :href="route('admin.settings')" :active="request()->routeIs('admin.settings*')">
                        Pengaturan Sistem
                    </x-nav-link>
                    <x-nav-link :href="route('admin.logs.index')" :active="request()->routeIs('admin.logs.*')">
                        Log Sistem
                    </x-nav-link>
                @elseif ($isLecturer)
                    <x-nav-link :href="route('lecturer.dashboard')" :active="request()->routeIs('lecturer.dashboard')">
                        Beranda Dosen
                    </x-nav-link>
                    <x-nav-link :href="route('lecturer.courses.index')" :active="request()->routeIs(
                        'lecturer.courses.*',
                        'lecturer.topics.*',
                        'lecturer.materials.*',
                        'lecturer.assignments.*',
                        'lecturer.questions.*',
                        'lecturer.students.*',
                    )">
                        Kelola Mata Kuliah
                    </x-nav-link>
                    <x-nav-link :href="route('lecturer.analysis.index')" :active="request()->routeIs('lecturer.analysis.*')">
                        Analisis Kelas
                    </x-nav-link>
                @else
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Beranda
                    </x-nav-link>

                    <x-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.*', 'materials.*', 'quiz.*')">
                        Mata Kuliah Saya
                    </x-nav-link>

                    <x-nav-link :href="route('analisis.ringkasan')" :active="request()->routeIs('analisis.*', 'student.quiz-history', 'student.activity')">
                        Analisis Belajar Saya
                    </x-nav-link>

                    <x-nav-link :href="route('recommendations.index')" :active="request()->routeIs('recommendations.*')">
                        Rekomendasi
                    </x-nav-link>
                @endif
            </div>

            <div class="hidden lg:flex items-center shrink-0">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center lg:hidden">
                <button @click="open = !open" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak class="lg:hidden border-t border-gray-200 bg-white">
        <div class="px-4 py-4 space-y-2">
            @if ($isAdmin)
                <x-responsive-nav-link :href="route('admin.dashboard')">Beranda Admin</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.users.index')">Kelola Pengguna</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.courses.index')">Kelola Mata Kuliah</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.settings')">Pengaturan Sistem</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.logs.index')">Log Sistem</x-responsive-nav-link>
            @elseif ($isLecturer)
                <x-responsive-nav-link :href="route('lecturer.dashboard')">Beranda Dosen</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('lecturer.courses.index')">Kelola Mata Kuliah</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('lecturer.analysis.index')">Analisis Kelas</x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('dashboard')">Beranda</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('courses.index')">Mata Kuliah Saya</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('analisis.ringkasan')">Analisis Belajar Saya</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('recommendations.index')">Rekomendasi</x-responsive-nav-link>
            @endif
        </div>

        <div class="border-t border-gray-200 px-4 py-4">
            <div class="font-medium text-gray-800">{{ Auth::user()->name }}</div>
            <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>

            <div class="mt-4 space-y-2">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profil & Pengaturan
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
