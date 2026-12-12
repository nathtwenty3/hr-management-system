<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>
        {{
            config(
                "app.name",
            )
        }}
    </title>

    <!-- Scripts -->
    @vite (["resources/css/app.css", "resources/js/app.js"])

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"
    />
</head>
<body class="font-sans antialiased">
    <div
        x-data="{
            sidebarOpen: localStorage.getItem('sidebar_state') !== 'collapsed',
            toggleSidebar() {
                this.sidebarOpen = !this.sidebarOpen;
                localStorage.setItem(
                    'sidebar_state',
                    this.sidebarOpen ? 'expanded' : 'collapsed',
                );
            },
        }"
        x-cloak
        class="bg-bg-alt min-h-screen"
    >
        <x-alert  />

        @include ("layouts.sidebar")

        <div
            class="transition-all duration-200"
            :class="sidebarOpen ? 'lg:pl-64' : 'lg:pl-16'"
        >
            @include ("layouts.navbar")
            <main class="p-4 sm:p-6 lg:p-4">{{ $slot }}</main>
        </div>
    </div>

    <script>
        window.addEventListener("pageshow", function (event) {
            const form = document.querySelector("[data-resource-form]");
            const navigation = performance.getEntriesByType("navigation")[0];

            const cameFromBrowserBack =
                event.persisted || navigation?.type === "back_forward";

            if (cameFromBrowserBack && form?.dataset.indexUrl) {
                window.location.replace(form.dataset.indexUrl);
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</body>
</html>
