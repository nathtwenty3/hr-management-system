{{-- <x-app-layout>
    <div class="space-y-4">
        <div class="flex items-center justify-end">
            <a
                class="bg-primary hover:bg-primary-hover flex h-8 items-center gap-2 rounded px-4 text-sm text-white transition duration-150 ease-in-out focus:bg-green-700 focus:outline-none active:bg-green-900 disabled:cursor-not-allowed disabled:opacity-50"
                href="{{ route('departments.create') }}"
            >
                <x-lucide-plus class="h-4 w-4" />
                Add Department
            </a>
        </div>

        <div
            id="table-container"
            class="border-border relative overflow-hidden rounded border bg-white shadow-xs"
        >
            @fragment ('table')
                <div
                    class="border-border flex flex-col gap-3 border-b px-3 py-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <!-- Retain current sort context inside the form parameters -->
                    @if (request('sort'))
                        <input
                            type="hidden"
                            name="sort"
                            value="{{ request('sort') }}"
                        />
                    @endif
                    @if (request('direction'))
                        <input
                            type="hidden"
                            name="direction"
                            value="{{ request('direction') }}"
                        />
                    @endif

                    <form
                        id="search-form"
                        method="GET"
                        action="{{ url()->current() }}"
                        class="flex items-center gap-2"
                    >
                        <div
                            class="relative"
                            x-data="{ hasValue: false }"
                            x-init="
                                hasValue =
                                    document.querySelector('input[name=search]')
                                        .value.length > 0
                            "
                        >
                            <span
                                class="absolute inset-y-0 left-0 flex cursor-pointer items-center pl-2 text-gray-400"
                            >
                                <button
                                    type="submit"
                                    class="focus:outline-none"
                                >
                                    <x-lucide-search class="h-4 w-4" />
                                </button>
                            </span>
                            <x-text-input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search departments..."
                                x-on:input="hasValue = $el.value.length > 0"
                                class="w-full pl-8"
                            />
                            <!-- Clear X button updates input and fires jQuery submit -->
                            <x-lucide-x
                                x-show="hasValue"
                                x-on:click="
                                    document.querySelector(
                                        'input[name=search]',
                                    ).value = '';
                                    $('#search-form').submit();
                                "
                                class="text-text-muted hover:text-text-main absolute top-1/2 right-2 h-4 w-4 -translate-y-1/2 cursor-pointer"
                            />
                        </div>
                    </form>

                    <div class="flex items-center gap-2">
                        <!-- Added 'ajax-link' class here -->
                        <a
                            href="{{ request()->fullUrlWithQuery([
                            'sort' => 'department_name', 
                            'direction' => request('sort') === 'department_name' && request('direction') === 'asc' ? 'desc' : 'asc',
                            'page' => 1
                        ]) }}"
                            class="ajax-link flex h-8 items-center gap-2 rounded border border-gray-200 bg-alt px-3 text-sm text-gray-700 hover:bg-gray-200"
                        >
                            @if (request('direction') === 'asc')
                                <x-lucide-arrow-up-narrow-wide
                                    class="h-4 w-4 text-gray-500"
                                />
                                <span>Sort: A-Z</span>
                            @else
                                <x-lucide-arrow-down-wide-narrow
                                    class="h-4 w-4 text-gray-500"
                                />
                                <span>Sort: Z-A</span>
                            @endif
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-nowrap">
                        <thead
                            class="bg-bg-alt text-text-muted text-xs uppercase"
                        >
                            <tr>
                                <th class="px-6 py-3">№</th>
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Department</th>
                                <th class="px-6 py-3">Description</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-border relative divide-y">
                            @forelse ($departments as $index => $department)
                                <tr>
                                    <td class="px-6 py-3">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-3">
                                        {{ $department->id }}
                                    </td>
                                    <td class="px-6 py-3">
                                        {{ $department->department_name }}
                                    </td>
                                    <td class="px-6 py-3">
                                        {{ $department->description }}
                                    </td>
                                    <td class="px-6 py-3">
                                        {{ $department->status }}
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <!-- Action buttons go here -->
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="6"
                                        class="py-12 text-center text-gray-500"
                                    >
                                        No departments found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($departments->hasPages())
                    <div class="border-border pagination-wrapper border-t p-3">
                        {{ $departments->links() }}
                    </div>
                @endif
            @endfragment
        </div>
    </div>

    <script>
        $(document).ready(function () {
            function loadTableData(url, data = {}) {
                $.ajax({
                    url: url,
                    type: "GET",
                    data: data,
                    success: function (response) {
                        $("#table-container").html(response);

                        let currentUrl = new URL(url, window.location.origin);
                        Object.keys(data).forEach((key) =>
                            currentUrl.searchParams.set(key, data[key]),
                        );
                        window.history.pushState(
                            {},
                            "",
                            currentUrl.pathname + currentUrl.search,
                        );
                    },
                });
            }

            $(document).on("submit", "#search-form", function (e) {
                e.preventDefault();
                let form = $(this);
                let formData = form
                    .closest("#table-container")
                    .find("input")
                    .serializeArray();
                loadTableData(form.attr("action"), formData);
            });

            $(document).on(
                "click",
                ".ajax-link, #table-container role[navigation] a, #table-container .pagination a",
                function (e) {
                    e.preventDefault();
                    let targetUrl = $(this).attr("href");
                    if (targetUrl) {
                        loadTableData(targetUrl);
                    }
                },
            );
        });
    </script>
