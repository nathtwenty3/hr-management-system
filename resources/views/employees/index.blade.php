@php
    $badgeColors = [
        "active" => "bg-green-100 text-green-600",
        "on_leave" => "bg-yellow-100 text-yellow-600",
        "resigned" => "bg-gray-100 text-gray-600",
        "terminated" => "bg-red-100 text-red-600",
    ];
@endphp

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
            class="border-border bg-bg rounded border shadow-xs"
        >
            {{-- Search and Filter --}}
            <div class="flex justify-between">
                <div
                    class="flex flex-col gap-3 px-3 py-4 sm:flex-row sm:items-center sm:justify-between"
                >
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

                    <form
                        method="GET"
                        action="{{ url()->current() }}"
                        x-on:submit="loading = true"
                        class="flex flex-wrap items-center gap-2"
                    >
                        {{-- រក្សា search + per_page --}}
                        @if (request()->filled("search"))
                            <input
                                type="hidden"
                                name="search"
                                value="{{ request('search') }}"
                            />
                        @endif
                        @if (request()->filled("per_page"))
                            <input
                                type="hidden"
                                name="per_page"
                                value="{{ request('per_page') }}"
                            />
                        @endif

                        {{-- Status --}}
                        <x-select
                            name="status"
                            x-on:change="$el.form.requestSubmit()"
                        >
                            <option value="">All Status</option>
                            @foreach ($statuses as $value => $label)
                                <option
                                    value="{{ $value }}"
                                    @selected (request("status") === $value)
                                >
                                    {{ $label }}
                                </option>
                            @endforeach
                        </x-select>

                        {{-- Position --}}
                        <x-select
                            name="position_id"
                            x-on:change="$el.form.requestSubmit()"
                        >
                            <option value="">All Positions</option>
                            @foreach ($positions as $position)
                                <option
                                    value="{{ $position->id }}"
                                    @selected ((int) request("position_id") === $position->id)
                                >
                                    {{ $position->position_name }}
                                </option>
                            @endforeach
                        </x-select>

                        {{-- Department (optional) --}}
                        <x-select
                            name="department_id"
                            x-on:change="$el.form.requestSubmit()"
                        >
                            <option value="">All Departments</option>
                            @foreach ($departments as $department)
                                <option
                                    value="{{ $department->id }}"
                                    @selected ((int) request("department_id") === $department->id)
                                >
                                    {{ $department->department_name }}
                                </option>
                            @endforeach
                        </x-select>

                        {{-- Clear filters --}}
                        @if (request()->hasAny([ "status", "position_id", "department_id" ]))
                            <a
                                href="{{ route('employees.index') }}"
                                class="text-text-muted hover:text-text-main flex items-center gap-1 text-sm"
                                title="Clear filters"
                            >
                                <x-lucide-x class="h-4 w-4" />
                                Clear
                            </a>
                        @endif
                    </form>
                </div>

                <div class="flex items-center justify-end gap-2 px-3 py-4">
                    @can ("create.employees")
                        <a
                            href="{{ route('employees.create') }}"
                            class="bg-primary hover:bg-primary-hover flex h-8 items-center gap-2 rounded px-4 text-sm text-nowrap text-white focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <x-lucide-user-plus class="h-4 w-4" />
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
                            {{-- <th class="px-6">Employee ID</th> --}}
                            <th class="px-6">Name</th>
                            <th class="px-6">Gender</th>
                            <th class="px-6">Contact</th>
                            <th class="px-6">Position</th>
                            <th class="px-6">Department</th>
                            <th class="px-6">Join Date</th>
                            <th class="px-6">Status</th>
                            <th class="sticky right-0 z-10 px-6 text-right">
                                Action
                            </th>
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

                                {{-- <td class="px-6 py-2">
                                    <div>{{ $employee->employee_code }}</div>
                                </td> --}}

                                <td class="px-6 py-2">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="bg-bg border-border flex h-10 w-10 shrink-0 items-center justify-center rounded-full border text-sm font-medium text-green-400"
                                        >
                                            @if ($employee->profile_picture)
                                                <img
                                                    src="{{ Storage::url($employee->profile_picture) }}"
                                                    alt="{{ $employee->full_name }}"
                                                    class="h-10 w-10 rounded-full object-cover"
                                                />
                                            @else
                                                <span aria-hidden="true">
                                                    {{
                                                        strtoupper(
                                                            substr($employee->first_name ?? "", 0, 1) .
                                                                substr($employee->last_name ?? "", 0, 1),
                                                        )
                                                    }}
                                                </span>
                                            @endif
                                        </div>

                                        <div>
                                            <div>
                                                {{ $employee->full_name }}
                                            </div>
                                            <span class="text-text-muted">
                                                {{ $employee->employee_code }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-2">
                                    {{
                                        ucfirst(
                                            $employee->gender ?: "-",
                                        )
                                    }}
                                </td>

                                <td class="px-6 py-2">
                                    <div>
                                        {{
                                            $employee->email ?:
                                                "-"
                                        }}
                                    </div>
                                    <span class="text-text-muted">
                                        {{
                                            $employee->phone_number ?:
                                                "—"
                                        }}
                                    </span>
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
                                    <span>
                                        <span
                                            class="rounded px-2 py-1 text-xs font-medium {{ $badgeColors[$employee->status] ?? 'bg-gray-100 text-gray-800' }}"
                                        >
                                            {{
                                                ucfirst(
                                                    str_replace("_", " ", $employee->status),
                                                )
                                            }}
                                        </span>
                                    </span>
                                </td>

                                {{-- Actions --}}

                                <td
                                    class="sticky right-0 z-10 bg-white px-6 py-2 text-right"
                                >
                                    @canany (["edit.employees", "delete.employees"])
                                        <x-dropdown
                                            align="right"
                                            width="48"
                                            teleport
                                        >
                                            <x-slot name="trigger">
                                                <button
                                                    type="button"
                                                    class="hover:bg-bg-alt rounded p-2 text-gray-500"
                                                    aria-label="Employee actions"
                                                >
                                                    <x-lucide-more-vertical
                                                        class="h-4 w-4"
                                                    />
                                                </button>
                                            </x-slot>

                                            <x-slot name="content">
                                                <x-dropdown-link
                                                    href="{{ route('employees.show', $employee) }}"
                                                    class="flex w-full items-center gap-2 px-3 py-2 text-sm"
                                                >
                                                    <x-lucide-eye
                                                        class="h-4 w-4"
                                                    />
                                                    View
                                                </x-dropdown-link>
                                                @can ("edit.employees")
                                                    <x-dropdown-link
                                                        href="{{ route('employees.edit', $employee) }}"
                                                        class="flex w-full items-center gap-2 px-3 py-2 text-sm"
                                                    >
                                                        <x-lucide-edit-2
                                                            class="h-4 w-4"
                                                        />
                                                        Edit
                                                    </x-dropdown-link>
                                                @endcan

                                                @can ("delete.employees")
                                                    <x-dropdown-link
                                                        class="flex w-full items-center px-3 py-2 text-sm text-red-500 hover:bg-red-50"
                                                    >
                                                        <button
                                                            type="button"
                                                            class="flex w-full items-center gap-2"
                                                            x-on:click="
                                                            open = false;
                                                            $dispatch('confirm-modal', {
                                                                name: 'delete-employee',
                                                                action: '{{ route('employees.destroy', $employee) }}',
                                                                itemName: @js($employee->full_name)
                                                            });
                                                        "
                                                        >
                                                            <x-lucide-trash
                                                                class="h-4 w-4"
                                                            />
                                                            Delete
                                                        </button>
                                                    </x-dropdown-link>
                                                @endcan

                                                <x-dropdown-link
                                                    href="{{ route('employees.documents.index', $employee) }}"
                                                    class="flex w-full items-center gap-2 px-3 py-2 text-sm"
                                                >
                                                    <x-lucide-file-text
                                                        class="h-4 w-4"
                                                    />
                                                    Documents
                                                </x-dropdown-link>
                                            </x-slot>
                                        </x-dropdown>
                                    @endcanany
                                </td>

                                {{-- <td class="px-6 py-2 text-right">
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
                                </td> --}}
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
