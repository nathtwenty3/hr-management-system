{{-- Normal select  --}}

@props ([
    "disabled" => false,
    "options" => [],
    "selected" => null,
    "placeholder" => null,
])

<div class="relative">
    <select
        @disabled ($disabled)
        {{
            $attributes->merge([
                "class" =>
                    "rounded block border-gray-300 px-4 py-1.5 text-sm ring-1 ring-gray-400 outline-none focus:ring-primary pr-10 appearance-none",
            ])
        }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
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
