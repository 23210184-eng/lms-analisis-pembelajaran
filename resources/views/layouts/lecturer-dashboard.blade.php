<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LMS Analisis dan Rekomendasi Pembelajaran') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; background-color: #F4F6F5; color: #14231F;">
        @php
            $navItems = [
                [
                    'label' => 'Beranda',
                    'url' => route('dosen.dashboard'),
                    'active' => request()->routeIs('dosen.dashboard'),
                    'path' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75',
                ],
                [
                    'label' => 'Mata Kuliah',
                    'url' => route('courses.index'),
                    'active' => request()->routeIs('courses.index') || request()->routeIs('courses.show'),
                    'path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                ],
                [
                    'label' => 'Analisis Kelas',
                    'url' => route('dosen.analysis.index'),
                    'active' => request()->routeIs('dosen.analysis.*'),
                    'path' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
                ],
                [
                    'label' => 'Mahasiswa',
                    'url' => route('dosen.students.index'),
                    'active' => request()->routeIs('dosen.students.*') || request()->routeIs('courses.students.*'),
                    'path' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
                ],
                [
                    'label' => 'Materi & Kuis',
                    'url' => route('dosen.content.index'),
                    'active' => request()->routeIs('dosen.content.*') || request()->routeIs('courses.materials.*') || request()->routeIs('courses.quizzes.*') || request()->routeIs('courses.competencies.*'),
                    'path' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
                ],
                [
                    'label' => 'Nilai',
                    'url' => route('dosen.grades.index'),
                    'active' => request()->routeIs('dosen.grades.*'),
                    'path' => 'M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172',
                ],
            ];
        @endphp

        <div x-data="{ sidebarOpen: false }" class="min-h-screen">
            <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false"
                class="fixed inset-0 z-40 bg-[#14231F]/50 lg:hidden"></div>

            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 flex w-[232px] -translate-x-full flex-col border-r border-[#DDE5E1] bg-white transition-transform duration-200 lg:translate-x-0">
                <div class="flex h-16 items-center gap-3 border-b border-[#DDE5E1] px-5">
                    <a href="{{ route('dosen.dashboard') }}" class="flex min-w-0 items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#0F6B5E] text-sm font-extrabold text-white">
                            LMS
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-bold text-[#14231F]">LMS Dosen</span>
                            <span class="block truncate text-[11px] text-[#52625C]">Analisis Pembelajaran</span>
                        </span>
                    </a>

                    <button type="button" @click="sidebarOpen = false"
                        class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-lg text-[#52625C] hover:bg-[#F4F6F5] lg:hidden"
                        aria-label="Tutup navigasi">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi dosen">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['url'] }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors',
                                'bg-[#DDF1EC] text-[#0B5D51]' => $item['active'],
                                'text-[#52625C] hover:bg-[#F4F6F5] hover:text-[#14231F]' => ! $item['active'],
                            ])
                            @if ($item['active']) aria-current="page" @endif>
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['path'] }}" />
                            </svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="border-t border-[#DDE5E1] p-3">
                    <div class="flex items-center gap-3 rounded-xl px-3 py-2">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#DDF1EC] text-sm font-bold text-[#0B5D51]">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-[#14231F]">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-[#52625C]">{{ Auth::user()->email }}</p>
                            <span class="mt-0.5 inline-flex w-fit items-center rounded-full bg-[#DDF1EC] px-2 py-0.5 text-[11px] font-semibold text-[#0B5D51]">
                                {{ Auth::user()->roleLabel() }}
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit"
                            class="flex min-h-[44px] w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-[#52625C] hover:bg-[#F4F6F5] hover:text-[#14231F]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            <div class="lg:pl-[232px]">
                <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-[#DDE5E1] bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
                    <button type="button" @click="sidebarOpen = true"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-[#52625C] hover:bg-[#F4F6F5] lg:hidden"
                        aria-label="Buka navigasi">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-[#14231F]">Beranda Dosen</p>
                        <p class="truncate text-xs text-[#52625C]">LMS Analisis dan Rekomendasi Pembelajaran</p>
                    </div>

                    <p class="ml-auto hidden text-sm text-[#52625C] sm:block">
                        {{ now()->locale('id')->translatedFormat('d F Y') }}
                    </p>
                </header>

                <main class="p-4 sm:p-6 lg:p-8">
                    @if (session('status'))
                        <div class="mb-6 rounded-xl border border-[#DDE5E1] bg-[#DDF1EC] px-4 py-3 text-sm font-medium text-[#0B5D51]" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
