@php
    $isActive = in_array((string) $employee->status, ["1", "active"], true);

    $profilePicture = $employee->profile_picture
        ? Storage::url($employee->profile_picture)
        : null;

    $badgeColors = [
        "active" => "bg-green-100 text-green-600",
        "on_leave" => "bg-yellow-100 text-yellow-600",
        "resigned" => "bg-gray-100 text-gray-600",
        "terminated" => "bg-red-100 text-red-600",
    ];
@endphp

<x-app-layout>
    {{-- <x-slot name="header">
        <div
            class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <h2 class="text-text-main text-lg font-semibold">
                    Employee Profile
                </h2>
                <p class="text-text-muted mt-1 text-sm">View employee information and documents.</p>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('employees.index') }}"
                    class="border-border text-text-main hover:bg-bg-alt rounded-md border px-4 py-2 text-sm"
                >
                    Back
                </a>

                <a
                    href="{{ route('employees.edit', $employee) }}"
                    class="bg-primary hover:bg-primary-hover rounded-md px-4 py-2 text-sm font-medium text-white"
                >
                    Edit Employee
                </a>
            </div>
        </div>
    </x-slot> --}}

    <a
        href="{{ route('employees.index')}}"
        class="text-text-muted hover:text-text-main mb-3 flex h-8 max-w-fit items-center pr-3 text-sm font-medium"
    >
        <x-lucide-arrow-left class="mr-2 h-4 w-4" />
        Back
    </a>

    <div class="space-y-2">
        {{-- <div class="flex items-center justify-between">
            <div class="mt-2">
                <h2 class="text-text-main text-lg font-semibold">
                    {{
                        __(
                            "Employee Profile",
                        )
                    }}
                </h2>
            </div>
        </div> --}}
        <div class="grid grid-cols-12 gap-4">
            {{-- Employee Header --}}
            <div class="border-border bg-bg col-span-12 rounded border">
                <div class="flex gap-5 p-6">
                    <div
                        class="bg-bg-alt flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-full"
                    >
                        @if ($profilePicture)
                            <img
                                src="{{ $profilePicture }}"
                                alt="{{ $employee->full_name }}"
                                class="h-full w-full object-cover"
                            />
                        @else
                            <span
                                class="text-text-muted text-3xl font-semibold"
                            >
                                {{
                                    strtoupper(
                                        substr($employee->first_name, 0, 1),
                                    )
                                }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <div class="flex items-center gap-3">
                            <h3 class="text-text-main font text-lg font-bold">
                                {{ $employee->full_name }}
                            </h3>
                            <span
                                class="rounded px-2 py-1 text-xs font-medium {{ $badgeColors[$employee->status] ?? 'bg-gray-100 text-gray-800' }}"
                            >
                                {{
                                    ucfirst(
                                        str_replace("_", " ", $employee->status),
                                    )
                                }}
                            </span>
                        </div>
                        <div class="mt-1 space-y-2">
                            <p class="text-text-muted text-sm">
                                <i>#{{ $employee->employee_code }}</i>
                            </p>
                            <p class="text-text-main text-sm font-medium">
                                {{
                                    data_get(
                                        $employee->position,
                                        "position_name",
                                    ) ??
                                        (data_get($employee->position, "name") ?? "—")
                                }}
                            </p>
                        </div>
                    </div>
                    <div class="ml-auto flex items-center justify-end">
                        <a
                            href="{{ route('employees.edit', $employee) }}"
                            class="bg-bg hover:bg-bg-alt border-border text-text-main flex items-center gap-2 rounded border px-4 py-2 text-sm"
                        >
                            <x-lucide-edit class="mr-2 h-4 w-4" />
                            Edit Employee
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-bg border-border col-span-12 border p-4">
                <x-tabs
                    :tabs="[
                        'profile' => 'Profile Details',
                        'payroll' => 'Payroll Info',
                        'documents' => 'Documents',
                    ]"
                >
                    <div
                        class="w-full"
                        x-show="activeTab === 'profile'"
                        x-cloak
                    >
                        <div class="grid grid-cols-12 gap-4">
                            <div
                                class="border-border col-span-6 overflow-hidden rounded border"
                            >
                                <div class="px-6 py-4">
                                    <h3 class="text-text-main font-semibold">
                                        Personal Information
                                    </h3>
                                </div>

                                <div class="grid grid-cols-2 gap-4 px-6 py-4">
                                    <div>
                                        <p class="text-text-muted text-sm">Full Name</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{ $employee->full_name }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-text-muted text-sm">Email Address</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{
                                                $employee->email ?:
                                                    "—"
                                            }}
                                        </p>
                                    </div>
                                    <hr class="border-border col-span-2 my-1" />
                                    <div>
                                        <p class="text-text-muted text-sm">Gender</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{
                                                $employee->gender
                                                    ? ucfirst($employee->gender)
                                                    : "—"
                                            }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-text-muted text-sm">Date of Birth</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{
                                                $employee->date_of_birth?->format(
                                                    "d F, Y",
                                                ) ?? "—"
                                            }}
                                        </p>
                                    </div>
                                    <hr class="border-border col-span-2 my-1" />
                                    <div>
                                        <p class="text-text-muted text-sm">Phone Number</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{
                                                $employee->phone_number ?:
                                                    "—"
                                            }}
                                        </p>
                                    </div>
                                    <hr class="border-border col-span-2 my-1" />
                                    <div class="col-span-2">
                                        <p class="text-text-muted text-sm">Address</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{
                                                $employee->address ?:
                                                    "—"
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Employment Information --}}
                            <div
                                class="border-border col-span-6 overflow-hidden rounded border"
                            >
                                <div class="px-6 py-4">
                                    <h3 class="text-text-main font-semibold">
                                        Employment Information
                                    </h3>
                                </div>

                                <div class="grid grid-cols-2 gap-4 px-6 py-4">
                                    <div>
                                        <p class="text-text-muted text-sm">Employee Code</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{ $employee->employee_code }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-text-muted text-sm">Department</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{
                                                $employee->department
                                                    ?->department_name ?? "—"
                                            }}
                                        </p>
                                    </div>

                                    <hr class="border-border col-span-2 my-1" />
                                    <div>
                                        <p class="text-text-muted text-sm">Position</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{
                                                data_get(
                                                    $employee->position,
                                                    "position_name",
                                                ) ??
                                                    (data_get($employee->position, "name") ?? "—")
                                            }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-text-muted text-sm">Joining Date</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            {{
                                                $employee->hire_date?->format(
                                                    "d F, Y",
                                                ) ?? "—"
                                            }}
                                        </p>
                                    </div>
                                    <hr class="border-border col-span-2 my-1" />

                                    <div>
                                        <p class="text-text-muted text-sm">Employment Status</p>
                                        <p class="text-text-main mt-1 font-medium">
                                            <span
                                                class="rounded px-2 py-1 text-xs font-medium {{ $badgeColors[$employee->status] ?? 'bg-gray-100 text-gray-800' }}"
                                            >
                                                {{
                                                    ucfirst(
                                                        str_replace("_", " ", $employee->status),
                                                    )
                                                }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Payroll --}}
                    <div
                        class="border-border bg-bg w-full rounded border p-6"
                        x-show="activeTab === 'payroll'"
                        x-cloak
                    >
                        <h3 class="text-text-main font-semibold">
                            Payroll Information
                        </h3>
                    </div>
                    {{-- Documents --}}
                    <div
                        class="border-border bg-bg w-full rounded border p-6"
                        x-show="activeTab === 'documents'"
                        x-cloak
                    >
                        <h3 class="text-text-main font-semibold">Documents</h3>
                    </div>
                </x-tabs>
            </div>
        </div>
    </div>
</x-app-layout>
