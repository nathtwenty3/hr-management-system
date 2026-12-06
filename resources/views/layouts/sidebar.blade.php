<aside
    class="border-border bg-bg fixed inset-y-0 left-0 z-40 hidden flex-col border-r transition-all duration-200 lg:flex"
    :class="sidebarOpen ? 'w-64' : 'w-16'"
>
    {{-- Logo --}}
    <div
        class="border-border flex h-12 items-center overflow-hidden border-b px-3"
    >
        <a class="flex shrink-0 items-center gap-3">
            <div
                :class="sidebarOpen ? 'hidden' : 'flex'"
                x-transition:enter.scale.100
                class="bg-primary flex h-9 w-9 shrink-0 items-center justify-center rounded"
            >
                <span class="text-sm font-bold text-white">HR</span>
            </div>
            <div class="shrink-0">
                <img
                    src="{{ asset('logo.webp') }}"
                    alt="Logo"
                    :class="sidebarOpen ? 'flex' : 'hidden'"
                    x-transition:enter.scale.100
                    class="h-6 w-auto object-contain"
                />
            </div>

            <div
                x-show="sidebarOpen"
                x-transition.opacity.duration.200
                class="whitespace-nowrap"
            >
                <h1 class="text-text-main text-sm font-bold">HR System</h1>
                <p class="text-text-muted text-xs">Management</p>
            </div>
        </a>
    </div>

    {{-- Navigation --}}
    <nav
        class="flex-1 scrollbar-thin space-y-1 px-3 py-5"
        {{-- :class="sidebarOpen ? 'overflow-y-auto ' : 'overflow-hidden'" --}}
    >
        @foreach (config("sidebar") as $item)
            @if (isset($item["children"]))
                @canany ($item["permission"])
                    <x-nav-item-dropdown
                        :route="$item['route']"
                        :activeRoute="$item['activeRoute']"
                        :icon="$item['icon']"
                        :label="$item['label']"
                    >
                        @foreach ($item["children"] as $child)
                            @can ($child["permission"])
                                <x-nav-item
                                    :route="$child['route']"
                                    :activeRoute="$child['activeRoute']"
                                    :icon="$child['icon']"
                                    :label="$child['label']"
                                />
                            @endcan
                        @endforeach
                    </x-nav-item-dropdown>
                @endcanany
            @else
                @can ($item["permission"])
                    <x-nav-item
                        :route="$item['route']"
                        :activeRoute="$item['activeRoute']"
                        :icon="$item['icon']"
                        :label="$item['label']"
                    />
                @endcan
            @endif
        @endforeach

        {{-- @can ("view.dashboard")
            <x-nav-item
                route="dashboards"
                activeRoute="dashboards"
                icon="layout-dashboard"
                label="Dashboard"
            />
        @endcan

        @can ("view.employees")
            <x-nav-item
                route="employees.index"
                activeRoute="employees.*"
                icon="users"
                label="Employees"
            />
        @endcan

        <span
            x-show="sidebarOpen"
            x-transition.opacity
            x-transition.duration.200
            class="text-text-muted block px-3 pt-3 pb-2 text-xs font-semibold tracking-wider uppercase"
            >Management</span
        >

        @can ("view.departments")
            <x-nav-item
                route="departments.index"
                activeRoute="departments.*"
                icon="building-2"
                label="Departments"
            />
        @endcan

        @can ("view.positions")
            <x-nav-item
                route="positions.index"
                activeRoute="positions.*"
                icon="briefcase-business"
                label="Positions"
            />
        @endcan

        @can ("view.users")
            <x-nav-item
                route="users.index"
                activeRoute="users.*"
                icon="users"
                label="Users"
            />
        @endcan

        @can ("view.roles")
            <x-nav-item
                route="roles.index"
                activeRoute="roles.*"
                icon="user-shield"
                label="Roles"
            />
        @endcan

        @can ("view.permissions")
            <x-nav-item
                route="permissions.index"
                activeRoute="permissions.*"
                icon="key-round"
                label="Permissions"
            />
        @endcan

        <x-nav-item-dropdown
            route="leave-requests.index"
            activeRoute="leave-requests.*"
            icon="file-chart-column"
            label="Reports"
        >
            <x-nav-item
                route="reports.index"
                icon="file-chart-column"
                label="Reports"
            />
        </x-nav-item-dropdown> --}}
    </nav>

    {{-- Logout --}}
    <div class="border-border border-t p-3">
        <div class="group relative inline-block w-full">
            <x-tooltip
                class="w-full"
                content="Logout"
                showWhen="!sidebarOpen"
                position="right"
            >
                <button
                    type="button"
                    x-on:click="$dispatch('confirm-modal', {
                        name: 'logout-confirm',
                        action: '{{ route('logout') }}',
                    })"
                    class="flex h-9 w-full items-center gap-3 rounded-sm px-3 text-sm font-medium text-red-600 transition hover:bg-red-50"
                >
                    <div class="shrink-0">
                        <x-lucide-log-out class="h-4 w-4" />
                    </div>
                    <span
                        x-show="sidebarOpen"
                        x-transition.opacity.duration.200
                        class="whitespace-nowrap"
                        >Logout</span
                    >
                </button>
            </x-tooltip>
        </div>
    </div>
</aside>

<x-confirm-modal
    name="logout-confirm"
    title="Logout"
    message="Are you sure you want to logout from your account?"
    :maxWidth="'md'"
    method="POST"
    confirmText="Logout"
    confirmColor="red"
/>

{{-- <x-modal name="logout-confirm" :maxWidth="'md'" focusable>
    <div class="px-2">
        <div class="flex items-start gap-4">
            <div class="flex-1">
                <h2 class="text-text-main text-lg font-semibold">Logout</h2>
                <p class="text-text-muted mt-1 text-sm">Are you sure you want to logout from your account?</p>
            </div>
        </div>
        <div class="mt-6 flex justify-end gap-3">
            <button
                type="button"
                x-on:click="$dispatch('close-modal', 'logout-confirm')"
                class="border-border bg-bg-alt text-text-main rounded border px-4 py-1.5 text-sm transition hover:bg-gray-200"
            >
                Cancel
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded bg-red-600 px-4 py-1.5 text-sm text-white transition hover:bg-red-700"
                >
                    Logout
                </button>
            </form>
        </div>
    </div>
</x-modal> --}}
