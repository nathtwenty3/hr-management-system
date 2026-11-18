<button
    {{
        $attributes->merge([
            "type" => "submit",
            "class" =>
                "flex justify-center items-center px-4 h-8 bg-primary border border-transparent rounded text-sm text-white hover:bg-primary-hover focus:bg-primary-hover focus:outline-none transition ease-in-out duration-150 disabled:cursor-not-allowed disabled:opacity-50",
        ])
    }}
>
    {{ $slot }}
</button>
