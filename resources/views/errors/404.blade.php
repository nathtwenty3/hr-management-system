<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Page Not Found - 404</title>
    <!-- Include your Tailwind setup (Vite or CDN) -->
    @vite (['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg-alt antialiased">
    <div
        class="flex min-h-screen flex-col items-center justify-center px-4 text-center"
    >
        <!-- Error Heading -->
        <h2 class="text-8xl font-semibold tracking-tight text-primary sm:text-8xl">404</h2>
        <p class="mt-2 text-xl font-semibold text-gray-600">Page Not Found</p>

        <!-- Description -->
        <p class="mt-4 max-w-md text-sm text-gray-500">Sorry, we couldn’t find the page you’re looking for. It might have been moved, deleted, or never existed.</p>

        <!-- Navigation Action Buttons -->
        <div class="mt-8 flex gap-4">
            <a
                href="{{ url()->previous() }}"
                class="flex items-center gap-2 rounded border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700transition hover:bg-gray-50"
            >
                <x-lucide-arrow-left class="h-4 w-4" />
                Go Back
            </a>

            <a
                href="/"
                class="flex items-center gap-2 rounded bg-primary px-4 py-2 text-sm font-medium text-white transition hover:bg-primary-hover"
            >
                Back to Home
            </a>
        </div>
    </div>
</body>
</html>