</x-app-layout> --}}

<x-app-layout>
    {{-- <x-slot name="title">
        {{ __('Departments') }}
    </x-slot> --}}
    <div class="space-y-4">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div class="mt-4">
                <h1 class="text-text-main text-lg font-bold">Departments</h1>
            </div>

            <a
                href="/test-success"
                class="align-items-center flex rounded bg-black px-3 py-1 text-sm text-white"
            >
                Alert
            </a>

            {{-- <button
                type="button"
                x-data
                x-on:click="$dispatch('open-modal', 'create-department')"
                class="bg-primary hover:bg-primary-hover flex h-8 items-center gap-2 rounded border border-transparent px-4 text-sm text-white transition duration-150 ease-in-out focus:bg-green-700 focus:outline-none active:bg-green-900 disabled:cursor-not-allowed disabled:opacity-50"
            >
                <x-lucide-plus class="h-4 w-4" />
                Add Department
            </button> --}}

            {{-- <a
                class="bg-primary hover:bg-primary-hover flex h-8 items-center gap-2 rounded px-4 text-sm text-white transition duration-150 ease-in-out focus:bg-green-700 focus:outline-none active:bg-green-900 disabled:cursor-not-allowed disabled:opacity-50"
                href="{{ route('departments.create') }}"
            >
                <x-lucide-plus class="h-4 w-4" />
                Add Department
            </a> --}}
        </div>

        {{-- Table Card --}}
        <div
            x-data="{ loading: true }"
            x-init="
                loading = true;
                window.addEventListener('load', () => (loading = false));
                window.addEventListener('beforeunload', () => (loading = true));
            "
            x-cloak
            class="border-border overflow-hidden rounded border bg-white shadow-xs"
        >
            {{-- Search and Filter --}}
            <div class="flex justify-between">
                <div
                    class="flex flex-col gap-3 px-3 py-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    @if (request("sort"))
                        <input
                            type="hidden"
                            name="sort"
                            value="{{ request('sort') }}"
                        />
                    @endif
                    @if (request("direction"))
                        <input
                            type="hidden"
                            name="direction"
                            value="{{ request('direction') }}"
                        />
                    @endif

                    <form
                        method="GET"
                        action="{{ url()->current() }}"
                        x-ref="searchForm"
                        x-on:submit="loading = true"
                        class="flex items-center gap-2"
                    >
                        <div
                            class="relative"
                            x-data="{
                                hasValue: @js(request()->filled('search')),
                                hasSubmitted: @js(request()->filled('search')),
                            }"
                            x-init="
                                hasValue =
                                    document.querySelector('input[name=search]')
                                        .value.length > 0
                            "
                        >
                            <span
                                class="absolute inset-y-0 left-0 flex cursor-pointer items-center pl-2 text-gray-400"
                            >
                                <button
                                    type="submit"
                                    class="focus:outline-none"
                                >
                                    <x-lucide-search class="h-4 w-4" />
                                </button>
                            </span>
                            <x-text-input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search departments..."
                                x-on:input="hasValue = $el.value.length > 0"
                                class="w-full pl-8"
                            />
                            <x-lucide-x
                                x-show="hasValue"
                                x-on:click.prevent="
                                    const input = $el
                                        .closest('form')
                                        .querySelector('input[name=search]');
                                    input.value = '';
                                    hasValue = false;
                                    if (hasSubmitted) {
                                        const url = new URL(
                                            window.location.href,
                                        );
                                        url.searchParams.delete('search');
                                        url.searchParams.delete('page');
                                        window.location.href =
                                            url.pathname + url.search;
                                    }
                                "
                                class="text-text-muted hover:text-text-main absolute top-1/2 right-2 h-4 w-4 -translate-y-1/2 cursor-pointer"
                            />
                        </div>
                    </form>
                </div>

                <div class="flex items-center justify-end gap-2 px-3 py-4">
                    <x-dropdown
                        align="right"
                        width="48"
                        class="flex items-center gap-2"
                    >
                        <x-slot name="trigger">
                            <button
                                class="border-border text-text-muted hover:bg-bg-alt flex h-8 items-center gap-2 rounded border px-3 text-sm"
                            >
                                <x-lucide-filter class="h-4 w-4" />
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link
                                href="{{ request()->fullUrlWithQuery(['sort' => 'department_name', 'direction' => 'asc']) }}"
                                class="flex items-center gap-2 active:bg-bg-alt {{ (request('sort') === 'department_name' && request('direction') === 'asc') || (!request('sort') && !request('direction')) ? 'bg-bg-alt text-text-main' : '' }}"
                            >
                                <span>Sort: A-Z</span>
                            </x-dropdown-link>
                            <x-dropdown-link
                                href="{{ request()->fullUrlWithQuery(['sort' => 'department_name', 'direction' => 'desc']) }}"
                                class="flex items-center gap-2 active:bg-bg-alt {{ request('sort') === 'department_name' && request('direction') === 'desc' ? 'bg-bg-alt text-text-main' : '' }}"
                            >
                                <span>Sort: Z-A</span>
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                    <a
                        href="{{ route('departments.create') }}"
                        class="bg-primary hover:bg-primary-hover flex h-8 items-center gap-2 rounded px-4 text-sm text-nowrap text-white focus:bg-green-700 focus:outline-none active:bg-green-900 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <x-lucide-plus class="h-4 w-4" />
                        Create
                    </a>
                </div>
            </div>

            <div class="border-border m-2 overflow-x-auto rounded border">
                <table class="w-full text-left text-sm text-nowrap">
                    <thead
                        class="border-border bg-bg-alt text-text-muted border-b text-xs uppercase"
                    >
                        <tr>
                            <th class="px-6 py-3">№</th>
                            <th class="px-6 py-3">Department</th>
                            <th class="px-6 py-3">Description</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-border relative divide-y">
                        <tr x-show="loading">
                            <td colspan="6" class="py-4! text-center">
                                <div
                                    class="flex flex-col items-center justify-center gap-2"
                                >
                                    <x-spinner size="md" color="text-primary" />
                                </div>
                            </td>
                        </tr>

                        @forelse ($departments as $department)
                            <tr x-show="!loading">
                                <td
                                    class="px-6 py-1 odd:bg-white even:bg-gray-50"
                                >
                                    {{
                                        $departments->firstItem() +
                                            $loop->index
                                    }}
                                </td>
                                <td class="px-6 py-1 font-medium text-gray-900">
                                    {{ $department->department_name }}
                                </td>
                                <td class="text-text-muted px-6 py-1">
                                    {{ $department->description }}
                                </td>
                                <td class="px-6 py-1">
                                    @if ($department->status)
                                        <span
                                            class="rounded bg-green-100 px-2.5 py-1 text-xs font-medium text-green-600"
                                        >
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="rounded bg-red-100 px-2.5 py-1 text-xs font-medium text-red-600"
                                        >
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-1 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button
                                            class="rounded p-2 text-gray-500 hover:bg-bg-alt"
                                            onclick="window.location.href='{{ route('departments.edit', $department) }}'"
                                        >
                                            <x-lucide-edit-2 class="h-4 w-4" />
                                        </button>
                                        <button
                                            x-data
                                            class="gap-2 rounded p-2 text-red-500 hover:bg-bg-alt"
                                            x-on:click="
                                                    $dispatch('delete-confirm', {                                                    
                                                        name: 'delete-department',
                                                        action: '{{ route('departments.destroy', $department) }}',
                                                        itemName: '{{ $department->department_name }}'
                                                    });
                                                "
                                        >
                                            <x-lucide-trash class="h-4 w-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr x-show="!loading">
                                <td
                                    colspan="6"
                                    class="py-4! text-center text-gray-500"
                                >
                                    <span>No departments found.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <x-pagination :paginator="$departments" />
        </div>
    </div>
</x-app-layout>

<x-confirm-delete-modal
    name="delete-department"
    title="Delete Department"
    description="Are you sure you want to delete this department?"
    maxWidth="md"
/>

{{-- <x-modal name="confirm-user-deletion" maxWidth="lg" focusable>
    <div class="px-2 py-0">
        <h1 class="flex">
            <span class="text-text-main text-lg font-semibold">
                Delete Account
            </span>
        </h1>
        <h2 class="text-text-main mt-3 text-lg font-medium">
            Are you sure you want to delete this department? {{ $department->department_name }}
        </h2>
        <p class="text-text-muted mt-1 text-sm">Once your account is deleted, all of its resources and data will be
            permanently deleted.</p>
        <!-- Actions Footer -->
        <div class="mt-6 flex justify-end gap-3">
            <button x-on:click="$dispatch('close-modal', 'confirm-user-deletion')"
                class="border-border rounded-md border bg-alt px-4 py-1 text-gray-700 hover:bg-gray-200">
                Cancel
            </button>

            <button class="border-border rounded-md border bg-red-600 px-4 py-1 text-white hover:bg-red-700">
                Delete
            </button>
        </div>
    </div>
</x-modal> --}}
