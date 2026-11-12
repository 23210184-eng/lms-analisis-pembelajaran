<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-lms-surface px-4 py-2.5 text-sm font-semibold text-lms-text shadow-sm transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60']) }}>
    {{ $slot }}
</button>
