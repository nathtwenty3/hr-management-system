<x-app-layout>
    <div class="mx-auto max-w-7xl px-8 py-6">
        <div class="border-border rounded border bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800">
                    Add Permission
                </h2>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('permissions.index') }}"
                action="{{ route('permissions.store') }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @include ("permissions._form")
                <div
                    class="border-border flex items-center gap-3 border-t pt-6"
                >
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
                    <a
                        href="{{ route('permissions.index')}}"
                        class="border-border flex h-8 items-center rounded border px-4 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
