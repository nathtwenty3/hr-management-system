<x-app-layout>
    <div class="mx-auto max-w-7xl py-6">
        <div class="rounded-md border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800">
                    Add Department
                </h2>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('departments.index') }}"
                action="{{ route('departments.store') }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @include ("departments._form")
                <div
                    class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6"
                >
                    <a
                        href="{{ route('departments.index')}}"
                        class="flex h-8 items-center rounded-md border border-gray-300 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50"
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

{{-- <x-modal
    name="create-department"
    :show="$errors->any() && !old('_method')"
    maxWidth="lg"
>
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Create Department</h2>

    @include('departments._form', [
        'department' => null,
        'action'     => route('departments.store'),
        'method'     => 'POST',
    ])
</x-modal> --}}
