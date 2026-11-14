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

                <div>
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
                        name="status"
                        value="1"
                        :checked="old('status', $department->status)"
                    >
                        Active
                    </x-toggle>
                </div>

                <div
                    class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6"
                >
                    <a
                        href="{{ route('departments.index') }}"
                        class="flex h-8 items-center rounded-md border border-gray-300 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                    <x-primary-button
                        type="submit"
                        x-bind:disabled="loading"
                        class="inline-flex items-center gap-2"
                    >
                        <x-lucide-save class="h-4 w-4" x-show="!loading" />
                        <x-spinner
                            size="sm"
                            color="white"
                            x-show="loading"
                            style="display: none"
                        />
                        <span
                            x-text="loading ? 'Updating...' : 'Update'"
                        ></span>
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
