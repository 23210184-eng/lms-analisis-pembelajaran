<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LMS Analisis dan Rekomendasi Pembelajaran Mahasiswa') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-lms-bg font-sans text-lms-text antialiased" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">
        <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
            <a href="/" class="mb-6 inline-flex min-h-[44px] items-center text-center text-[22px] font-extrabold text-lms-accent-ink focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2">
                {{ config('app.name', 'LMS Analisis dan Rekomendasi Pembelajaran Mahasiswa') }}
            </a>
            <div class="w-full max-w-[420px] rounded-card border border-lms-border bg-white p-[22px] shadow-sm">
                {{ $slot }}
            </div>
        </main>
    </body>
</html>
