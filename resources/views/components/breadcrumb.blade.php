@if (!empty($links))
    <nav class="text-text-muted flex text-sm" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
            @foreach ($links as $label => $url)
                <li class="flex items-center">
                    @if (!$loop->first)
                        <x-lucide-chevron-right
                            class="mx-1 h-3.5 w-3.5 shrink-0 text-gray-400"
                        />
                    @endif
                    {{-- <x-lucide-chevron-right
                        class="text-text-muted mx-1 h-3.5 w-3.5 shrink-0"
                    /> --}}
                    @if ($loop->last || !$url)
                        <span
                            class="text-text-main select-none"
                            aria-current="page"
                        >
                            {{ $label }}
                        </span>
                    @else
                        <a
                            href="{{ $url }}"
                            class="hover:text-text-main transition-colors"
                        >
                            {{ $label }}
                        </a>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
