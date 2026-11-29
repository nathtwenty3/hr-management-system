<x-app-layout>
    <div class="mx-auto max-w-5xl py-6">
        <div class="rounded border border-border bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800">
                    Create User
                </h2>
            </div>

            <form
                data-resource-form
                data-index-url="{{ route('users.index') }}"
                action="{{ route('users.store') }}"
                method="POST"
                class="space-y-6"
                x-data="{ loading: false }"
                x-on:submit="loading = true"
            >
                @csrf
                @include ("users._form")

                {{-- Button --}}
                <div
                    class="flex items-center justify-start gap-3 border-t border-border pt-6"
                >
                    <a
                        href="{{ route('users.index')}}"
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
                            x-text="loading ? 'Creating...' : 'Create'"
                        ></span>
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
