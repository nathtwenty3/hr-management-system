@props (["paginator"])

@if ($paginator->hasPages() || $paginator->total() > 0)
    <nav
        role="navigation"
        aria-label="Pagination"
        class="border-border flex flex-col items-center gap-3 border-t px-4 py-3 sm:flex-row sm:justify-between"
    >
        <div class="flex flex-wrap items-center gap-4">
            {{-- Left: Record Status Info --}}
            <p class="text-text-muted text-sm">Showing
            <span class="font-medium text-gray-900">{{ $paginator->firstItem() }}</span>
            to
            <span class="font-medium text-gray-900">{{ $paginator->lastItem() }}</span>
            of
            <span class="font-medium text-gray-900">{{ $paginator->total() }}</span>
            Results</p>
        </div>

        {{-- Right: Page links --}}
        <div class="flex items-center gap-1">
            {{-- Previous Button --}}
            @if ($paginator->onFirstPage())
                <span
                    class="flex h-8 items-center rounded p-2 text-sm text-gray-400"
                >
                    <x-lucide-chevron-left class="h-4 w-4" />
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="text-text-main hover:bg-bg-alt flex h-8 items-center rounded p-2 text-sm"
                >
                    <x-lucide-chevron-left class="h-4 w-4" />
                </a>
            @endif

            {{-- Smart Page Numbers Loop --}}
            @foreach ($paginator->render()->elements as $element)
                {{-- "Three Dots" Separator Element --}}
                @if (is_string($element))
                    <span
                        class="text-text-muted flex h-8 min-w-8 items-center justify-center text-sm"
                    >
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Of Links Element --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <a
                                class="border-primary text-primary px-3 h-8 flex items-center justify-center rounded border text-sm font-semibold "
                                aria-current="page"
                            >
                                {{ $page }}
                            </a>
                        @else
                            <a
                                href="{{ $url }}"
                                class="bg-bg hover:bg-bg-alt px-3 flex h-8 items-center justify-center rounded p-2 text-sm text-gray-700"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Button --}}
            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="text-text-main hover:bg-bg-alt flex h-8 items-center rounded p-2 text-sm"
                >
                    <x-lucide-chevron-right class="h-4 w-4" />
                </a>
            @else
                <span
                    class="flex h-8 items-center rounded p-2 text-sm text-gray-400"
                >
                    <x-lucide-chevron-right class="h-4 w-4" />
                </span>
            @endif
        </div>

        <div class="text-text-muted flex items-center gap-2 text-sm">
            <label for="per_page">Page:</label>
            <x-select
                id="per_page"
                name="per_page"
                onchange="updatePerPage(this.value)"
                :options="[
                    1 => 1,
                    5 => 5,
                    10 => 10,
                    15 => 15,
                    25 => 25,
                    50 => 50,
                ]"
                :selected="$paginator->perPage()"
            />
        </div>
    </nav>

    <script>
        function updatePerPage(value) {
            const url = new URL(window.location.href);
            url.searchParams.set("per_page", value);
            url.searchParams.delete("page"); // Reset to page 1 when modifying row count
            window.location.href = url.toString();
        }
    </script>
@endif
