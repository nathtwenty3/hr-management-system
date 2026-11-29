{{-- <x-app-layout>
    <div class="mx-auto max-w-7xl">
        <a
            href="{{ route('roles.index')}}"
            class="flex max-w-fit h-8 pr-3 mb-3 items-center text-sm font-medium text-text-muted hover:text-text-main"
        >
            <x-lucide-arrow-left class="mr-2 h-4 w-4" />
            Back
        </a>
        <div class="border-border rounded border bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800">Create Role</h2>
                <p class="mt-1 text-sm text-gray-500">Create a new role and assign permissions.</p>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('roles.index') }}"
                action="{{ route('roles.store') }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @include ("roles._form")
                <div
                    class="border-border justify-end flex items-center gap-3 border-t pt-6"
                >
                    <a
                        href="{{ route('roles.index')}}"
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
</x-app-layout> --}}


<x-app-layout>
    <div class="mx-auto max-w-7xl">
        <a
            href="{{ route('roles.index')}}"
            class="flex max-w-fit h-8 pr-3 mb-3 items-center text-sm font-medium text-text-muted hover:text-text-main"
        >
            <x-lucide-arrow-left class="mr-2 h-4 w-4" />
            Back
        </a>
        <div class="border-border rounded border bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800">Create Role</h2>
                <p class="mt-1 text-sm text-gray-500">Create a new role and assign permissions.</p>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('roles.index') }}"
                action="{{ route('roles.store') }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @include ("roles._form")
                <div
                    class="border-border justify-end flex items-center gap-3 border-t pt-6"
                >
                    <a
                        href="{{ route('roles.index')}}"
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
