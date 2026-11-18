@props (['disabled' => false])

<textarea
    @disabled ($disabled)
    {!! $attributes->merge(['class' => 'rounded px-3 py-2 text-sm ring-1 ring-gray-400 outline-none focus:ring-primary']) !!}
    >{{ $slot }}</textarea
>
