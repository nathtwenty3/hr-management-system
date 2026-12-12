<x-app-layout>
    <x-slot name="title">
        {{
            __(
                "HR Dashboard",
            )
        }}
    </x-slot>

    {{-- Top Header & Quick Actions --}}
    <div
        class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
    >
        <div>
            {{-- <h1 class="text-text-main text-2xl font-semibold">Overview</h1> --}}
            <h1 class="text-text-main text-2xl font-semibold">
                This only ui not working
            </h1>
            <p class="mt-1 text-sm text-gray-500">Welcome back. Here is what's happening across your organization today.</p>
        </div>

        {{-- <div class="flex items-center gap-3">
            <a
                href="#"
                class="border-border bg-bg inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
            >
                <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Export Report
            </a>
            <a
                href="#"
                class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Employee
            </a>
        </div> --}}
    </div>

    {{-- Row 1: KPI Statistics Cards --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Total Employees --}}
        <div class="border-border bg-bg rounded border p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Total Employees</p>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <p class="text-3xl font-bold text-gray-900">{{
                    $totalEmployees ??
                        142
                }}</p>
                <span
                    class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700"
                >
                    +4.2%
                </span>
            </div>
            <p class="mt-1 text-xs text-gray-400">6 new hires this month</p>
        </div>

        {{-- Present Today --}}
        <div class="border-border bg-bg rounded border p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Present Today</p>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <p class="text-3xl font-bold text-gray-900">{{
                    $presentToday ??
                        128
                }}</p>
                <span
                    class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700"
                >
                    90.1%
                </span>
            </div>
            <p class="mt-1 text-xs text-gray-400">8 remote • 6 on leave</p>
        </div>

        {{-- Departments --}}
        <div class="border-border bg-bg rounded border p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Departments</p>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <p class="text-3xl font-bold text-gray-900">{{
                    $totalDepartments ??
                        8
                }}</p>
                <span class="text-xs font-medium text-gray-500">Active</span>
            </div>
            <p class="mt-1 text-xs text-gray-400">Engineering is largest (48)</p>
        </div>

        {{-- Pending Leave --}}
        <div class="border-border bg-bg rounded border p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Pending Leave</p>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <p class="text-3xl font-bold text-gray-900">{{
                    $pendingLeaves ??
                        5
                }}</p>
                <span
                    class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700"
                >
                    Needs Action
                </span>
            </div>
            <p class="mt-1 text-xs text-gray-400">2 urgent requests for tomorrow</p>
        </div>
    </div>

    {{-- Row 2: Main Analytical & Action Grid --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            {{-- Recent Employees Table --}}
            <div
                class="border-border bg-bg overflow-hidden rounded border shadow-xs"
            >
                <div
                    class="border-border flex items-center justify-between border-b px-6 py-4"
                >
                    <h2 class="text-base font-semibold text-gray-900">
                        Employee Directory Snapshot
                    </h2>
                    <a
                        href="{{ route('employees.index') }}"
                        class="text-xs font-medium text-indigo-600 hover:text-indigo-800"
                        >View all employees &rarr;</a
                    >
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead
                            class="bg-gray-50/75 text-xs text-gray-500 uppercase"
                        >
                            <tr>
                                <th class="px-6 py-3 font-medium">Employee</th>
                                <th class="px-6 py-3 font-medium">
                                    Department
                                </th>
                                <th class="px-6 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-border divide-y">
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700"
                                        >
                                            SL
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Sokha Lim</p>
                                            <p class="text-xs text-gray-500">Senior Backend Dev</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 text-gray-600">
                                    Engineering
                                </td>
                                <td class="px-6 py-3.5">
                                    <span
                                        class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700"
                                        >Present</span
                                    >
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-8 w-8 items-center justify-center rounded-full bg-pink-100 text-xs font-bold text-pink-700"
                                        >
                                            DC
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Dara Chan</p>
                                            <p class="text-xs text-gray-500">Product Designer</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 text-gray-600">
                                    Design
                                </td>
                                <td class="px-6 py-3.5">
                                    <span
                                        class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700"
                                        >Remote</span
                                    >
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-700"
                                        >
                                            VN
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Vannak Nhem</p>
                                            <p class="text-xs text-gray-500">HR Specialist</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 text-gray-600">
                                    Human Resources
                                </td>
                                <td class="px-6 py-3.5">
                                    <span
                                        class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700"
                                        >On Leave</span
                                    >
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="border-border bg-bg rounded border p-6 shadow-xs">
            <h2 class="text-base font-semibold text-gray-900">
                Headcount by Department
            </h2>
            <p class="text-xs text-gray-500">Distribution across top teams</p>

            <div class="mt-5 space-y-4">
                <div>
                    <div class="flex justify-between text-xs font-medium">
                        <span class="text-gray-700">Engineering</span>
                        <span class="text-gray-500">48 (34%)</span>
                    </div>
                    <div
                        class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-gray-100"
                    >
                        <div
                            class="bg-primary h-full rounded-full"
                            style="width: 34%"
                        ></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-xs font-medium">
                        <span class="text-gray-700">Operations & Support</span>
                        <span class="text-gray-500">36 (25%)</span>
                    </div>
                    <div
                        class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-gray-100"
                    >
                        <div
                            class="h-full rounded-full bg-blue-500"
                            style="width: 25%"
                        ></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-xs font-medium">
                        <span class="text-gray-700">Sales & Marketing</span>
                        <span class="text-gray-500">32 (22%)</span>
                    </div>
                    <div
                        class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-gray-100"
                    >
                        <div
                            class="h-full rounded-full bg-emerald-500"
                            style="width: 22%"
                        ></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-xs font-medium">
                        <span class="text-gray-700">HR & Finance</span>
                        <span class="text-gray-500">26 (19%)</span>
                    </div>
                    <div
                        class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-gray-100"
                    >
                        <div
                            class="h-full rounded-full bg-amber-500"
                            style="width: 19%"
                        ></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
