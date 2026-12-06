{{-- <x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Add Employee
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Create a new employee record.
            </p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl">

            <div class="rounded-md border border-gray-200 bg-white p-6 shadow-sm">

                <form
                    action="{{ route('employees.store') }}"
                    method="POST"
                    class="space-y-6"
                >
                    @csrf

                    @include('employees._form')

                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6">

                        <a
                            href="{{ route('employees.index') }}"
                            class="flex h-9 items-center rounded-md border border-gray-300 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Cancel
                        </a>

                        <x-primary-button
                            type="submit"
                            class="border-border inline-flex items-center gap-2"
                        >
                            <x-lucide-save class="h-4 w-4" />
                            Create Employee
                        </x-primary-button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout> --}}

<x-app-layout>
    <div class="mx-auto max-w-7xl py-6">
        <div class="border-border rounded border bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800">
                    Add new employee
                </h2>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('employees.index') }}"
                action="{{ route('employees.store') }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @include ("employees._form")
                <div
                    class="border-border flex items-center justify-end gap-3 border-t pt-6"
                >
                    <a
                        href="{{ route('employees.index')}}"
                        class="border-border flex h-8 items-center rounded border px-4 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <x-primary-button
                        type="submit"
                        x-bind:disabled="loading"
                        class="border-border inline-flex items-center gap-2"
                    >
                        <x-spinner size="sm" x-show="loading" />
                        <span
                            x-text="loading ? 'Creating...' : 'Create'"
                        ></span>
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
