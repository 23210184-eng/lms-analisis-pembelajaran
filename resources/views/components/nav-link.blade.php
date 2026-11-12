@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex min-h-[44px] items-center border-b-2 border-lms-accent px-1 pt-1 text-sm font-semibold leading-5 text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2 transition duration-150 ease-in-out'
            : 'inline-flex min-h-[44px] items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-lms-muted hover:border-lms-border hover:text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
