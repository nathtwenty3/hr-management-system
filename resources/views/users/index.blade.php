<x-app-layout>
    <div class="space-y-4">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div class="mt-2">
                <h1 class="text-text-main text-lg font-bold">
                    {{ __("Users") }}
                </h1>
            </div>
        </div>

        {{-- Table Card --}}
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
                <div class="p-4 font-medium"><p>{{
                        __(
                            "All users",
                        )
                    }}</p></div>

                <div class="flex items-center">
                    <div
                        class="flex flex-col px-3 py-4 sm:flex-row sm:items-center sm:justify-between"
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
                                        document.querySelector(
                                            'input[name=search]',
                                        ).value.length > 0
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
                                    placeholder="Search users..."
                                    x-on:input="hasValue = $el.value.length > 0"
                                    class="w-full pl-8"
                                />
                                <x-lucide-x
                                    x-show="hasValue"
                                    x-on:click.prevent="
                                        const input = $el
                                            .closest('form')
                                            .querySelector(
                                                'input[name=search]',
                                            );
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
                        <x-dropdown
                            align="right"
                            width="48"
                            class="flex items-center gap-2"
                        >
                            <x-slot name="trigger">
                                <button
                                    class="border-border text-text-muted hover:bg-bg-alt flex h-8 items-center gap-2 rounded border px-3 text-sm"
                                >
                                    <x-lucide-filter class="h-4 w-4" />
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link
                                    href="{{ request()->fullUrlWithQuery(['sort' => 'user_name', 'direction' => 'asc']) }}"
                                    class="flex items-center gap-2 active:bg-bg-alt {{ (request('sort') === 'user_name' && request('direction') === 'asc') || (!request('sort') && !request('direction')) ? 'bg-bg-alt text-text-main' : '' }}"
                                >
                                    <span>Sort: A-Z</span>
                                </x-dropdown-link>
                                <x-dropdown-link
                                    href="{{ request()->fullUrlWithQuery(['sort' => 'user_name', 'direction' => 'desc']) }}"
                                    class="flex items-center gap-2 active:bg-bg-alt {{ request('sort') === 'user_name' && request('direction') === 'desc' ? 'bg-bg-alt text-text-main' : '' }}"
                                >
                                    <span>Sort: Z-A</span>
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>

                        <!-- Add user button -->
                        @can ("create.users")
                            <a
                                href="{{ route('users.create') }}"
                                class="bg-primary hover:bg-primary-hover flex h-8 items-center gap-2 rounded px-4 text-sm text-nowrap text-white focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <x-lucide-user-plus class="h-4 w-4" />
                                Add user
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="border-border m-2 overflow-x-auto rounded border">
                <table class="w-full text-left text-sm text-nowrap">
                    <thead
                        class="border-border bg-bg-alt text-text-muted border-b"
                    >
                        <tr>
                            <th class="px-6">#</th>
                            <th class="px-6">Name</th>
                            <th class="px-6">Email</th>
                            <th class="px-6">Roles</th>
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

                        @forelse ($users as $user)
                            <tr x-show="!loading">
                                <td class="px-6 odd:bg-white even:bg-gray-50">
                                    {{
                                        $users->firstItem() +
                                            $loop->index
                                    }}
                                </td>
                                <td class="px-6 font-medium text-gray-900">
                                    {{ $user->name }}
                                </td>
                                <td class="text-text-muted px-6">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6">
                                    {{
                                        $user->roles
                                            ->pluck("name")
                                            ->join(" / ")
                                    }}
                                </td>
                                <td class="px-6">
                                    {{
                                        $user->created_at->format(
                                            "Y-m-d",
                                        )
                                    }}
                                </td>
                                <td class="px-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        @can ("edit.users")
                                            <button
                                                class="hover:bg-bg-alt rounded p-2 text-gray-500"
                                                onclick="window.location.href='{{ route('users.edit', $user) }}'"
                                            >
                                                <x-lucide-edit-2
                                                    class="h-4 w-4"
                                                />
                                            </button>
                                        @endcan

                                        @can ("delete.users")
                                            <button
                                                x-data
                                                class="hover:bg-bg-alt gap-2 rounded p-2 text-red-500"
                                                x-on:click="
                                                    $dispatch('delete-confirm', {                                                    
                                                        name: 'delete-user',
                                                        action: '{{ route('users.destroy', $user) }}',
                                                        itemName: '{{ $user->user_name }}'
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
                                    <span>No users found.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$users" />
        </div>
    </div>
</x-app-layout>

<x-confirm-delete-modal
    name="delete-user"
    title="Delete Position"
    description="Are you sure you want to delete this user?"
    maxWidth="md"
/>
