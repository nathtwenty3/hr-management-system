@props (['disabled' => false])

<textarea
    @disabled ($disabled)
    {!! $attributes->merge(['class' => 'rounded-md border-gray-300 px-3 py-2 text-sm ring-1 ring-gray-400 outline-none focus:ring-green-500']) !!}
    >{{ $slot }}</textarea
>
