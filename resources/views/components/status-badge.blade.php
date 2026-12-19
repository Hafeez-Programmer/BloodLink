@props([
    'status' => 'open',
    'label' => null,
])

@php
    $key = strtolower((string) $status);
    $styles = match ($key) {
        'eligible', 'available', 'verified', 'good', 'accepted', 'fulfilled', 'sent' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'open', 'normal', 'active' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'urgent', 'low', 'pending', 'cooldown' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'critical', 'flagged', 'declined', 'failed', 'suspended' => 'bg-rose-50 text-rose-700 ring-rose-200',
        default => 'bg-slate-100 text-slate-600 ring-slate-200',
    };

    $dot = match ($key) {
        'eligible', 'available', 'verified', 'good', 'accepted', 'fulfilled', 'sent' => 'bg-emerald-500',
        'open', 'normal', 'active' => 'bg-sky-500',
        'urgent', 'low', 'pending', 'cooldown' => 'bg-amber-500',
        'critical', 'flagged', 'declined', 'failed', 'suspended' => 'bg-rose-500',
        default => 'bg-slate-400',
    };

    $display = $label ?? ucfirst(str_replace('_', ' ', $key));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {$styles}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $display }}
</span>
