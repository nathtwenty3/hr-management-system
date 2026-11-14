@props ([
    'size' => 'md',
    'color' => 'text-white',
])

@php
    $sizeMap = [
        'sm' => 'h-4 w-4',
        'md' => 'h-6 w-6',
        'lg' => 'h-8 w-8',
    ];

    $classes = ($sizeMap[$size] ?? 'h-6 w-6') . ' animate-spin ' . $color;
@endphp

<x-lucide-loader-circle {{ $attributes->merge(['class' => $classes]) }} />
