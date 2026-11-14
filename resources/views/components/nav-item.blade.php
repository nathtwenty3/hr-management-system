@props ([
    "route",
    "icon" => null,
    "label",
    "activeRoute" => null,
])

@php
    $active = request()->routeIs($activeRoute ?? $route);
@endphp

<x-tooltip
    content="{{ $label }}"
    showWhen="!sidebarOpen"
    position="right"
    class="group inline-block w-full"
    ><a
        href="{{ route($route) }}"
        class="flex gap-3 px-3 items-center rounded h-9 text-sm font-medium transition overflow-hidden
                {{ $active
                    ? 'bg-bg-alt text-text-main'
                    : 'hover:bg-bg-alt text-text-muted '
                }}"
    >
        <div class="flex shrink-0 items-center justify-center">
            @if ($icon)
                <x-dynamic-component
                    :component="'lucide-' . $icon"
                    class="h-4 w-4 {{ $active ? 'text-primary' : 'text-text-muted' }}"
                />
            @endif
        </div>
        <span
            x-show="sidebarOpen"
            x-transition.opacity.duration.200
            class="whitespace-nowrap"
            >{{ __($label) }}</span
        >
    </a>
</x-tooltip>



{{-- <div class="group relative inline-block w-full">
    <a
        href="{{ route($route) }}"
        class="flex gap-3 px-3 items-center rounded h-9 text-sm font-medium transition overflow-hidden
                {{ $active
                    ? 'bg-bg-alt text-text-main'
                    : 'hover:bg-bg-alt text-text-muted hover:text-text-main'
                }}"
    >
        <div class="flex shrink-0 items-center justify-center">
            @if ($icon)
                <x-dynamic-component
                    :component="'lucide-' . $icon"
                    class="h-4 w-4 {{ $active ? 'text-text-main' : 'text-text-muted group-hover:text-text-main' }}"
                />
            @endif
        </div>
        <span
            x-show="sidebarOpen"
            x-transition.opacity.duration.200
            class="whitespace-nowrap"
            >{{ __($label) }}</span
        >
    </a>

    <div
        x-cloak
        x-show="!sidebarOpen"
        class="pointer-events-none invisible absolute top-1/2 left-full z-50 ml-3 -translate-y-1/2 rounded bg-black/90 px-2 py-1.5 text-xs font-normal whitespace-nowrap text-white opacity-0 shadow-md transition-all duration-300 group-hover:visible group-hover:opacity-100"
    >
        {{ $label }}
        <div
            class="absolute top-1/2 right-full -translate-y-1/2 border-4 border-transparent border-r-black/90"
        ></div>
    </div>
</div> --}}

{{-- <a
    href="{{ route($route) }}"
    class="flex gap-3 px-3 items-center rounded h-9 text-sm font-medium transition overflow-hidden
        {{ $active
            ? 'bg-bg-alt text-text-main'
            : 'hover:bg-bg-alt text-text-muted hover:text-text-main'
        }}"
>
    <div class="flex shrink-0 items-center justify-center">
        @if ($icon)
            <x-dynamic-component
                :component="'lucide-' . $icon"
                class="h-4 w-4 {{ $active ? 'text-text-main' : 'text-text-muted' }}"
            />
        @endif
    </div>
    <span
        x-show="sidebarOpen"
        x-transition.opacity.duration.200
        class="whitespace-nowrap"
        >{{ $label }}</span
    >
</a> --}}
