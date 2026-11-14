{{-- @props ([
    'name' => null,
    'disabled' => false,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Select...',
])

@php
    $selectedLabel = $options[$selected] ?? $placeholder;
@endphp

<div
    x-data="{
        open: false,
        value: @js((string) $selected),
        label: @js((string) $selectedLabel),
        choose(val, lbl) {
            this.value = val;
            this.label = lbl;
            this.open = false;
        },
        close() { this.open = false; }
    }"
    x-on:click.outside="close()"
    x-on:keydown.escape="close()"
    class="relative"
>
    @if ($name)
        <input type="hidden" name="{{ $name }}" :value="value" />
    @endif

    <button
        type="button"
        @disabled ($disabled)
        x-on:click="open = !open"
        class="bg-bg flex w-full items-center justify-between gap-2 rounded px-4 py-1 pr-10 text-left text-sm ring-1 ring-gray-400 outline-none disabled:cursor-not-allowed disabled:opacity-50"
    >
        <span x-text="label" class="truncate"></span>

        <span
            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500"
        >
            <x-lucide-chevron-down
                class="h-4 w-4 transition-transform"
                ::class="open ? 'rotate-180' : ''"
            />
        </span>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="border-border bg-bg absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded border py-1 shadow-lg"
    >
        @if (empty($options) && $slot->isNotEmpty())
            {{ $slot }}
        @else
            @foreach ($options as $value => $label)
                <button
                    type="button"
                    x-on:click="choose(@js((string) $value), @js((string) $label))"
                    :class="value === @js((string) $value) ? 'bg-primary text-white' : 'text-text-main hover:bg-bg-alt'"
                    class="flex w-full items-center px-4 py-1.5 text-left text-sm"
                >
                    {{ $label }}
                </button>
            @endforeach
        @endif
    </div>
</div> --}}

{{-- Normal select  --}}

@props ([
    "disabled" => false,
    "options" => [],
    "selected" => null
])

<div class="relative">
    <select
        @disabled ($disabled)
        {{
            $attributes->merge([
                "class" =>
                    "rounded block border-gray-300 px-4 py-1 text-sm ring-1 ring-gray-400 outline-none pr-10 appearance-none",
            ])
        }}
    >
        @if (empty($options) && $slot->isNotEmpty())
            {{ $slot }}
        @else
            @foreach ($options as $value => $label)
                <option
                    value="{{ $value }}"
                    {{
                        $value == $selected
                            ? "selected"
                            : ""
                    }}
                >
                    {{ $label }}
                </option>
            @endforeach
        @endif
    </select>

    <div
        class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500"
    >
        <x-lucide-chevron-down class="h-4 w-4" />
    </div>
</div>

{{-- 
@props([
    'name' => null,
    'disabled' => false,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Select...',
])

@php
    $selectedLabel = $options[$selected] ?? $placeholder;
@endphp

<div
    x-data="{
        open: false,
        value: @js((string) $selected),
        label: @js((string) $selectedLabel),
        direction: 'down',

        choose(val, lbl) {
            this.value = String(val);
            this.label = lbl;
            this.open = false;
        },

        close() {
            this.open = false;
        },

        toggle() {
            if (this.open) {
                this.close();
                return;
            }

            this.calculateDirection();
            this.open = true;
        },

        calculateDirection() {
            this.$nextTick(() => {
                const button = this.$refs.button;

                if (!button) return;

                const rect = button.getBoundingClientRect();

                const spaceBelow = window.innerHeight - rect.bottom;
                const spaceAbove = rect.top;

                const dropdownHeight = 240;

                this.direction =
                    spaceBelow < dropdownHeight && spaceAbove > spaceBelow
                        ? 'up'
                        : 'down';
            });
        }
    }"
    x-on:click.outside="close()"
    x-on:keydown.escape="close()"
    x-on:resize.window="open && calculateDirection()"
    class="relative"
>
    @if ($name)
        <input
            type="hidden"
            name="{{ $name }}"
            x-model="value"
        />
    @endif

    <button
        x-ref="button"
        type="button"
        @disabled($disabled)
        x-on:click="toggle()"
        class="bg-bg text-text-main flex w-fit max-w-full items-center gap-2 rounded px-4 py-1 pr-10 text-left text-sm ring-1 ring-gray-400 transition outline-none disabled:cursor-not-allowed disabled:opacity-50"
    >
        <span
            x-text="label"
            class="truncate"
        ></span>

        <span
            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500"
        >
            <x-lucide-chevron-down
                class="h-4 w-4 transition-transform duration-150"
                x-bind:class="open ? 'rotate-180' : ''"
            />
        </span>
    </button>

    <div
        x-show="open"
        x-cloak
        x-ref="dropdown"

        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"

        x-bind:class="
            direction === 'up'
                ? 'bottom-full mb-1'
                : 'top-full mt-1'
        "

        class="border-border bg-bg absolute left-0 z-50 max-h-60 w-max max-w-[90vw] min-w-full overflow-x-hidden overflow-y-auto rounded-lg border py-1 shadow-lg"
    >
        @if (empty($options) && $slot->isNotEmpty())
            {{ $slot }}
        @else
            @forelse ($options as $value => $label)
                <button
                    type="button"

                    x-on:click.prevent="
                        choose(
                            @js((string) $value),
                            @js((string) $label)
                        )
                    "

                    x-bind:class="
                        value === String(@js((string) $value))
                            ? 'bg-primary text-white'
                            : 'text-text-main hover:bg-bg-alt'
                    "

                    class="bg-bg mx-1 flex w-[calc(100%-0.5rem)] gap-1 rounded px-3 py-1 transition"
                >
                    {{ $label }}
                </button>
            @empty
                <div class="px-3 py-2 text-sm text-gray-500">
                    No options available
                </div>
            @endforelse
        @endif
    </div>
</div> --}}
