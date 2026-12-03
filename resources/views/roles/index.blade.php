<x-app-layout>
    <div class="space-y-4">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div class="mt-2">
                <h1 class="text-text-main text-lg font-bold">
                    {{ __("Roles") }}
                </h1>
            </div>
        </div>

        <div
            x-data="{ loading: true }"
            x-init="
                loading = true;
                window.addEventListener('load', () => (loading = false));
                window.addEventListener('beforeunload', () => (loading = true));
            "
            x-cloak
            class="border-border overflow-hidden rounded border bg-white shadow-xs"
        >
            <div class="flex justify-between">
                <div
                    class="flex flex-col gap-3 px-3 py-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    @if (request("sort"))
                        <input
                            type="hidden"
                            name="sort"
                            value="{{ request('sort') }}"
                        />
                    @endif
                    @if (request("direction"))
                        <input
                            type="hidden"
                            name="direction"
                            value="{{ request('direction') }}"
                        />
                    @endif

                    <form
                        method="GET"
                        action="{{ url()->current() }}"
                        x-ref="searchForm"
                        x-on:submit="loading = true"
                        class="flex items-center gap-2"
                    >
                        <div
                            class="relative"
                            x-data="{
                                hasValue: @js(request()->filled('search')),
                                hasSubmitted: @js(request()->filled('search')),
                            }"
                            x-init="
                                hasValue =
                                    document.querySelector('input[name=search]')
                                        .value.length > 0
                            "
                        >
                            <span
                                class="absolute inset-y-0 left-0 flex cursor-pointer items-center pl-2 text-gray-400"
                            >
                                <button
                                    type="submit"
                                    class="focus:outline-none"
                                >
                                    <x-lucide-search class="h-4 w-4" />
                                </button>
                            </span>
                            <x-text-input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search roles..."
                                x-on:input="hasValue = $el.value.length > 0"
                                class="w-full pl-8"
                            />
                            <x-lucide-x
                                x-show="hasValue"
                                x-on:click.prevent="
                                    const input = $el
                                        .closest('form')
                                        .querySelector('input[name=search]');
                                    input.value = '';
                                    hasValue = false;
                                    if (hasSubmitted) {
                                        const url = new URL(
                                            window.location.href,
                                        );
                                        url.searchParams.delete('search');
                                        url.searchParams.delete('page');
                                        window.location.href =
                                            url.pathname + url.search;
                                    }
                                "
                                class="text-text-muted hover:text-text-main absolute top-1/2 right-2 h-4 w-4 -translate-y-1/2 cursor-pointer"
                            />
                        </div>
                    </form>
                </div>

                <div class="flex items-center justify-end gap-2 px-3 py-4">
                    @can ("create.roles")
                        <a
                            href="{{ route('roles.create') }}"
                            class="bg-primary hover:bg-primary-hover flex h-8 items-center gap-2 rounded px-4 text-sm text-nowrap text-white focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <x-lucide-plus class="h-4 w-4" />
                            Create
                        </a>
                    @endcan
                </div>
            </div>

            <div class="border-border m-2 overflow-x-auto rounded border">
                <table class="w-full text-left text-sm">
                    <thead
                        class="border-border bg-bg-alt text-text-muted border-b"
                    >
                        <tr>
                            <th class="px-6">#</th>
                            <th class="px-6">Role</th>
                            <th class="px-6">Guard</th>
                            <th class="px-6">Permission</th>
                            <th class="px-6">Created</th>
                            <th class="px-6 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-border relative divide-y">
                        <tr x-show="loading">
                            <td colspan="6" class="text-center">
                                <div
                                    class="flex flex-col items-center justify-center gap-2"
                                >
                                    <x-spinner size="md" color="text-primary" />
                                </div>
                            </td>
                        </tr>

                        @forelse ($roles as $role)
                            <tr x-show="!loading">
                                <td class="px-6 odd:bg-white even:bg-gray-50">
                                    {{
                                        $roles->firstItem() +
                                            $loop->index
                                    }}
                                </td>
                                <td class="px-6 font-medium text-gray-900">
                                    {{ $role->name }}
                                </td>
                                <td class="text-text-muted px-6">
                                    {{ $role->guard_name }}
                                </td>
                                {{-- <td class="text-text-muted px-6 max-w-xs withe">
                                    {{
                                        $role->permissions
                                            ->pluck("name")
                                            ->implode(", ")
                                    }} --}}
                                </td>
                                <td class="text-text-muted px-6">
                                    <span
                                        class="rounded bg-blue-50 px-2.5 py-1 text-xs font-medium {{ $role->name === "super-admin" ? "text-green-500 bg-green-100" : "text-blue-700" }}"
                                    >
                                        {{
                                            strtolower($role->name) === "super-admin"
                                                ? "Super Admin"
                                                : $role->permissions->count()
                                        }}
                                    </span>
                                </td>
                                <td class="text-text-muted px-6">
                                    {{
                                        $role->created_at->format(
                                            "d M, Y",
                                        )
                                    }}
                                </td>
                                <td class="px-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        @can ("edit.roles")
                                            <button
                                                class="hover:bg-bg-alt rounded p-2 text-gray-500"
                                                onclick="window.location.href='{{ route('roles.edit', $role) }}'"
                                            >
                                                <x-lucide-edit-2
                                                    class="h-4 w-4"
                                                />
                                            </button>
                                        @endcan
                                        @can ("delete.roles")
                                            <button
                                                x-data
                                                class="hover:bg-bg-alt gap-2 rounded p-2 text-red-500"
                                                x-on:click="
                                                    $dispatch('confirm-modal', {                                                    
                                                        name: 'delete-role',
                                                        action: '{{ route('roles.destroy', $role) }}',
                                                        itemName: '{{ $role->name }}'
                                                    });
                                                "
                                            >
                                                <x-lucide-trash
                                                    class="h-4 w-4"
                                                />
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr x-show="!loading">
                                <td
                                    colspan="6"
                                    class="py-4! text-center text-gray-500"
                                >
                                    <span>No roles found.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$roles" />
        </div>
    </div>
</x-app-layout>

<x-confirm-modal
    name="delete-role"
    title="Delete Role"
    description="Are you sure you want to delete this role?"
    maxWidth="md"
    method="DELETE"
    confirmText="Delete"
    confirmColor="red"
/>
