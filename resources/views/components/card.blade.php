@props(['padding' => 'p-5'])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#DDE5E1] bg-white shadow-sm']) }}>
    <div class="{{ $padding }}">
        {{ $slot }}
    </div>
</div>
