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
                <h2 class="text-text-main text-lg font-semibold">
                    Edit Position
                </h2>
                <p class="mt-1 text-sm text-gray-500">Update the position information</p>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('positions.index') }}"
                action="{{ route('positions.update', $position) }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @method ("PUT")
                @include ("positions._form")

                <div
                    class="border-border flex items-center justify-end gap-3 border-t pt-6"
                >
                    <a
                        href="{{ route('positions.index') }}"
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
