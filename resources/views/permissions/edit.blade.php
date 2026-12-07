<x-app-layout>
    <div class="mx-auto max-w-5xl">
        <a
            href="{{ route('roles.index')}}"
            class="text-text-muted hover:text-text-main mb-3 flex h-8 max-w-fit items-center pr-3 text-sm font-medium"
        >
            <x-lucide-arrow-left class="mr-2 h-4 w-4" />
            Back
        </a>
        <div class="border-border bg-bg rounded border p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-text-main text-lg font-semibold">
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
                    class="border-border flex items-center justify-start gap-3 border-t pt-6"
                >
                    <x-primary-button
                        type="submit"
                        x-bind:disabled="loading"
                        class="border-border inline-flex items-center gap-2"
                    >
                        <x-spinner size="sm" x-show="loading" />
                        <span
                            x-text="loading ? 'Updating...' : 'Update'"
                        ></span> </x-primary-button
                    ><a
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
