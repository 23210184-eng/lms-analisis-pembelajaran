@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block min-h-[44px] w-full border-l-4 border-lms-accent bg-lms-accent-soft px-3 py-2 text-start text-base font-semibold text-lms-accent-ink focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2 transition duration-150 ease-in-out'
            : 'block min-h-[44px] w-full border-l-4 border-transparent px-3 py-2 text-start text-base font-medium text-lms-muted hover:border-lms-border hover:bg-lms-bg hover:text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
