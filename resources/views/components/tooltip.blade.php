@props ([
    "content" => null,
    "position" => "top",
    "showWhen" => "true",
])

@php
    $positionClasses =
        [
            "top" => "bottom-full left-1/2 -translate-x-1/2 mb-2",
            "bottom" => "top-full left-1/2 -translate-x-1/2 mt-2",
            "left" => "right-full top-1/2 -translate-y-1/2 mr-2",
            "right" => "left-full top-1/2 -translate-y-1/2 ml-2",
        ][$position] ?? "bottom-full left-1/2 -translate-x-1/2 mb-2";

    $arrowClasses =
        [
            "top" => "top-full left-1/2 -translate-x-1/2 border-t-gray-900",
            "bottom" => "bottom-full left-1/2 -translate-x-1/2 border-b-gray-900",
            "left" => "left-full top-1/2 -translate-y-1/2 border-l-gray-900",
            "right" => "right-full top-1/2 -translate-y-1/2 border-r-gray-900",
        ][$position] ?? "top-full left-1/2 -translate-x-1/2 border-t-gray-900";
@endphp

<div
    x-data="{ show: false }"
    @@mouseenter="show = true"
    @@mouseleave="show = false"
    @@focusin="show = true"
    @@focusout="show = false"
    {{
        $attributes->merge([
            "class" => "relative inline-block",
        ])
    }}
>
    {{ $slot }}

    <div
        x-show="{{ $showWhen }} && show"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translateY(-10px)"
        x-transition:enter-end="opacity-100 translateY(0)"
        role="tooltip"
        class="pointer-events-none absolute z-50 whitespace-nowrap ml-3 rounded bg-black/90 px-2 py-1.5 text-xs font-medium text-white shadow-md {{ $positionClasses }}"
    >
        {{ $content }}

        <div
            class="absolute border-4 border-transparent {{ $arrowClasses }}"
        ></div>
    </div>
</div>