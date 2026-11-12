<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LMS Analisis dan Rekomendasi Pembelajaran Mahasiswa') }}</title>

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
                    'url' => route('mahasiswa.dashboard'),
                    'active' => request()->routeIs('mahasiswa.dashboard'),
                    'path' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75',
                ],
                [
                    'label' => 'Mata Kuliah',
                    'url' => route('mahasiswa.courses.index'),
                    'active' => request()->routeIs('mahasiswa.courses.*'),
                    'path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                ],
                [
                    'label' => 'Analisis Belajar',
                    'url' => route('mahasiswa.analysis'),
                    'active' => request()->routeIs('mahasiswa.analysis', 'mahasiswa.progress'),
                    'path' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
                ],
                [
                    'label' => 'Rekomendasi',
                    'url' => route('mahasiswa.analysis').'#rekomendasi',
                    'active' => request()->routeIs('mahasiswa.analysis'),
                    'path' => 'M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18',
                ],
                [
                    'label' => 'Nilai & Capaian',
                    'url' => route('mahasiswa.quizzes.history'),
                    'active' => request()->routeIs('mahasiswa.quizzes.history', 'mahasiswa.quizzes.result'),
                    'path' => 'M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0',
                ],
            ];
        @endphp

        <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen">
            <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false"
                class="fixed inset-0 z-40 bg-lms-text/50 lg:hidden"></div>

            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 flex w-[232px] -translate-x-full flex-col border-r border-lms-border bg-lms-surface transition-transform duration-200 lg:translate-x-0">
                <div class="flex h-16 items-center gap-3 border-b border-lms-border px-5">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="flex min-w-0 items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-control bg-lms-accent text-sm font-extrabold text-white">
                            LMS
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-bold text-lms-text">LMS Mahasiswa</span>
                            <span class="block truncate text-[11px] text-lms-muted">Analisis Pembelajaran</span>
                        </span>
                    </a>

                    <button type="button" @click="sidebarOpen = false"
                        class="ml-auto inline-flex h-11 w-11 items-center justify-center rounded-control text-lms-muted hover:bg-lms-bg lg:hidden"
                        aria-label="Tutup navigasi" :aria-expanded="sidebarOpen.toString()">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi mahasiswa">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['url'] }}" @click="sidebarOpen = false"
                            @class([
                                'flex min-h-[44px] items-center gap-3 rounded-control px-3 py-2.5 text-sm font-semibold transition-colors',
                                'bg-lms-accent-soft text-lms-accent-ink' => $item['active'],
                                'text-lms-muted hover:bg-lms-bg hover:text-lms-text' => ! $item['active'],
                            ])
                            @if ($item['active']) aria-current="page" @endif>
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['path'] }}" />
                            </svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="border-t border-lms-border p-3">
                    <div class="flex items-center gap-3 rounded-control px-3 py-2">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-chip bg-lms-accent-soft text-sm font-bold text-lms-accent-ink">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-lms-text">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-lms-muted">{{ Auth::user()->email }}</p>
                            <span class="mt-0.5 inline-flex w-fit items-center rounded-chip bg-lms-accent-soft px-2 py-0.5 text-[11px] font-semibold text-lms-accent-ink">
                                {{ Auth::user()->roleLabel() }}
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit"
                            class="flex min-h-[44px] w-full items-center gap-3 rounded-control px-3 py-2 text-sm font-medium text-lms-muted hover:bg-lms-bg hover:text-lms-text">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            <div class="lg:pl-[232px]">
                <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-lms-border bg-lms-surface/90 px-4 backdrop-blur sm:px-6 lg:px-8">
                    <button type="button" @click="sidebarOpen = true"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-control text-lms-muted hover:bg-lms-bg lg:hidden"
                        aria-label="Buka navigasi" :aria-expanded="sidebarOpen.toString()">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-lms-text">Dashboard Mahasiswa</p>
                        <p class="truncate text-xs text-lms-muted">LMS Analisis dan Rekomendasi Pembelajaran</p>
                    </div>

                    <p class="ml-auto hidden text-sm text-lms-muted sm:block">
                        {{ now()->locale('id')->translatedFormat('d F Y') }}
                    </p>
                </header>

                <main class="p-4 sm:p-6 lg:p-8">
                    @foreach (['status' => 'success', 'success' => 'success', 'error' => 'error'] as $flashKey => $variant)
                        @if (session($flashKey))
                            <x-alert :variant="$variant" class="mb-6" dismissible>
                                {{ session($flashKey) }}
                            </x-alert>
                        @endif
                    @endforeach

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
