@props (["icon", "label", "activeRoute" => null,])

@php
    $isActive = $activeRoute ? request()->routeIs($activeRoute) : false;
@endphp
<x-tooltip
    content="{{ $label }}"
    showWhen="!sidebarOpen"
    position="right"
    class="w-full"
    ><div
        x-data="{ dropdownOpen: {{ $isActive ? 'true' : 'false' }} }"
        class="w-full transition-all duration-150"
    >
        <!-- Dropdown Trigger Button -->
        <button
            type="button"
            @click="dropdownOpen = !dropdownOpen"
            class="flex w-full gap-3 px-3 items-center rounded h-9 justify-between text-sm transition group
            {{ $isActive 
                ? 'bg-bg-alt text-primary' 
                : 'text-gray-500 hover:bg-bg-alt hover:text-text-main' 
            }}"
        >
            <div class="flex items-center gap-3">
                <!-- Icon -->
                <div class="flex shrink-0 items-center justify-center">
                    <x-dynamic-component
                        :component="'lucide-' . $icon"
                        class="h-4 w-4 {{ $isActive ? 'text-primary' : 'text-text-muted group-hover:text-text-main' }}"
                    />
                </div>
                <!-- Label -->
                <span
                    x-show="sidebarOpen"
                    x-transition.opacity.duration.200
                    class="whitespace-nowrap"
                >
                    {{ $label }}
                </span>
            </div>

            <div
                x-show="sidebarOpen"
                x-transition.opacity.duration.150
                class="shrink-0 transition-transform duration-150 ease-in-out"
                :class="dropdownOpen ? 'rotate-90' : 'rotate-0'"
            >
                <x-lucide-chevron-right class="text-text-muted h-4 w-4" />
            </div>
        </button>

        <div
            class="grid transition-all duration-200 ease-in-out"
            :class="{
                'grid-rows-[1fr] opacity-100': sidebarOpen && dropdownOpen,
                'grid-rows-[0fr] opacity-100': !sidebarOpen || !dropdownOpen,
            }"
        >
            <div class="overflow-hidden">
                <div
                    class="before:bg-border relative mt-1 space-y-1 px-0.5 py-1 pl-9 before:absolute before:top-0 before:bottom-1 before:left-5 before:w-px"
                >
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</x-tooltip>
