@props ([
    "align" => "right",
    "width" => "48",
    "contentClasses" => "py-1 bg-white"
])

@php
    $alignmentClasses = match ($align) {
        "left" => "ltr:origin-top-left rtl:origin-top-right start-0",
        "top" => "origin-top",
        default => "ltr:origin-top-right rtl:origin-top-left end-0",
    };

    $width = match ($width) {
        "48" => "w-48",
        default => $width,
    };
@endphp

<div
    x-data="{ open: false }"
    class="relative"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
>
    <div @click="open = !open">{{ $trigger }}</div>

    <div
        x-cloak
        x-show="open"
        x-transition
        class="absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }}"
        style="display: none"
    >
        <div
            class="rounded p-2 space-y-1 border border-border {{ $contentClasses }}"
        >
            {{ $content }}
        </div>
    </div>
</div>
