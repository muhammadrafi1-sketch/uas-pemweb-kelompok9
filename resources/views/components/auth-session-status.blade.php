@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-md border border-accent/20 bg-accent-soft px-3.5 py-2.5 text-[13px] font-medium text-accent']) }}>
        {{ $status }}
    </div>
@endif
