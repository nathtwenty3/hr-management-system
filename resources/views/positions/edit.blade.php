<x-app-layout>
    <div class="mx-auto max-w-6xl py-6">
        <div class="rounded-md border border-border bg-white p-6 shadow-sm">
            <div class="mb-4">
                <h2 class="text-xl font-semibold text-gray-800">
                    Edit Position
                </h2>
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
                    class="flex items-center justify-end gap-3 border-t border-border pt-6"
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
