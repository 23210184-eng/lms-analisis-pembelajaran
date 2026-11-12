@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-control border border-[#B5DDD3] bg-[#DDF1EC] p-3 text-sm font-medium text-lms-accent-ink']) }}>
        {{ $status }}
    </div>
@endif
