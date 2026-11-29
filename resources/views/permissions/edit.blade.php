<x-app-layout>
    <div class="mx-auto max-w-5xl py-6">
        <div class="rounded border border-border bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800">
                    Edit Permission
                </h2>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('permissions.index') }}"
                action="{{ route('permissions.update', $permission) }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @method ("PUT")
                @include ("permissions._form")
                <div
                    class="flex items-center justify-end gap-3 border-t border-border pt-6"
                >
                    <a
                        href="{{ route('permissions.index')}}"
                        class="flex h-8 items-center rounded border border-border px-4 text-sm font-medium text-gray-700 hover:bg-gray-50"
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
