<x-app-layout>
    <div class="space-y-4">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div class="mt-2">
                <h1 class="text-text-main text-lg font-bold">
                    {{
                        __(
                            "Employees",
                        )
                    }}
                </h1>
            </div>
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
                                placeholder="Search employees..."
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
                    @can ("create.employees")
                        <a
                            href="{{ route('employees.create') }}"
                            class="bg-primary hover:bg-primary-hover flex h-8 items-center gap-2 rounded px-4 text-sm text-nowrap text-white focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <x-lucide-plus class="h-4 w-4" />
                            {{
                                __(
                                    "New Employee",
                                )
                            }}
                        </a>
                    @endcan
                </div>
            </div>

            <div class="border-border m-2 overflow-x-auto rounded border">
                <table class="w-full text-left text-sm text-nowrap">
                    <thead
                        class="border-border bg-bg-alt text-text-muted border-b"
                    >
                        <tr>
                            {{-- <th class="px-6">№</th> --}}
                            <th class="px-6">Employee ID</th>
                            <th class="px-6">Name</th>
                            <th class="px-6">Email</th>
                            <th class="px-6">Phone</th>
                            <th class="px-6">Position</th>
                            <th class="px-6">Department</th>
                            <th class="px-6">Hire Date</th>
                            <th class="px-6">Status</th>
                            <th class="px-6 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-border divide-y">
                        @forelse ($employees as $employee)
                            <tr>
                                {{-- <td class="px-6 py-2">
                                    {{
                                        $employees->firstItem() +
                                            $loop->index
                                    }}
                                </td> --}}

                                <td class="px-6 py-2">
                                    <div class="text-xs">
                                        {{ $employee->employee_code }}
                                    </div>
                                </td>

                                <td class="px-6 py-2">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100 text-xs font-medium text-green-500"
                                        >
                                            {{
                                                strtoupper(
                                                    substr($employee->first_name, 0, 1),
                                                )
                                            }} {{
                                                strtoupper(
                                                    substr($employee->last_name, 0, 1),
                                                )
                                            }}
                                        </div>
                                        <span>{{ $employee->full_name }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-2">
                                    {{
                                        $employee->email ?:
                                            "—"
                                    }}
                                </td>

                                <td class="px-6 py-2">
                                    {{
                                        $employee->phone_number ?:
                                            "—"
                                    }}
                                </td>

                                <td class="px-6 py-2">
                                    {{
                                        $employee->position?->position_name ??
                                            "—"
                                    }}
                                </td>
                                <td class="px-6 py-2">
                                    {{
                                        $employee->department
                                            ?->department_name ?? "—"
                                    }}
                                </td>
                                <td class="px-6 py-2">
                                    {{
                                        $employee->hire_date?->format(
                                            "d M, Y",
                                        )
                                    }}
                                </td>
                                <td class="px-6 py-2">
                                    @if ($employee->status)
                                        <span
                                            class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-600"
                                        >
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-600"
                                        >
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}

                                {{-- <td class="px-7 py-2">
                                    <x-dropdown alight="right">
                                        <x-slot name="trigger">
                                            <button
                                                type="button"
                                                class="text-text-main hover:bg-bg-alt flex items-center gap-2 rounded px-2 py-1 text-sm focus:outline-none"
                                            >
                                                <x-lucide-more-vertical
                                                    class="h-4 w-4"
                                                />
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            @can ("update.employees")
                                                <x-dropdown-link
                                                    href="{{ route('employees.edit', $employee) }}"
                                                >
                                                    Edit
                                                </x-dropdown-link>
                                            @endcan

                                            @can ("delete.employees")
                                                <x-dropdown-link
                                                    x-data
                                                    x-on:click.prevent="
                                                        $dispatch('delete-confirm', {
                                                            name: 'delete-employee',
                                                            action: '{{ route('employees.destroy', $employee) }}',
                                                            itemName: @js($employee->full_name)
                                                        })
                                                    "
                                                >
                                                    Delete

                                                    <x-lucide-trash-2
                                                        class="h-4 w-4"
                                                    />
                                                </x-dropdown-link>
                                            @endcan
                                        </x-slot>
                                    </x-dropdown>
                                </td> --}}

                                <td class="px-6 py-2 text-right">
                                    <div class="flex justify-end gap-2">
                                        @can ("edit.employees")
                                            <button
                                                class="hover:bg-bg-alt rounded p-2 text-gray-500"
                                                onclick="window.location.href='{{ route('employees.edit', $employee) }}'"
                                            >
                                                <x-lucide-edit-2
                                                    class="h-4 w-4"
                                                />
                                            </button>
                                        @endcan
                                        @can ("delete.employees")
                                            <button
                                                x-data
                                                class="hover:bg-bg-alt gap-2 rounded p-2 text-red-500"
                                                x-on:click="
                                                    $dispatch('confirm-modal', {                                                    
                                                        name: 'delete-employee',
                                                        action: '{{ route('employees.destroy', $employee) }}',
                                                        itemName: '{{ $employee->full_name }}'
                                                    });
                                                "
                                            >
                                                <x-lucide-trash
                                                    class="h-4 w-4"
                                                />
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td
                                    colspan="9"
                                    class="px-6 py-6 text-center text-sm text-gray-500"
                                >
                                    No employees found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <x-pagination :paginator="$employees" />
        </div>
    </div>
</x-app-layout>

<x-confirm-modal
    name="delete-employee"
    title="Delete Employee"
    description="Are you sure you want to delete this employee?"
    maxWidth="md"
    method="DELETE"
    confirmText="Delete"
    confirmColor="red"
/>
