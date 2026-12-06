@props (["disabled" => false])

<input
    @disabled ($disabled)
    {{
        $attributes->merge([
            "class" =>
                "rounded border-gray-300 px-4 py-1.5 text-sm ring-1 ring-gray-400 outline-none focus:ring-primary disabled:opacity-50",
        ])
    }}
/>

{{-- @props (["disabled" => false, "name" => ""])

@php
    // Check if this specific input field has a validation error
    $hasError = $name && $errors->has($name);

    $classes = "rounded px-4 py-1.5 text-sm outline-none transition duration-150 ";

    // Apply red ring if error exists, otherwise apply your standard gray/green focus ring
    $classes .= $hasError
        ? "border-red-500 ring-1 ring-red-500 focus:ring-red-500"
        : "border-gray-300 ring-1 ring-gray-400 focus:ring-green-500";
@endphp

<input
    @disabled ($disabled)
    name="{{ $name }}"
    {{
        $attributes->merge([
            "class" => $classes,
        ])
    }}
/> --}}

{{-- @props ([
    'disabled' => false,
])

@php
    $hasError = isset($name) && $errors->has($name);
@endphp

<input
    @disabled ($disabled)
    {{ $attributes->merge([
        'class' => $hasError
            ? 'rounded px-4 py-1.5 text-sm outline-none ring-2 ring-red-500 focus:ring-red-500'
            : 'rounded px-4 py-1.5 text-sm outline-none ring-1 ring-gray-400 focus:ring-green-500',
    ]) }}
/> --}}
