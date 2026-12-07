<x-app-layout>
    <div class="mx-auto max-w-3xl">
        <a
            href="{{ route('positions.index')}}"
            class="text-text-muted hover:text-text-main mb-3 flex h-8 max-w-fit items-center pr-3 text-sm font-medium"
        >
            <x-lucide-arrow-left class="mr-2 h-4 w-4" />
            Back
        </a>
        <div class="border-border bg-bg rounded border p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800">
                    Add Position
                </h2>
                <p class="mt-1 text-sm text-gray-500">Create a new position by filling out the form below.</p>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('positions.index') }}"
                action="{{ route('positions.store') }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @include ("positions._form")
                <div
                    class="border-border flex items-center justify-end gap-3 border-t pt-6"
                >
                    <a
                        href="{{ route('positions.index')}}"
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
