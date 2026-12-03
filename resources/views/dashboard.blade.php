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
                This only ui not working</h1>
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
        <div class="border-border bg-bg rounded-xl border p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Total Employees</p>
                <div class="rounded-lg bg-indigo-50 p-2 text-indigo-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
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
        <div class="border-border bg-bg rounded-xl border p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Present Today</p>
                <div class="rounded-lg bg-emerald-50 p-2 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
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
        <div class="border-border bg-bg rounded-xl border p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Departments</p>
                <div class="rounded-lg bg-blue-50 p-2 text-blue-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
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
        <div class="border-border bg-bg rounded-xl border p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Pending Leave</p>
                <div class="rounded-lg bg-amber-50 p-2 text-amber-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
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
        {{-- Left Column (2/3 width): Attendance & Recent Employees --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Weekly Attendance Overview (Pure CSS Bar Chart) --}}
            <div class="border-border bg-bg rounded-xl border p-6 shadow-xs">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">
                            Weekly Attendance Overview
                        </h2>
                        <p class="text-xs text-gray-500">On-site vs. Remote check-ins this week</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs">
                        <span class="flex items-center gap-1.5 text-gray-600">
                            <span
                                class="h-2.5 w-2.5 rounded-full bg-primary"
                            ></span>
                            On-site
                        </span>
                        <span class="flex items-center gap-1.5 text-gray-600">
                            <span
                                class="h-2.5 w-2.5 rounded-full bg-indigo-200"
                            ></span>
                            Remote
                        </span>
                    </div>
                </div>

                {{-- Simple Visual Bar Chart --}}
                <div
                    class="mt-6 grid grid-cols-5 items-end gap-4 pt-4 text-center"
                >
                    @php
                        $days = [
                            ["day" => "Mon", "onsite" => "75%", "remote" => "18%"],
                            ["day" => "Tue", "onsite" => "80%", "remote" => "15%"],
                            ["day" => "Wed", "onsite" => "70%", "remote" => "22%"],
                            ["day" => "Thu", "onsite" => "78%", "remote" => "16%"],
                            ["day" => "Fri", "onsite" => "60%", "remote" => "30%"],
                        ];
                    @endphp

                    @foreach ($days as $item)
                        <div class="flex flex-col items-center">
                            <div
                                class="flex h-36 w-full max-w-[44px] flex-col justify-end overflow-hidden rounded-t-md bg-gray-100"
                            >
                                <div
                                    class="w-full bg-indigo-200 transition-all"
                                    style="height: {{ $item['remote'] }}"
                                ></div>
                                <div
                                    class="w-full bg-primary transition-all"
                                    style="height: {{ $item['onsite'] }}"
                                ></div>
                            </div>
                            <span
                                class="mt-2 text-xs font-medium text-gray-600"
                                >{{ $item["day"] }}</span
                            >
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Recent Employees Table --}}
            <div
                class="border-border bg-bg overflow-hidden rounded-xl border shadow-xs"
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
                                <th class="px-6 py-3 text-right font-medium">
                                    Check-in
                                </th>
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
                                <td
                                    class="px-6 py-3.5 text-right text-gray-500"
                                >
                                    08:42 AM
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
                                <td
                                    class="px-6 py-3.5 text-right text-gray-500"
                                >
                                    09:00 AM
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
                                <td
                                    class="px-6 py-3.5 text-right text-gray-400"
                                >
                                    —
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Column (1/3 width): Pending Leave Requests & Department Breakdown --}}
        <div class="space-y-6">
            {{-- Pending Leave Approvals --}}
            <div class="border-border bg-bg rounded-xl border p-6 shadow-xs">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-gray-900">
                        Leave Requests
                    </h2>
                    <span
                        class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800"
                        >2 Pending</span
                    >
                </div>

                <div class="mt-4 space-y-4">
                    {{-- Request Item 1 --}}
                    <div class="border-border rounded-lg border p-3.5">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Bopha Keo</p>
                                <p class="text-xs text-gray-500">Annual Leave • 3 Days</p>
                            </div>
                            <span class="text-xs text-gray-400">Dec 2–4</span>
                        </div>
                        <div class="mt-3 flex gap-2">
                            <button
                                type="button"
                                class="flex-1 rounded-md bg-primary px-2.5 py-1.5 text-xs font-medium text-white hover:bg-indigo-700"
                            >
                                Approve
                            </button>
                            <button
                                type="button"
                                class="border-border bg-bg flex-1 rounded-md border px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50"
                            >
                                Decline
                            </button>
                        </div>
                    </div>

                    {{-- Request Item 2 --}}
                    <div class="border-border rounded-lg border p-3.5">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Rithy Meas</p>
                                <p class="text-xs text-gray-500">Sick Leave • 1 Day</p>
                            </div>
                            <span class="text-xs text-gray-400">Today</span>
                        </div>
                        <div class="mt-3 flex gap-2">
                            <button
                                type="button"
                                class="flex-1 rounded-md bg-primary px-2.5 py-1.5 text-xs font-medium text-white hover:bg-indigo-700"
                            >
                                Approve
                            </button>
                            <button
                                type="button"
                                class="border-border bg-bg flex-1 rounded-md border px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50"
                            >
                                Decline
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Headcount by Department --}}
            <div class="border-border bg-bg rounded-xl border p-6 shadow-xs">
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
                                class="h-full rounded-full bg-primary"
                                style="width: 34%"
                            ></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-medium">
                            <span class="text-gray-700"
                                >Operations & Support</span
                            >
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
    </div>
</x-app-layout>
