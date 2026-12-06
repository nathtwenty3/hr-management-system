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

{{-- @props ([
    "align" => "right",
    "width" => "48",
    "contentClasses" => "py-1 bg-white",
])

@php
    $widthClass = match ((string) $width) {
        "48" => "w-48",
        "56" => "w-56",
        "64" => "w-64",
        default => (string) $width,
    };
@endphp

<div
    x-data="{
        open: false,
        style: '',
        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.$nextTick(() =>
                    requestAnimationFrame(() => this.position()),
                );
            }
        },
        position() {
            if (!this.open) return;

            const trigger = this.$refs.trigger.getBoundingClientRect();
            const menu = this.$refs.dropdown;
            const margin = 8;
            const gap = 8;
            const width = menu.offsetWidth;
            const height = menu.offsetHeight;
            const maxLeft = window.innerWidth - width - margin;
            let left =
                this.$el.dataset.align === 'left'
                    ? trigger.left
                    : trigger.right - width;
            let top = trigger.bottom + gap;

            left = Math.max(margin, Math.min(left, maxLeft));

            if (
                top + height > window.innerHeight - margin &&
                trigger.top - height - gap >= margin
            ) {
                top = trigger.top - height - gap;
            }

            top = Math.max(
                margin,
                Math.min(top, window.innerHeight - height - margin),
            );
            this.style = `position: fixed; top: ${top}px; left: ${left}px;`;
        },
        close() {
            this.open = false;
            this.style = '';
        },
    }"
    @keydown.escape.window="
        close();
        $refs.trigger.querySelector('button, a, [tabindex]')?.focus();
    "
    @resize.window="position()"
    @scroll.window="close()"
    @click.outside="close()"
    data-align="{{ $align }}"
    {{ $attributes->merge(["class" => "relative"]) }}
>
    <div x-ref="trigger" @click.stop="toggle()">
        {{ $trigger }}
    </div>

    <div
        x-ref="dropdown"
        x-cloak
        x-show="open"
        x-transition
        :style="style"
        class="z-50 {{ $widthClass }} max-w-[calc(100vw-1rem)] rounded-md shadow-lg"
        style="display: none"
    >
        <div
            class="max-h-[calc(100vh-1rem)] overflow-y-auto rounded border border-border bg-white p-2 {{ $contentClasses }}"
        >
            {{ $content }}
        </div>
    </div>
</div> --}}