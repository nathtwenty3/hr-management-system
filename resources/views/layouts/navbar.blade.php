<header class="border-border bg-bg sticky top-0 z-30 h-12 border-b">
    <div
        class="flex h-full items-center justify-between px-4 sm:px-6 lg:pr-8 lg:pl-3"
    >
        {{-- Left --}}
        <div class="flex items-center gap-3">
            <button
                class="hover:bg-bg-alt hidden rounded-lg p-2 text-gray-500 lg:block"
                :class="sidebarOpen ? 'ml-auto' : 'mx-auto'"
                type="button"
                x-on:click="toggleSidebar()"
            >
                <!-- Dynamically change icon direction depending on state -->
                <template x-if="sidebarOpen">
                    <x-lucide-panel-left-close
                        id="admin-sidebar-close"
                        class="h-4 w-4"
                    />
                </template>
                <template x-if="!sidebarOpen">
                    <x-lucide-panel-left-open
                        id="admin-sidebar-open"
                        class="h-4 w-4"
                    />
                </template>
            </button>

            {{-- <x-breadcrumb /> --}}
        </div>

        {{-- Right --}}
        <div class="flex items-center gap-4">
            {{-- <div
                class="flex items-center gap-4"
                x-data="{ isFullscreen: false }"
                x-on:fullscreenchange.window="
                    isFullscreen = !!document.fullscreenElement
                "
            >
                <button
                    type="button"
                    x-on:click="
                        if (!document.fullscreenElement) {
                            document.documentElement.requestFullscreen();
                        } else {
                            document.exitFullscreen();
                        }
                    "
                    class="text-text-muted hover:text-text-main rounded p-2 hover:bg-gray-100"
                >
                    <x-lucide-minimize
                        x-show="isFullscreen"
                        class="h-4 w-4"
                        style="display: none"
                    />
                    <x-lucide-expand x-show="!isFullscreen" class="h-4 w-4" />
                </button>
            </div> --}}

            {{-- User avatar --}}
            <x-dropdown align="right" width="64">
                <x-slot name="trigger">
                    <div
                        class="border-border flex cursor-pointer items-center gap-3 border-l pl-4"
                    >
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-green-100"
                        >
                            <span class="text-sm font-semibold text-green-700">
                                {{
                                    strtoupper(
                                        substr(auth()->user()?->name ?? "", 0, 1),
                                    )
                                }}
                            </span>
                        </div>

                        <div class="hidden sm:block">
                            <p class="text-sm font-semibold text-gray-800">
                                {{
                                    ucfirst(
                                        strtolower(auth()->user()?->name ?? ""),
                                    )
                                }}
                            </p>
                            <span class="text-sm text-gray-500">
                                {{
                                    auth()
                                        ->user()
                                        ?->roles->pluck("name")
                                        ->join(", ") ?? "No roles"
                                }}
                            </span>
                        </div>
                        <x-lucide-chevron-down class="h-4 w-4 text-gray-400" />
                    </div>
                </x-slot>

                {{-- dropdown content --}}
                <x-slot name="content">
                    <x-dropdown-link>
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-green-100"
                            >
                                <span
                                    class="text-sm font-semibold text-green-700"
                                >
                                    {{
                                        strtoupper(
                                            substr(auth()->user()->name, 0, 1),
                                        )
                                    }}
                                </span>
                            </div>

                            <div class="hidden sm:block">
                                <p class="text-text-muted text-sm">
                                    {{
                                        Auth::user()
                                            ->email
                                    }}
                                </p>
                            </div>
                        </div>
                    </x-dropdown-link>
                    {{-- <x-dropdown-link>
                        <div class="flex items-center gap-2">
                            <x-lucide-user class="h-4 w-4" />
                            <span>Profile</span>
                        </div>
                    </x-dropdown-link> --}}
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</header>
