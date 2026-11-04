<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'LMS Analisis dan Rekomendasi Pembelajaran Mahasiswa') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-gray-900 antialiased dark:bg-gray-900 dark:text-gray-100">
        <header class="border-b border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="h-10 w-10 text-indigo-600 dark:text-indigo-400" />
                    <span class="text-lg font-bold">LMS Analisis</span>
                </a>

                <nav class="flex items-center gap-3 text-sm">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-500">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center rounded-lg px-4 py-2 font-semibold text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">
                            Masuk
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-500">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-2">
                <section>
                    <span class="inline-flex rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">
                        Pembelajaran Adaptif
                    </span>

                    <h1 class="mt-5 text-4xl font-bold tracking-tight sm:text-5xl">
                        LMS Analisis dan Rekomendasi Pembelajaran Mahasiswa
                    </h1>

                    <p class="mt-5 max-w-xl text-base leading-7 text-gray-600 dark:text-gray-300">
                        Pantau penguasaan kompetensi, kerjakan kuis, dan dapatkan rekomendasi materi belajar yang sesuai dengan hasil belajarmu.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="inline-flex items-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500">
                                Mulai Belajar
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                                    Buat Akun
                                </a>
                            @endif
                        @endauth
                    </div>
                </section>

                <section class="rounded-3xl bg-gradient-to-br from-indigo-600 to-blue-500 p-8 text-white shadow-xl">
                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-white/15">
                        <x-application-logo class="h-12 w-12 text-white" />
                    </div>

                    <h2 class="mt-8 text-2xl font-bold">
                        Belajar lebih terarah
                    </h2>

                    <ul class="mt-6 space-y-4 text-sm text-indigo-50">
                        <li class="flex items-start gap-3">
                            <span class="mt-1 text-lg font-bold">&#10003;</span>
                            <span>Lihat penguasaan kompetensi dari setiap kuis yang dikerjakan.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 text-lg font-bold">&#10003;</span>
                            <span>Dapatkan rekomendasi materi untuk kompetensi yang perlu ditingkatkan.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 text-lg font-bold">&#10003;</span>
                            <span>Pantau perkembangan belajar dalam satu dashboard yang ringkas.</span>
                        </li>
                    </ul>
                </section>
            </div>
        </main>

        <footer class="border-t border-gray-200 py-6 text-center text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name', 'LMS Analisis dan Rekomendasi Pembelajaran Mahasiswa') }}
        </footer>
    </body>
</html>
