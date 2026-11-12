<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-[44px] items-center justify-center rounded-control border border-transparent bg-lms-accent px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-lms-accent-hover focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60']) }}>
    {{ $slot }}
</button>
