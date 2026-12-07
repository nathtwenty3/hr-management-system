<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Login</title>

        @vite (["resources/css/app.css", "resources/js/app.js"])
    </head>

    {{-- <body class="font-sans antialiased min-h-screen h-max-full flex items-center justify-center bg-bg-alt py-6 sm:py-12">
        {{ $slot }}
    </body> --}}

    <body
        class="flex min-h-screen items-center justify-center bg-cover bg-center bg-no-repeat py-6 font-sans antialiased sm:py-12"
        style="background-image: url('{{ asset('blue_flower.jpg') }}');"
        {{-- style="
            background-image: radial-gradient(
                circle 476px at 54.8% 51.5%,
                rgba(168, 229, 253, 1) 0%,
                rgba(244, 244, 254, 1) 42.3%,
                rgba(244, 244, 254, 1) 100.2%
            );
        " --}}
    >
        {{-- <div class="fixed inset-0 -z-10 bg-sky-950/10 backdrop-blur-xs"></div> --}}

        {{ $slot }}
    </body>
    <footer class="fixed bottom-4 left-0 w-full py-2 text-center">
        {{-- <p class="font text-center text-xs text-gray-400">© {{ date("Y") }} HR Management System. All rights reserved.</p> --}}
        {{-- <p class="text-sm">&copy; {{ date("Y") }} HR Management System.  All rights reserved.</p> --}}
    </footer>
</html>
