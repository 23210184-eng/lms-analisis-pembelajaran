@props(['variant' => null, 'type' => 'info', 'dismissible' => false, 'role' => null])

@php
    $styleKey = $variant ?? $type;

    $styles = [
        'success' => [
            'container' => 'border-lms-border bg-lms-accent-soft text-lms-accent-ink',
            'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'role' => 'status',
        ],
        'error' => [
            'container' => 'border-lms-danger-ink/30 bg-lms-danger-soft text-lms-danger-ink',
            'icon' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'role' => 'alert',
        ],
        'info' => [
            'container' => 'border-lms-border bg-lms-neutral-soft text-lms-text',
            'icon' => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
            'role' => 'status',
        ],
        'warning' => [
            'container' => 'border-lms-warning-bar/30 bg-lms-warning-soft text-lms-warning-ink',
            'icon' => 'M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.34 3.94c.09-.17.27-.28.47-.28h2.38c.2 0 .38.11.47.28l7.06 13.11c.09.17.09.38 0 .55-.09.17-.27.28-.47.28H3.18c-.2 0-.38-.11-.47-.28a.56.56 0 010-.55l7.63-13.11z',
            'role' => 'alert',
        ],
    ][$styleKey] ?? null;

    $styles ??= [
        'container' => 'border-lms-border bg-lms-neutral-soft text-lms-text',
        'icon' => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
        'role' => 'status',
    ];
@endphp

<div
    @if ($dismissible) x-data="{ visible: true }" x-show="visible" @endif
    {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-card border px-4 py-3 text-sm font-medium {$styles['container']}"]) }}
    role="{{ $role ?? $styles['role'] }}"
>
    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $styles['icon'] }}" />
    </svg>

    <div class="min-w-0 flex-1">
        {{ $slot }}
    </div>

    @if ($dismissible)
        <button type="button" @click="visible = false"
            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-control text-current opacity-70 hover:bg-black/5 hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2"
            aria-label="Tutup notifikasi">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    @endif
</div>
