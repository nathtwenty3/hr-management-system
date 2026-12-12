{{-- @props ([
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
</div> --}}

@props ([
    "align" => "right",
    "width" => "48",
    "contentClasses" => "py-1 bg-white",
    "teleport" => false,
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
    x-data="{
        open: false,
        menuStyle: '',

        toggle(trigger) {
            this.open = !this.open;

            if (!this.open) return;

            this.$nextTick(() => {
                const rect = trigger.getBoundingClientRect();
                const menu = this.$refs.menu;

                const menuHeight = menu.offsetHeight;
                const menuWidth = menu.offsetWidth;
                const gap = 8;

                const openUp =
                    rect.bottom + menuHeight + gap > window.innerHeight &&
                    rect.top > menuHeight + gap;

                const top = openUp
                    ? rect.top - menuHeight - gap
                    : rect.bottom + gap;

                let left = '{{ $align }}' === 'left'
                    ? rect.left
                    : rect.right - menuWidth;

                left = Math.max(
                    8,
                    Math.min(left, window.innerWidth - menuWidth - 8)
                );

                this.menuStyle = `
                    position: fixed;
                    top: ${top}px;
                    left: ${left}px;
                    z-index: 9999;
                `;
            });
        }
    }"
    class="relative"
    @keydown.escape.window="open = false"
    @resize.window="open = false"
    @scroll.window="open = false"
>
    <div @click="toggle($el.firstElementChild)">{{ $trigger }}</div>

    @if ($teleport)
        <template x-teleport="body">
            <div
                x-ref="menu"
                x-show="open"
                x-cloak
                x-transition
                @click.outside="open = false"
                :style="menuStyle"
                class="{{ $width }} rounded-md shadow-lg"
                style="display: none"
            >
                <div
                    class="rounded border border-border p-2 space-y-1 {{ $contentClasses }}"
                >
                    {{ $content }}
                </div>
            </div>
        </template>
    @else
        <div
            x-show="open"
            x-cloak
            x-transition
            @click.outside="open = false"
            class="absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }}"
            style="display: none"
        >
            <div
                class="rounded border border-border p-2 space-y-1 {{ $contentClasses }}"
            >
                {{ $content }}
            </div>
        </div>
    @endif
</div>
