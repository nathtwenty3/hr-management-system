<a
    {{
        $attributes->merge([
            "class" =>
                "block rounded w-full px-4 py-1.5 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out",
        ])
    }}
    >{{ $slot }}</a
>
