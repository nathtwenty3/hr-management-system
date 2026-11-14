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
                class="bg-primary flex h-9 w-9 shrink-0 items-center justify-center rounded"
            >
                <span class="text-sm font-bold text-white">HR</span>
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
        <x-nav-item
            route="dashboard"
            activeRoute="dashboard"
            icon="layout-dashboard"
            label="Dashboard"
        />

        <x-nav-item route="employees.index" icon="users" label="Employees" />

        {{-- <span
            x-show="sidebarOpen"
            x-transition.opacity
            x-transition.duration.200
            class="text-text-muted block px-3 pt-3 pb-2 text-xs font-semibold tracking-wider uppercase"
            >Management</span
        > --}}

        <x-nav-item
            route="departments.index"
            activeRoute="departments.*"
            icon="building-2"
            label="Departments"
        />

        <x-nav-item-dropdown
            route="leave-requests.index"
            activeRoute="leave-requests.*"
            icon="calendar-off"
            label="Leave Requests"
        >
            <x-nav-item
                route="users.index"
                activeRoute="users.*"
                icon="dot"
                label="Subitem 1"
            />
            <x-nav-item
                route="users.index"
                activeRoute="users.*"
                icon="dot"
                label="Subitem 2"
            />
        </x-nav-item-dropdown>

        <x-nav-item
            route="positions.index"
            activeRoute="positions.*"
            icon="briefcase-business"
            label="Positions"
        />

        {{-- <x-nav-item
            route="leave-requests.index"
            activeRoute="leave-requests.*"
            icon="calendar-off"
            label="Leave Requests"
        /> --}}

        {{-- <x-nav-item
            route="reports.index"
            activeRoute="reports.*"
            icon="file-chart-column"
            label="Reports"
        /> --}}

        <x-nav-item route="settings" icon="settings" label="Settings" />
    </nav>

    {{-- Logout --}}
    <div class="border-border border-t p-3">
        <div class="group relative inline-block w-full">
            {{-- <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-tooltip
                    class="w-full"
                    content="Logout"
                    showWhen="!sidebarOpen"
                    position="right"
                >
                    <button
                        type="submit"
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
            </form> --}}
            <x-tooltip
                class="w-full"
                content="Logout"
                showWhen="!sidebarOpen"
                position="right"
            >
                <button
                    type="button"
                    x-on:click="$dispatch('open-modal', 'logout-confirm')"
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

<x-modal name="logout-confirm" :maxWidth="'md'" focusable>
    <div class="px-2">
        {{-- Content --}}
        <div class="flex items-start gap-4">
            <div class="flex-1">
                <h2 class="text-text-main text-lg font-semibold">Logout</h2>
                <p class="text-text-muted mt-1 text-sm">Are you sure you want to logout from your account?</p>
            </div>
        </div>
        {{-- Actions --}}
        <div class="mt-6 flex justify-end gap-3">
            {{-- Cancel --}}
            <button
                type="button"
                x-on:click="$dispatch('close-modal', 'logout-confirm')"
                class="border-border bg-bg-alt text-text-main rounded border px-4 py-1.5 text-sm transition hover:bg-gray-200"
            >
                Cancel
            </button>
            {{-- Logout --}}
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
</x-modal>
