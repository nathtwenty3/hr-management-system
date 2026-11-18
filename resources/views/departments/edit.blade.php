<x-app-layout>
    <div class="mx-auto max-w-6xl py-6">
        <div class="rounded-md border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-4">
                <h2 class="text-xl font-semibold text-gray-800">
                    Edit Department
                </h2>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('departments.index') }}"
                action="{{ route('departments.update', $department) }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @method ("PUT")
                @include ("departments._form")

                {{-- <div>
                    <label
                        for="department_name"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Department Name
                    </label>
                    <x-text-input
                        type="text"
                        id="department_name"
                        name="department_name"
                        value="{{ old('department_name', $department->department_name) }}"
                        placeholder="e.g. Human Resources"
                        class="w-xl"
                    />
                    @error ("department_name")
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label
                        for="description"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Description
                    </label>
                    <x-textarea-input
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Department description..."
                        class="w-full"
                        >{{
                            old(
                                "description",
                                $department->description,
                            )
                        }}</x-textarea-input
                    >
                    @error ("description")
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <x-toggle
                        id="status"
                        name="is_active"
                        value="1"
                        :checked="old('is_active', $department->is_active)"
                    >
                        Active
                    </x-toggle>
                </div> --}}

                <div
                    class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6"
                >
                    <a
                        href="{{ route('departments.index') }}"
                        class="flex h-8 items-center rounded border border-gray-300 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50"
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
                            x-text="loading ? 'Updating...' : 'Update'"
                        ></span>
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
