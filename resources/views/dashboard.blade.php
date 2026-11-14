<x-app-layout>
    <x-slot name="title">
        {{ __('Departments') }}
    </x-slot>

    {{-- Page Header --}}
    <div class="mt-4">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">Overview of your HR system.</p>
    </div>

    {{-- Statistics --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded border border-border bg-bg p-5">
            <p class="text-sm text-gray-500">Total Employees</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">0</p>
        </div>

        <div class="rounded border border-border bg-bg p-5">
            <p class="text-sm text-gray-500">Departments</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">0</p>
        </div>

        <div class="rounded border border-border bg-bg p-5">
            <p class="text-sm text-gray-500">Present Today</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">0</p>
        </div>

        <div class="rounded border border-border bg-bg p-5">
            <p class="text-sm text-gray-500">Pending Leave</p>

            <p class="mt-2 text-3xl font-bold text-gray-900">0</p>
        </div>
    </div>
</x-app-layout>
