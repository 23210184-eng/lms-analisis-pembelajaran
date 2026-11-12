@props(['quiz', 'totalQuestions', 'initialAnsweredCount'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $quiz->title }} · {{ config('app.name', 'LMS') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak] { display: none !important; }</style>
    </head>
    <body class="min-h-screen bg-lms-bg font-sans antialiased text-lms-text" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">
        <div
            x-data="{ answeredCount: {{ $initialAnsweredCount }}, totalQuestions: {{ $totalQuestions }} }"
            x-on:change="answeredCount = $el.querySelectorAll('input[type=radio]:checked').length"
            x-init="answeredCount = $el.querySelectorAll('input[type=radio]:checked').length"
            class="min-h-screen"
        >
            <header class="border-b border-lms-border bg-white">
                <div class="mx-auto flex min-h-[76px] max-w-[1100px] flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
                    <div class="min-w-0">
                        <h1 class="truncate text-[18px] font-extrabold text-lms-text">{{ $quiz->title }}</h1>
                        <p class="mt-0.5 text-[13px] text-lms-muted">Mata kuliah</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex min-h-[36px] items-center rounded-chip bg-lms-accent-soft px-3 text-[13px] font-semibold text-lms-accent-ink" aria-live="polite" x-text="'Terjawab ' + answeredCount + ' dari ' + totalQuestions">
                            Terjawab {{ $initialAnsweredCount }} dari {{ $totalQuestions }}
                        </span>
                        <x-confirm-dialog
                            :href="route('mahasiswa.courses.show', $quiz->course_id)"
                            title="Keluar dari kuis?"
                            description="Jawaban yang belum dikumpulkan tidak akan tersimpan."
                            confirm-label="Keluar"
                        >Keluar</x-confirm-dialog>
                    </div>
                </div>
            </header>
            <main class="mx-auto w-full max-w-[760px] px-4 py-6 sm:px-6 sm:py-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
