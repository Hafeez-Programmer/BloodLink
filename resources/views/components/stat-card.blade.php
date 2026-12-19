@props([
    'label',
    'value',
    'subtext' => null,
    'accent' => 'brand', // brand, emerald, amber, sky, slate
])

@php
    $iconBg = match ($accent) {
        'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
        'sky' => 'bg-sky-50 text-sky-600 ring-sky-100',
        'slate' => 'bg-slate-100 text-slate-700 ring-slate-200',
        default => 'bg-brand-50 text-brand-600 ring-brand-100',
    };
    $valueColor = match ($accent) {
        'emerald' => 'text-emerald-700',
        'amber' => 'text-amber-700',
        'sky' => 'text-sky-700',
        'brand' => 'text-brand-700',
        default => 'text-slate-900',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:shadow-sm']) }}>
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight {{ $valueColor }}">{{ $value }}</p>
            @if ($subtext)
                <p class="mt-1 text-xs text-slate-500">{{ $subtext }}</p>
            @endif
        </div>
        @if (isset($icon))
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ring-1 {{ $iconBg }}">
                {{ $icon }}
            </div>
        @endif
    </div>
</div>
