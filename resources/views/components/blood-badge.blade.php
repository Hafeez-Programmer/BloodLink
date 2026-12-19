@props([
    'group' => 'O+',
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'h-7 min-w-[2.25rem] px-2 text-xs',
        'md' => 'h-8 min-w-[2.6rem] px-2.5 text-xs',
        'lg' => 'h-14 min-w-[4.25rem] px-4 text-xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];

    $isNegative = str_ends_with($group, '-');
    $colorClass = $isNegative
        ? 'bg-gradient-to-br from-rose-600 to-brand-700 text-white shadow-xs shadow-brand-600/25'
        : 'bg-brand-50 text-brand-700 ring-1 ring-inset ring-brand-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center justify-center rounded-lg font-extrabold tracking-tight {$sizeClass} {$colorClass}"]) }}>
    {{ $group }}
</span>
