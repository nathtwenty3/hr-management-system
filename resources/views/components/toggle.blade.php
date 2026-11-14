@props ([
    'name' => null,
    'id' => null,
    'checked' => false,
    'value' => '1',
    'disabled' => false,
])

@php
    $id = $id ?? $name ?? 'toggle-' . uniqid();
@endphp

<label
    for="{{ $id }}"
    class="relative inline-flex cursor-pointer items-center select-none"
>
    <input
        type="checkbox"
        id="{{ $id }}"
        @if ($name) name="{{ $name }}" @endif
        value="{{ $value }}"
        @checked ($checked)
        @disabled ($disabled)
        {{ $attributes->merge(['class' => 'peer sr-only']) }}
    />

    <div
        class="peer-checked:bg-primary h-5 w-9 rounded-full bg-gray-200 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 after:absolute after:top-0.5 after:left-0.5 after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
    ></div>

    @if ($slot->isNotEmpty())
        <span
            class="text-text-muted peer-checked:text-text-main ml-3 text-sm font-medium"
        >
            {{ $slot }}
        </span>
    @endif
</label>
